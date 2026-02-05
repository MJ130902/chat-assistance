<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'utilisateurs';
    protected $primaryKey = 'idUtilisateur';
    protected $guard = 'utilisateur';

    protected $fillable = [
        'pseudo',
        'password',
        'dateCreation',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'dateCreation' => 'datetime',
    ];

    public function getAuthIdentifierName()
    {
        return 'idUtilisateur';
    }

    public function discussions()
    {
        return $this->hasMany(Discussion::class, 'idUtilisateur', 'idUtilisateur');
    }

    public function demarrerDiscussion()
    {
        return Discussion::create([
            'idUtilisateur' => $this->idUtilisateur,
            'dateDebut' => now(),
            'statut' => 'ouverte',
        ]);
    }

    public function envoyerMessage(Discussion $discussion, string $contenu)
{
    return Message::create([
        'idDiscussion' => $discussion->idDiscussion,
        'contenu' => $contenu,
        'emetteur' => 'utilisateur',
    ]);
}


    public function recevoirMessages(Discussion $discussion)
    {
        return $discussion->messages()->get();
    }
}
