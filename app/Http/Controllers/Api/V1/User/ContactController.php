<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    // Public endpoint to submit a contact message
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        // Attach creator if available
        $data['created_by'] = $request->user()?->id ?? null;

        // Only store the requested fields (title, message, created_by). Database migration
        // ensures `name`/`email` columns are nullable so caller doesn't need to provide them.
        $contact = Contact::create($data);

        return response()->json(['success' => true, 'message' => __('Message received'), 'data' => ['id' => $contact->id]], 201);
    }
}
