<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GardenMessage;

class GardenMessageController extends Controller
{
    public function index(Request $request)
    {
        $page_title = __('Garden Messages');
        $messages = GardenMessage::with(['garden.gardenImages','user'])->orderBy('id','desc')->paginate(25);
        return view('admin.sections.garden.messages.index', compact('page_title','messages'));
    }

    public function delete(Request $request)
    {
        $message = GardenMessage::findOrFail($request->target);
        $message->delete();
        return back()->with(['success' => [__('Message deleted')]]);
    }

    public function seen(Request $request)
    {
        $request->validate([
            'target' => 'required|integer|exists:garden_messages,id',
        ]);

        $message = GardenMessage::findOrFail($request->target);
        $message->seen = 1;
        $message->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => __('Message marked as seen')]);
        }

        return back()->with(['success' => [__('Message marked as seen')]]);
    }

    public function byGarden($garden_id)
    {
        $page_title = __('Garden Messages');
        $messages = GardenMessage::where('garden_id', $garden_id)->with('user')->orderBy('id','desc')->paginate(25);
        return view('admin.sections.garden.messages.index', compact('page_title','messages'));
    }

    public function show($id)
    {
        $msg = GardenMessage::with(['garden.gardenImages','user'])->find($id);
        if (!$msg) {
            return response()->json(['status' => 'error', 'message' => __('Message not found')], 404);
        }

        $gimg = optional($msg->garden)->gardenImages->first();
        $gthumb = $gimg ? (files_asset_path('garden-image') . '/' . $gimg->image) : get_files_public_path('default');

        $data = [
            'id' => $msg->id,
            'type' => $msg->type,
            'message' => $msg->message,
            'visible' => (bool) $msg->getAttribute('visible'),
            'seen' => (bool) $msg->getAttribute('seen'),
            'created_at' => $msg->created_at?->toDateTimeString(),
            'user' => [
                'id' => $msg->user->id ?? null,
                'name' => $msg->user->fullname ?? $msg->user->name ?? 'Guest',
                'image' => $msg->user->image ? files_asset_path('admin-profile') . '/' . $msg->user->image : get_files_public_path('default'),
            ],
            'garden' => [
                'id' => $msg->garden->id ?? null,
                'title' => $msg->garden->data->title ?? $msg->garden->title ?? null,
                'image' => $gthumb,
            ],
        ];

        return response()->json(['status' => 'success', 'data' => $data]);
    }
}
