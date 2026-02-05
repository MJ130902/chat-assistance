<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Psychologue extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; 

    protected $table = 'psychologues';
    protected $primaryKey = 'idPsychologue';

    protected $fillable = ['nom', 'email', 'password', 'disponible'];
    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'disponible' => 'boolean',
    ];

    public function discussions() {
        return $this->hasMany(Discussion::class, 'idPsychologue', 'idPsychologue');
    }

    public function repondreMessage(Discussion $discussion, string $contenu) {
        return Message::create([
            'idDiscussion' => $discussion->idDiscussion,
            'contenu' => $contenu,
            'dateEnvoi' => now(),
            'emetteur' => 'psychologue',
        ]);
    }

    public function changerDisponibilite(bool $disponible) {
        $this->disponible = $disponible;
        return $this->save();
    }

    public function cloreDiscussion(Discussion $discussion) {
        $discussion->statut = 'fermée';
        return $discussion->save();
    }
}
