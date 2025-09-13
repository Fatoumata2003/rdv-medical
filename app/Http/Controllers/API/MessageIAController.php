<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MessageIA;

class MessageIAController extends Controller
{
    // Enregistrer une interaction IA
    public function enregistrer(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'reponse' => 'required|string',
        ]);

        $message = MessageIA::create([
            'user_id' => $request->user()->id,
            'question' => $validated['question'],
            'reponse' => $validated['reponse'],
        ]);

        return response()->json([
            'message' => 'Interaction enregistrée',
            'data' => $message,
        ]);
    }

    // Historique des messages IA
    public function historique(Request $request)
    {
        $messages = $request->user()
            ->messagesIA()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'messages' => $messages,
        ]);
    }
}
