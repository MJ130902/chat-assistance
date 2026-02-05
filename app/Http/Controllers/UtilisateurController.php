<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\Message;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UtilisateurController extends Controller
{
    /**
     * Récupère l'utilisateur authentifié
     */
    private function getUtilisateur(): Utilisateur
    {
        return Auth::guard('utilisateur')->user();
    }

    // ───────────── DASHBOARD ─────────────
    public function dashboard()
    {
        $utilisateur = $this->getUtilisateur();
        
        $discussions = Discussion::where('idUtilisateur', $utilisateur->idUtilisateur)
                                 ->with('psychologue')
                                 ->orderBy('dateDebut', 'desc')
                                 ->get();

        return view('utilisateur.dashboard', compact('discussions'));
    }

    // ───────────── DÉMARRER DISCUSSION ─────────────
    public function demarrerDiscussion(Request $request)
    {
        $utilisateur = $this->getUtilisateur();

        // Vérifier s'il n'y a pas déjà une discussion ouverte
        $discussionOuverte = Discussion::where('idUtilisateur', $utilisateur->idUtilisateur)
                                       ->where('statut', 'ouverte')
                                       ->first();

        // Si la requête est API
        if ($request->wantsJson()) {
            if ($discussionOuverte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous avez déjà une discussion en cours.'
                ]);
            }

            $discussion = $utilisateur->demarrerDiscussion();

            return response()->json([
                'success' => true,
                'discussion' => $discussion,
                'message' => 'Discussion démarrée !'
            ], 201);
        }

        // Pour Web
        if ($discussionOuverte) {
            return redirect()->route('utilisateur.discussions.show', $discussionOuverte)
                             ->with('info', 'Vous avez déjà une discussion en cours.');
        }

        $discussion = $utilisateur->demarrerDiscussion();

        return redirect()->route('utilisateur.discussions.show', $discussion)
                         ->with('success', 'Discussion démarrée ! Un psychologue va vous répondre.');
    }

    // ───────────── AFFICHER DISCUSSION ─────────────
    public function showDiscussion(Request $request, Discussion $discussion)
    {
        $utilisateur = $this->getUtilisateur();

        if ($discussion->idUtilisateur !== $utilisateur->idUtilisateur) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
            }
            abort(403, 'Accès non autorisé');
        }

        $discussion->load(['messages' => function($q) {
            $q->orderBy('dateEnvoi', 'asc');
        }, 'psychologue']);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'discussion' => $discussion]);
        }

        return view('utilisateur.discussions.show', compact('discussion'));
    }

    // ───────────── ENVOYER MESSAGE ─────────────
    public function envoyerMessage(Request $request, Discussion $discussion)
{
    $request->validate([
        'contenu' => 'required|string|max:5000',
    ]);

    $utilisateur = $this->getUtilisateur();

    if ($discussion->idUtilisateur !== $utilisateur->idUtilisateur) {
        return $request->wantsJson()
            ? response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403)
            : abort(403, 'Accès non autorisé');
    }

    if ($discussion->statut === 'fermée') {
        return $request->wantsJson()
            ? response()->json(['success' => false, 'message' => 'Discussion fermée'], 400)
            : back()->with('error', 'Cette discussion est fermée.');
    }

    $message = $utilisateur->envoyerMessage($discussion, $request->contenu);

    return $request->wantsJson()
        ? response()->json([
            'success' => true,
            'message' => [
                'idMessage' => $message->idMessage,
                'contenu' => $message->contenu,
                'emetteur' => $message->emetteur,
                'dateEnvoi' => $message->getDateEnvoi(),
            ]
        ], 201)
        : back()->with('success', 'Message envoyé !');
}

    // ───────────── HISTORIQUE DISCUSSIONS ─────────────
    public function historiqueDiscussions(Request $request)
    {
        $utilisateur = $this->getUtilisateur();
        
        $discussions = Discussion::where('idUtilisateur', $utilisateur->idUtilisateur)
                                 ->with('psychologue')
                                 ->orderBy('dateDebut', 'desc')
                                 ->paginate(10);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'discussions' => $discussions]);
        }

        return view('utilisateur.historique', compact('discussions'));
    }
}
