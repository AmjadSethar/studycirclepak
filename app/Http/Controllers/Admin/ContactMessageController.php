<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** "Contact Messages" — everything sent through the contact form. Admins only (messages contain email addresses). */
class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ContactMessage::STATUSES, true) ? $request->query('status') : 'New';

        return view('admin.messages', [
            'messages' => ContactMessage::with('user')->where('status', $status)->latest()->paginate(20)->withQueryString(),
            'status' => $status,
            'newCount' => ContactMessage::where('status', 'New')->count(),
        ]);
    }

    public function update(Request $request, ContactMessage $message)
    {
        $data = $request->validate(['status' => ['required', Rule::in(ContactMessage::STATUSES)]]);
        $message->update($data);

        return back()->with('toast', ["Message marked as {$data['status']}.", 'success']);
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return back()->with('toast', ['Message deleted.', 'success']);
    }
}
