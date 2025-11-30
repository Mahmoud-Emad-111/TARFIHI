<?php

namespace App\Http\Controllers\User;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Models\Admin\Property;
use App\Http\Helpers\Api\Helpers;
use App\Models\User\Conversation;
use App\Http\Controllers\Controller;
use App\Events\EscrowConversationEvent;
use App\Models\User\Chatbox;
use Illuminate\Support\Facades\Validator;
use App\Models\User\ConversationAttachments;

class ConversationController extends Controller
{

    public function chatList()
    {
        $user = Property::where('user_id',auth()->user()->id)->pluck('id');

        $chatBox = Chatbox::where(function($q) {
            $q->whereHas('property', function ($query) {
                        $query->where('user_id',auth()->user()->id);
                        });
                        })->orWhere(function($q) {
                        $q->where('creator_id', auth()->id())->where('creator_type', "USER");
                        })->latest('updated_at')->get();

        $chatBox_last_user = Chatbox::where(function($q) {
            $q->whereHas('property', function ($query) {
                        $query->where('user_id',auth()->user()->id);
                        });
                        })->orWhere(function($q) {
                        $q->where('creator_id', auth()->id())->where('creator_type', "USER");
                        })->latest('updated_at')->first();


        if (auth()->user()->getTable() == 'users') {
            $creator_type = 'user';
        } else {
            $creator_type = 'admin';
        }

        $chatBox_last_user = Chatbox::with('conversation','user')->where('creator_id',auth()->user()->id)->where('creator_type',$creator_type)->latest()->first();




        return view('user.sections.conversation.chat-list', compact('chatBox','chatBox_last_user','chatBox'));


    }


    public function conversationUser($chatBox_id){


        $chatBoxUsers = Chatbox::where(function($q) {
            $q->whereHas('property', function ($query) {
                        $query->where('user_id',auth()->user()->id);
                        });
                        })->orWhere(function($q) {
                        $q->where('creator_id', auth()->id())->where('creator_type', "USER");
                        })->latest('updated_at')->get();


        $chatBox_id = decrypt($chatBox_id);

        if (auth()->user()->getTable() == 'users') {
            $creator_type = 'user';
        } else {
            $creator_type = 'admin';
        }
        $chatBox = Chatbox::with('conversation','user','creator')->where('id',$chatBox_id)->first();


        return view('user.sections.conversation.chat',compact('chatBoxUsers','chatBox'));
    }


    public function conversation($property_id)
    {

        $chatBoxUsers = Chatbox::where(function($q) {
            $q->whereHas('property', function ($query) {
                        $query->where('user_id',auth()->user()->id);
                        });
                        })->orWhere(function($q) {
                        $q->where('creator_id', auth()->id())->where('creator_type', "USER");
                        })->get();

        $property_id = decrypt($property_id);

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

        }

        return view('user.sections.conversation.chat',compact('chatBoxUsers','chatBox'));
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
        $chatBox->update(['updated_at' => now()]);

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
            'sender_type'   => "USER",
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
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,xls,xlsx|max:2048',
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



    public function userSearch(Request $request)
    {
        $query_input = strtolower($request->input('query'));

        $chatBoxUsers = Chatbox::where(function ($q) {
            $q->whereHas('property', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orWhere('creator_id', auth()->id())
            ->where('creator_type', "USER");
        })
        ->where(function ($q) use ($query_input) {
            $q->whereHas('property', function ($query) use ($query_input) {
                $query->whereRaw("LOWER(title) LIKE ?", ["%{$query_input}%"]);
            })
            ->orWhereHas('creator', function ($query) use ($query_input) {
                $query->whereRaw("LOWER(CONCAT(firstname, ' ', lastname)) LIKE ?", ["%{$query_input}%"]);
            });
        })
        ->get();

        $results = '';

        foreach ($chatBoxUsers as $item) {
            if ($item->creator_type == "user" && $item->creator_id == auth()->id()) {
                $user = $item->property->user ?? $item->property->admin;
            } else {
                $user = $item->creator;
            }

            $results .= '
                <div class="card-header-user-area">
                    <img class="avatar" src="'. get_image($user->image, 'profile-image') .'" alt="client">
                    <div class="card-header-user-content">
                        <h6 class="title">
                            <a href="'. route('user.conversation.page.user', encrypt($item->id)) .'">
                                <h5 class="user_name">'. $user->firstname . ' ' . $user->lastname .'</h5>
                                <p class="property_title">'. $item->property->title .'</p>
                            </a>
                        </h6>
                        <h7><span class="sub-title badge badge--success">Verified</span></h7>
                    </div>
                </div>
            ';
        }

        return response()->json($results);
    }




}
