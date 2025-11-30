<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User\Chatbox;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Models\User\Conversation;
use App\Http\Helpers\Api\Helpers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Events\EscrowConversationEvent;
use App\Models\User\ConversationAttachments;

class ConversationController extends Controller
{
    public function index()
    {
        $page_title = __('Conversation');
        $chatBox = Chatbox::where(function($q) {
            $q->whereHas('property', function ($query) {
                        $query->where('admin_id',auth()->user()->id);
                        });
                        })->orWhere(function($q) {
                        $q->where('creator_id', auth()->id())->where('creator_type', "ADMIN");
                        })->get();

        return view('admin.sections.conversation.index',compact('page_title','chatBox'));
    }


    public function conversationUser($chatBox_id){
        $chatBox_id = decrypt($chatBox_id);
        $page_title = __("Conversation");
        $chatBox = Chatbox::with('conversation','creator')->where('id',$chatBox_id)->first();

        return view('admin.sections.conversation.chat',compact('page_title','chatBox'));
    }

      //escrow conversation message send
      public function messageSend(Request $request) {
        $validator = Validator::make($request->all(),[
            'chatBox' => 'required|string',
            'message'   => 'nullable|string|max:2000',
            'file'   => 'nullable',
        ]);
        if($validator->fails()) {
            $error = ['error' => "Something Went Wrong."];
            return Response::error($error,null,400);
        }
        $validated = $validator->validate();

        if (!isset($validated['file']) && $validated['message'] == null) {
            $error = ['error' => ["You didn't write any message."]];
            return Response::error($error,null,400);
        }
        $chatBox = Chatbox::findOrFail($validated['chatBox']);

        if ($chatBox->admin_id) {
            $receiver_id = $chatBox->admin_id;
        } else {
            $receiver_id = $chatBox->user_id;
        }

        if(!$chatBox) return Response::error(['error' => [__('This escrow is closed')]]);
        $data = [
            'property_id'   => 0,
            'chatbox_id'   => $validated['chatBox'],
            'sender'        => auth()->user()->id,
            'sender_type'   => "ADMIN",
            'message'       => $validated['message'],
            'receiver_type' => "USER",
            'receiver'      => $receiver_id,
        ];
        try{
            $chat_data = Conversation::create($data);

            if(isset($validated['file'])) {
                $chat_attachments = [
                    'conversation_id' => $chat_data->id,
                    'attachment'      => $validated['file']['attachment'],
                    'attachment_info' => json_decode($validated['file']['attachment_info']),
                    'created_at'      => now(),
                ];
                ConversationAttachments::create($chat_attachments);
            }
        }catch(Exception $e) {
            // return $e;
            $error = ['error' => [__('Message Sending failed! Please try again')]];
            return Response::error($error,null,500);
        }
        try{
            event(new EscrowConversationEvent($chatBox,$chat_data));
        }catch(Exception $e) {
            $error = ['error' => [__('SMS Sending failed! Please try again')]];
            return Response::error($error,null,500);
        }
    }



    public function chatFileUpload(Request $request) {
        $validator = Validator::make($request->all(),[
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,xls,xlsx|max:2048'
        ]);
        if($validator->fails()) {
            $error = ['error' => ["This file is not supported."]];
            return Response::error($error,null,400);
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
            return Helpers::success($message, $data);
        }
    }



}
