<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FcmToken;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    // Register device token (authenticated users)
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
            'platform' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $user = $request->user();

        $tokenRecord = FcmToken::updateOrCreate(
            ['token' => $data['token']],
            ['user_id' => $user?->id, 'platform' => $data['platform'] ?? null]
        );

        return response()->json(['success' => true, 'data' => ['id' => $tokenRecord->id]]);
    }

    public function unregister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        FcmToken::where('token', $request->input('token'))->delete();
        return response()->json(['success' => true]);
    }

    // Optional: list tokens for current user
    public function list(Request $request)
    {
        $tokens = FcmToken::where('user_id', $request->user()->id)->get(['id','token','platform','created_at']);
        return response()->json(['success' => true, 'data' => $tokens]);
    }
}
