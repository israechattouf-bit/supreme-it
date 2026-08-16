<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    /**
     * Display a listing of the messages.
     */
    public function index()
    {
        $messages = Message::latest()->get();

        return view('admin.messages.index', compact('messages'));
    }

    /**
     * Display the specified message.
     */
    public function show(string $id)
    {
        $message = Message::findOrFail($id);

        // Le message devient automatiquement lu
        $message->update([
            'lu' => true
        ]);

        return view('admin.messages.show', compact('message'));
    }

    /**
     * Mark message as read.
     */
    public function read(string $id)
    {
        $message = Message::findOrFail($id);

        $message->update([
            'lu' => true
        ]);

        return redirect()->route('messages.index')
            ->with('success', 'Message marqué comme lu.');
    }

    /**
     * Mark message as unread.
     */
    public function unread(string $id)
    {
        $message = Message::findOrFail($id);

        $message->update([
            'lu' => false
        ]);

        return redirect()->route('messages.index')
            ->with('success', 'Message marqué comme non lu.');
    }

    /**
     * Remove the specified message.
     */
    public function destroy(string $id)
    {
        $message = Message::findOrFail($id);

        $message->delete();

        return redirect()->route('messages.index')
            ->with('success', 'Message supprimé avec succès.');
    }
}