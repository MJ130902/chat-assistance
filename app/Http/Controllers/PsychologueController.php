<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\Message;
use App\Models\Psychologue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PsychologueController extends Controller
{
    /**
     * Récupère le psychologue authentifié
     */
    private function getPsychologue(): Psychologue
    {
        return Auth::guard('psychologue')->user();
    }

    // ───────────── DASHBOARD ─────────────
    public function dashboardApi()
    {
        $psychologue = $this->getPsychologue();
        
        $discussions = Discussion::where('idPsychologue', $psychologue->idPsychologue)
                                 ->with('utilisateur')
                                 ->orderBy('dateDebut', 'desc')
                                 ->get();

        return response()->json([
            'success' => true,
            'discussions' => $discussions
        ]);
    }

    // ───────────── PRENDRE DISCUSSION ─────────────
    public function prendreDiscussionApi(Discussion $discussion)
    {
        $psychologue = $this->getPsychologue();

        if ($discussion->idPsychologue !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion déjà prise par un psychologue.'
            ], 400);
        }

        $discussion->idPsychologue = $psychologue->idPsychologue;
        $discussion->statut = 'ouverte';
        $discussion->save();

        return response()->json([
            'success' => true,
            'discussion' => $discussion,
            'message' => 'Discussion prise en charge.'
        ]);
    }

    // ───────────── AFFICHER DISCUSSION ─────────────
    public function showDiscussionApi(Request $request, Discussion $discussion)
    {
        $psychologue = $this->getPsychologue();

        if ($discussion->idPsychologue !== $psychologue->idPsychologue) {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        $discussion->load(['messages' => function($q) {
            $q->orderBy('created_at', 'asc');
        }, 'utilisateur']);

        return response()->json(['success' => true, 'discussion' => $discussion]);
    }

    // ───────────── ENVOYER MESSAGE ─────────────
    public function envoyerMessageApi(Request $request, Discussion $discussion)
    {
        $request->validate([
            'contenu' => 'required|string|max:5000',
        ]);

        $psychologue = $this->getPsychologue();

        if ($discussion->idPsychologue !== $psychologue->idPsychologue) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        if ($discussion->statut === 'fermée') {
            return response()->json([
                'success' => false,
                'message' => 'Discussion fermée'
            ], 400);
        }

        $message = Message::create([
            'idDiscussion' => $discussion->idDiscussion,
            'contenu' => $request->contenu,
            'emetteur' => 'psychologue'
        ]);

        return response()->json([
            'success' => true,
            'message' => [
                'idMessage' => $message->idMessage,
                'contenu' => $message->contenu,
                'emetteur' => $message->emetteur,
                'dateEnvoi' => $message->created_at
            ]
        ], 201);
    }

    // ───────────── CLORE DISCUSSION ─────────────
    public function cloreDiscussionApi(Discussion $discussion)
    {
        $psychologue = $this->getPsychologue();

        if ($discussion->idPsychologue !== $psychologue->idPsychologue) {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        $discussion->statut = 'fermée';
        $discussion->save();

        return response()->json([
            'success' => true,
            'message' => 'Discussion clôturée.'
        ]);
    }

    // ───────────── TOGGLE DISPONIBILITÉ ─────────────
    public function toggleDisponibiliteApi()
    {
        $psychologue = $this->getPsychologue();
        $psychologue->disponible = !$psychologue->disponible;
        $psychologue->save();

        return response()->json([
            'success' => true,
            'disponible' => $psychologue->disponible
        ]);
    }
}
