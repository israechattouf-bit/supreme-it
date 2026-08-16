<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:255',
            'email' => 'required|email',
            'telephone' => 'nullable|max:255',
            'sujet' => 'nullable|max:255',
            'message' => 'required',
        ]);

        Message::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'sujet' => $request->sujet,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Votre message a été envoyé avec succès.');
    }
}