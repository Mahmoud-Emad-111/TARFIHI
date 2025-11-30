<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FcmToken;
use App\Models\User;
use App\Services\FcmService;
use App\Services\FcmV1Service;

class NotificationController extends Controller
{
    public function index()
    {
        $page_title = __('Send Notification');
        return view('admin.sections.notification.index', compact('page_title'));
    }

    public function send(Request $request, FcmService $fcm, FcmV1Service $fcmv1)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'target' => 'required|string', // all | users | tokens
            'tokens' => 'nullable',
            'user_ids' => 'nullable|string',
            'user_emails' => 'nullable|string',
        ]);

        $title = $request->input('title');
        $message = $request->input('message');
        $target = $request->input('target');

        if ($target === 'all') {
            $tokens = FcmToken::pluck('token')->toArray();
        } elseif ($target === 'tokens') {
            $raw = $request->input('tokens', '');
            if (is_array($raw)) {
                $tokens = $raw;
            } else {
                $tokens = array_filter(array_map('trim', explode(',', $raw)));
            }
        } else {
            // 'users' target - resolve tokens by user IDs or emails
            $userIds = [];
            $rawIds = $request->input('user_ids', '');
            if (! empty($rawIds)) {
                $ids = array_filter(array_map('trim', explode(',', $rawIds)));
                foreach ($ids as $id) {
                    if (is_numeric($id)) $userIds[] = intval($id);
                }
            }

            $rawEmails = $request->input('user_emails', '');
            if (! empty($rawEmails)) {
                $emails = array_filter(array_map('trim', explode(',', $rawEmails)));
                if (! empty($emails)) {
                    $found = User::whereIn('email', $emails)->pluck('id')->toArray();
                    $userIds = array_merge($userIds, $found);
                }
            }

            $userIds = array_values(array_unique($userIds));
            $tokens = [];
            if (! empty($userIds)) {
                $tokens = FcmToken::whereIn('user_id', $userIds)->pluck('token')->toArray();
            } else {
                // If admin selected 'Specific Users' but didn't provide any IDs/emails,
                // treat it as 'all' (send to every registered device).
                $tokens = FcmToken::pluck('token')->toArray();
            }
        }

        if (empty($tokens)) {
            return back()->withErrors(['error' => __('No device tokens found for the selected target')]);
        }

        // Prefer HTTP v1 (service account) if configured, otherwise fallback to legacy server-key service.
        $useV1 = false;
        $v1check = $fcmv1->getAccessToken();
        if (isset($v1check['success']) && $v1check['success'] === true) {
            $useV1 = true;
        }

        if ($useV1) {
            // send in batches via HTTP v1 service
            $results = $fcmv1->sendToTokensV1($tokens, $title, $message);
            // if any failed, report back with details
            $failed = array_filter($results, function($r){ return ! (is_array($r) && isset($r['success']) && $r['success']===true); });
            if (! empty($failed)) {
                return back()->withErrors(['error' => __('Some notifications failed') . ': ' . json_encode($failed)]);
            }
        } else {
            $result = $fcm->sendToTokens($tokens, $title, $message);
            if (! $result['success']) {
                return back()->withErrors(['error' => __('Failed to send notification') . ': ' . json_encode($result)]);
            }
        }

        return back()->with(['success' => [__('Notification sent')]]);
    }
}
