<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // ═══════════════════════════════════════════════════════════
    // UTILISATEUR - Notifications
    // ═══════════════════════════════════════════════════════════
    
    public function indexUtilisateur()
    {
        $utilisateur = Auth::guard('utilisateur')->user();
        
        $notifications = Notification::where('idUtilisateur', $utilisateur->idUtilisateur)
                                     ->orderBy('created_at', 'desc')
                                     ->paginate(20);
        
        return view('utilisateur.notifications.index', compact('notifications'));
    }

    public function marquerLuUtilisateur(Notification $notification)
    {
        $utilisateur = Auth::guard('utilisateur')->user();
        
        // Vérifier que la notification appartient bien à l'utilisateur
        if ($notification->idUtilisateur !== $utilisateur->idUtilisateur) {
            abort(403);
        }
        
        $notification->marquerCommeLu();
        
        return back()->with('success', 'Notification marquée comme lue');
    }

    public function marquerToutLuUtilisateur()
    {
        $utilisateur = Auth::guard('utilisateur')->user();
        
        Notification::where('idUtilisateur', $utilisateur->idUtilisateur)
                    ->where('lu', false)
                    ->update(['lu' => true]);
        
        return back()->with('success', 'Toutes les notifications ont été marquées comme lues');
    }

    public function supprimerNotificationUtilisateur(Notification $notification)
    {
        $utilisateur = Auth::guard('utilisateur')->user();
        
        // Vérifier que la notification appartient bien à l'utilisateur
        if ($notification->idUtilisateur !== $utilisateur->idUtilisateur) {
            abort(403);
        }
        
        $notification->delete();
        
        return back()->with('success', 'Notification supprimée');
    }

    // ═══════════════════════════════════════════════════════════
    // PSYCHOLOGUE - Notifications
    // ═══════════════════════════════════════════════════════════
    
    public function indexPsychologue()
    {
        $psychologue = Auth::guard('psychologue')->user();
        
        $notifications = Notification::where('idPsychologue', $psychologue->idPsychologue)
                                     ->orderBy('created_at', 'desc')
                                     ->paginate(20);
        
        return view('psychologue.notifications.index', compact('notifications'));
    }

    public function marquerLuPsychologue(Notification $notification)
    {
        $psychologue = Auth::guard('psychologue')->user();
        
        // Vérifier que la notification appartient bien au psychologue
        if ($notification->idPsychologue !== $psychologue->idPsychologue) {
            abort(403);
        }
        
        $notification->marquerCommeLu();
        
        return back()->with('success', 'Notification marquée comme lue');
    }

    public function marquerToutLuPsychologue()
    {
        $psychologue = Auth::guard('psychologue')->user();
        
        Notification::where('idPsychologue', $psychologue->idPsychologue)
                    ->where('lu', false)
                    ->update(['lu' => true]);
        
        return back()->with('success', 'Toutes les notifications ont été marquées comme lues');
    }

    public function supprimerNotificationPsychologue(Notification $notification)
    {
        $psychologue = Auth::guard('psychologue')->user();
        
        // Vérifier que la notification appartient bien au psychologue
        if ($notification->idPsychologue !== $psychologue->idPsychologue) {
            abort(403);
        }
        
        $notification->delete();
        
        return back()->with('success', 'Notification supprimée');
    }

    // ═══════════════════════════════════════════════════════════
    // API - Compter les notifications non lues
    // ═══════════════════════════════════════════════════════════
    
    public function countNonLuesUtilisateur()
    {
        $utilisateur = Auth::guard('utilisateur')->user();
        
        $count = Notification::where('idUtilisateur', $utilisateur->idUtilisateur)
                             ->where('lu', false)
                             ->count();
        
        return response()->json(['count' => $count]);
    }

    public function countNonLuesPsychologue()
    {
        $psychologue = Auth::guard('psychologue')->user();
        
        $count = Notification::where('idPsychologue', $psychologue->idPsychologue)
                             ->where('lu', false)
                             ->count();
        
        return response()->json(['count' => $count]);
    }
}