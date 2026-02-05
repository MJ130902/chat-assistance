<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PsychologueController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\AdminController;

Route::get('/', function () { return response()->json(['message' => 'API Home']); })->name('home');

Route::prefix('utilisateur')->group(function () {
    Route::post('/register', [AuthController::class, 'registerUtilisateur']);
    Route::post('/login', [AuthController::class, 'loginUtilisateur']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/profile', [AuthController::class, 'getProfile']);
        Route::put('/profile/update', [AuthController::class, 'updateProfile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // UtilisateurController routes (Web + API)
        Route::get('/dashboard', [UtilisateurController::class, 'dashboard']);
        Route::post('/discussions/start', [UtilisateurController::class, 'demarrerDiscussion']);
        Route::get('/discussions/{discussion}', [UtilisateurController::class, 'showDiscussion'])
     ->name('utilisateur.discussions.show');
        Route::post('/discussions/{discussion}/messages', [UtilisateurController::class, 'envoyerMessage']);
        Route::get('/discussions', [UtilisateurController::class, 'historiqueDiscussions']);
    });
});

Route::prefix('psychologue')->group(function () {
    Route::post('/login', [AuthController::class, 'loginPsychologueApi']);
    Route::post('/logout', [AuthController::class, 'logoutPsychologueApi'])->middleware('auth:psychologue');

    Route::middleware('auth:psychologue')->group(function () {
        Route::get('/dashboard', [PsychologueController::class, 'dashboardApi']);
        Route::post('/discussions/{discussion}/prendre', [PsychologueController::class, 'prendreDiscussionApi']);
        Route::get('/discussions/{discussion}', [PsychologueController::class, 'showDiscussionApi']);
        Route::post('/discussions/{discussion}/clore', [PsychologueController::class, 'cloreDiscussionApi']);
       Route::post('/psychologue/discussions/{discussion}/messages', [PsychologueController::class, 'envoyerMessageApi'])
      ->whereNumber('discussion');

        Route::post('/disponibilite/toggle', [PsychologueController::class, 'toggleDisponibiliteApi']);
    });
});

//-----ROUTES ADMINISTRATEUR 

Route::prefix('admin')->group(function () {

    // --- Auth API ---
    Route::post('/login', [AuthController::class, 'loginAdminApi']);
    Route::post('/logout', [AuthController::class, 'logoutApi'])->middleware('auth:sanctum');

    // --- Routes protégées ---
    Route::middleware('auth:sanctum')->group(function () {

        // Psychologues CRUD
        Route::get('/psychologues', [AdminController::class, 'indexPsychologuesApi']);
        Route::post('/psychologues', [AdminController::class, 'storePsychologueApi']);
        Route::get('/psychologues/{psychologue}', [AdminController::class, 'showPsychologueApi']);
        Route::put('/psychologues/{psychologue}', [AdminController::class, 'updatePsychologueApi']);
        Route::delete('/psychologues/{psychologue}', [AdminController::class, 'destroyPsychologueApi']);

        // Messages
        Route::get('/messages', [AdminController::class, 'indexMessagesApi']);
        Route::delete('/messages/{message}', [AdminController::class, 'destroyMessageApi']);

        // Discussions
        Route::get('/discussions', [AdminController::class, 'indexDiscussionsApi']);
        Route::get('/discussions/{discussion}', [AdminController::class, 'showDiscussionApi']);
    });
});