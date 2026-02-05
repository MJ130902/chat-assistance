<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';
    protected $primaryKey = 'idNotification';

    protected $fillable = [
        'idUtilisateur',
        'idPsychologue',
        'idMessage',
        'type',
        'contenu',
        'lu',
    ];

    protected $casts = [
        'lu' => 'boolean',
    ];

    // Relations
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'idUtilisateur', 'idUtilisateur');
    }

    public function psychologue()
    {
        return $this->belongsTo(Psychologue::class, 'idPsychologue', 'idPsychologue');
    }

    public function message()
    {
        return $this->belongsTo(Message::class, 'idMessage', 'idMessage');
    }

    // Méthodes
    public function marquerCommeLu()
    {
        $this->lu = true;
        return $this->save();
    }

    public function estLu(): bool
    {
        return $this->lu;
    }

    // Méthode statique pour créer une notification
    public static function creerNotification(
        ?int $idUtilisateur, 
        ?int $idPsychologue, 
        ?int $idMessage, 
        string $type, 
        string $contenu
    ) {
        return self::create([
            'idUtilisateur' => $idUtilisateur,
            'idPsychologue' => $idPsychologue,
            'idMessage' => $idMessage,
            'type' => $type,
            'contenu' => $contenu,
            'lu' => false,
        ]);
    }
}
