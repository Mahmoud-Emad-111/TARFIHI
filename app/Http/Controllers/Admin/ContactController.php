<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $page_title = __('Contact Messages');
        $messages = Contact::latest()->paginate(20);
        return view('admin.sections.contact.index', compact('page_title','messages'));
    }

    public function show($id)
    {
        $message = Contact::findOrFail($id);
        $page_title = __('Contact Message');
        return view('admin.sections.contact.show', compact('page_title','message'));
    }

    public function delete(Request $request)
    {
        $message = Contact::findOrFail($request->target);
        $message->delete();
        return back()->with(['success' => [__('Message deleted')]]);
    }
}
