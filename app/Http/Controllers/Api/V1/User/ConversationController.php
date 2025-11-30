<?php

namespace App\Http\Controllers\Api\V1\User;

use Exception;
use App\Models\User\Chatbox;
use Illuminate\Http\Request;
use App\Models\Admin\Property;
use App\Models\User\Conversation;
use App\Http\Controllers\Controller;
use App\Events\EscrowConversationEvent;
use Illuminate\Support\Facades\Validator;
use App\Models\User\ConversationAttachments;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class ConversationController extends Controller
{
    public function conversionList()
    {
        // $userForexcrowIds = Chatbox::where('user_id', auth()->user()->id)->pluck('id');

        $chatBox = Chatbox::with('property')
            ->where(function ($query) {
                $query->whereHas('property', function ($subQuery) {
                    $subQuery->where('user_id', auth()->user()->id);
                });
            })
            ->orWhere(function ($query) {
                $query->where('creator_id', auth()->id())
                      ->where('creator_type', 'USER');
            })
            ->get();

        $chatBox = $chatBox->map(function ($item) {

            if ($item->creator_type == "USER" && $item->creator_id == auth()->id()) {
                $user = $item->property->user ?? null;
            } else {
                $user = $item->creator;
            }

            // Return the formatted data for each chat
            return [
                'image' => $user->image??'',
                'chatbox_id' => $item->id,
                'property_id' => $item->property_id,
                'name' => isset($user->firstname, $user->lastname) ? $user->firstname . ' ' . $user->lastname : 'N/A',
                'creator_type' => $item->creator_type,
                'date'  => $item->created_at->format("Y-m-d H:i A")
            ];
        });

        $data = [
            'image_path' => files_asset_path_basename("user-profile"),
            'default_image'     => files_asset_path_basename("default"),
            'chatbox' => $chatBox,
        ];

        $message = ['success' => [__('property Conversation Information')]];
        return ApiResponse::success($message, $data);
    }




    public function chatboxCreate(Request $request) {

        $property_id = $request->property_id;
        $chatBoxUsers = Chatbox::where(function($q) {
            $q->whereHas('property', function ($query) {
                        $query->where('user_id',auth()->user()->id);
                        });
                        })->orWhere(function($q) {
                        $q->where('creator_id', auth()->id())->where('creator_type', "USER");
                        })->get();

        // $property_id = decrypt($property_id);

        // $property = Property::findOrFail($property_id);
        if (auth()->user()->getTable() == 'users') {
            $creator_type = 'user';
        } else {
            $creator_type = 'admin';
        }

        $chatBox = Chatbox::with('conversation','user')->where('property_id',$property_id)->where('creator_id',auth()->user()->id)->where('creator_type',$creator_type)->first();

        if (!$chatBox) {
            // Create a new chat box with the appropriate key and value
            $chatBox = Chatbox::create([
                'property_id' => $property_id,
                'creator_id'   => auth()->user()->id,
                'creator_type'   => $creator_type,
            ]);
        }else {
            $chatBox = [
                'chatbox_id' => $chatBox->id,
                'creator_id'   => auth()->user()->id,
                'creator_type'   => $creator_type,
            ];
        }
        $message = ['success'=>[__('Chat create successfully')]];
        return ApiResponse::success($message, $chatBox);
    }



    public function conversationUser(Request $request){
        $chatBox = Chatbox::with('conversation')->findOrFail(request()->chatBox_id);

        $escrowChats = $chatBox->conversation->map(function($data){
            return[
                'sender'         => $data->sender,
                'message_sender' => $data->sender == auth()->user()->id ? "own" : "opposite",
                'message'        => $data->message,
                'attachments'    => $data->conversationsAttachments->map(function($data){
                        return[
                            'file_name' => $data->attachment,
                            'file_type' => $data->attachment_info->type,
                            'file_path' => files_asset_path('conversation'),

                        ];
                    }),
                'profile_img' => $data->senderImage,
            ];
        });
        $data =[
            'chatBox'            => $chatBox->id,
            // 'status'               => $escrowData->status,
            'property_conversations' => $escrowChats,
            'message_send'         => url('api/v1/user/chatting/message/send'),
            'method'               => "post",
            'created_at'           => $chatBox->created_at->format("Y-m-d H:i A"),
        ];
        $message = ['success'=>[__('Property Conversation Information')]];
        return ApiResponse::success($message, $data);
    }



    public function messageSend(Request $request) {

        $validator = Validator::make($request->all(),[
            'chatBox' => 'required|numeric',
            'message'       => 'nullable|string|max:2000',
            'files.*'       => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
        if($validator->fails()) {
            $error = ['error' => $validator->errors()];
            return ApiResponse::onlyError($error);
        }
        $validated = $validator->validate();
        $chatbox = Chatbox::where('id', $validated['chatBox'])->first();
        if(!$chatbox) return ApiResponse::onlyError(['error' => [__('No Data Found!')]]);

        // dd($chatbox->property->user_id,auth()->user()->id);
        // if ($chatbox->property->user_id == auth()->user()->id) {
        //     return ApiResponse::onlyError(['error' => [__('This is your own property')]]);
        // }


        $data = [
            'chatbox_id' => $validated['chatBox'],
            'sender'        => auth()->user()->id,
            'sender_type'   => "USER",
            'message'       => $validated['message'],
            'receiver_type' => "USER",
            'created_at'        => now(),
        ];



        try{
            $chat_data = Conversation::create($data);

            if(isset($validated['files']) && !empty($validated['files'])) {
                $chat_attachments = [];
                foreach($request->file("files") as $item) {
                    $upload_file = upload_file($item,'conversation');
                    $upload_image = upload_files_from_path_dynamic([$upload_file['dev_path']],'conversation');
                    chmod($upload_file['dev_path'], 0644);
                    $file_type = explode("/", $upload_file['type'])[0];
                    if ($file_type == "image") {
                        delete_file($upload_file['dev_path']);
                    }
                    $chat_attachments[] = [
                        'conversation_id' => $chat_data->id,
                        'attachment'         => $upload_image,
                        'attachment_info'    => json_encode($upload_file),
                        'created_at'         => now(),
                    ];
                }
                ConversationAttachments::insert($chat_attachments);
            }

            $success = ['success' => [__('Message Send')]];
            return ApiResponse::success($success);
        }catch(Exception $e) {

            $error = ['error' => [__('Message Sending fail! Please try again')]];
            return ApiResponse::onlyError($error);
        }

        try{
            event(new EscrowConversationEvent($chatbox,$chat_data));
        }catch(Exception $e) {

        }
    }



    public function chatFileUpload(Request $request) {
        $validator = Validator::make($request->all(),[
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,xls,xlsx|max:5120',
        ]);
        if($validator->fails()) {
            $error = ['error' => ["This file is not supported."]];
            return ApiResponse::error($error,null,400);
        }
        if($request->file()) {
            $upload_file = upload_file($request->file('file'),'conversation');
            $upload_image = upload_files_from_path_dynamic([$upload_file['dev_path']],'conversation');
            chmod($upload_file['dev_path'], 0644);
            $file_type = explode("/", $upload_file['type'])[0];
            if ($file_type == "image") {
                delete_file($upload_file['dev_path']);
            }

            $data =[
                'attachment'      =>  $upload_image,
                'attachment_info' => json_encode($upload_file),
            ];
            $message = ['success'=>[__('File Uploaded Success')]];
            return ApiResponse::success($message, $data);
        }


    }


}
