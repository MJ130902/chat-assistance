<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    use HasFactory;

    protected $table = 'discussions';
    protected $primaryKey = 'idDiscussion';

    protected $fillable = [
        'idUtilisateur',
        'idPsychologue',
        'dateDebut',
        'statut',
    ];

    protected $casts = [
        'dateDebut' => 'datetime',
    ];

    // ───────────── RELATIONS ─────────────
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'idUtilisateur', 'idUtilisateur');
    }

    public function psychologue()
    {
        return $this->belongsTo(Psychologue::class, 'idPsychologue', 'idPsychologue');
    }

    public function messages()
    {
        // Tri automatique des messages par date d’envoi ascendant
        return $this->hasMany(Message::class, 'idDiscussion', 'idDiscussion')
                    ->orderBy('dateEnvoi', 'asc');
    }

    // ───────────── MÉTHODES MÉTIER ─────────────
    public function ajouterMessage(string $contenu, string $emetteur)
    {
        return Message::create([
            'idDiscussion' => $this->idDiscussion,
            'contenu' => $contenu,
            'dateEnvoi' => now(),
            'emetteur' => $emetteur,
        ]);
    }

    public function fermerDiscussion()
    {
        $this->statut = 'fermée';
        return $this->save();
    }
}
