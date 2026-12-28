<?php

namespace App\Http\Controllers\Admin;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends AdminController
{
    public function index(Request $request)
    {
        $items = Message::when($request->type, fn ($q, $t) => $q->where('type', $t))->latest()->paginate(25)->withQueryString();

        return view('admin.messages.index', compact('items'));
    }

    public function show(Message $message)
    {
        $message->update(['is_read' => true]);

        return view('admin.messages.show', ['item' => $message]);
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
