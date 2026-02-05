<?php

namespace App\Http\Controllers;

use App\Models\Psychologue;
use App\Models\Message;
use App\Models\Discussion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ─── PSYCHOLOGUES ───

    public function indexPsychologuesApi()
    {
        $psychologues = Psychologue::all();
        return response()->json(['success' => true, 'psychologues' => $psychologues]);
    }

    public function storePsychologueApi(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:psychologues,email',
            'password' => 'required|string|min:6',
            'disponible' => 'boolean',
        ]);

        $psychologue = Psychologue::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'disponible' => $request->disponible ?? true,
        ]);

        return response()->json(['success' => true, 'psychologue' => $psychologue]);
    }

    public function showPsychologueApi(Psychologue $psychologue)
    {
        return response()->json(['success' => true, 'psychologue' => $psychologue]);
    }

    public function updatePsychologueApi(Request $request, Psychologue $psychologue)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:psychologues,email,' . $psychologue->idPsychologue . ',idPsychologue',
            'disponible' => 'boolean',
        ]);

        $psychologue->update([
            'nom' => $request->nom,
            'email' => $request->email,
            'disponible' => $request->disponible ?? $psychologue->disponible,
        ]);

        if ($request->filled('password')) {
            $psychologue->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return response()->json(['success' => true, 'psychologue' => $psychologue]);
    }

    public function destroyPsychologueApi(Psychologue $psychologue)
    {
        $psychologue->delete();
        return response()->json(['success' => true, 'message' => 'Psychologue supprimé !']);
    }

    // ─── MESSAGES ───

    public function indexMessagesApi()
    {
        $messages = Message::with(['discussion.utilisateur', 'discussion.psychologue'])
                           ->orderBy('dateEnvoi', 'desc')
                           ->get();

        return response()->json(['success' => true, 'messages' => $messages]);
    }

    public function destroyMessageApi(Message $message)
    {
        $message->delete();
        return response()->json(['success' => true, 'message' => 'Message supprimé !']);
    }

    // ─── DISCUSSIONS ───

    public function indexDiscussionsApi()
    {
        $discussions = Discussion::with(['utilisateur', 'psychologue'])
                                 ->orderBy('dateDebut', 'desc')
                                 ->get();

        return response()->json(['success' => true, 'discussions' => $discussions]);
    }

    public function showDiscussionApi(Discussion $discussion)
    {
        $discussion->load(['messages', 'utilisateur', 'psychologue']);
        return response()->json(['success' => true, 'discussion' => $discussion]);
    }
}
