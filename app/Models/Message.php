<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $table = 'messages';
    protected $primaryKey = 'idMessage';

    protected $fillable = [
        'idDiscussion',
        'contenu',
        'emetteur',
    ];

    // Relations
    public function discussion()
    {
        return $this->belongsTo(Discussion::class, 'idDiscussion', 'idDiscussion');
    }

    // Méthodes métiers
    public static function creerMessage(array $data)
    {
        return self::create($data);
    }

    public function supprimerMessage()
    {
        return $this->delete();
    }

    public function getContenu()
    {
        return $this->contenu;
    }

    public function getEmetteur()
    {
        return $this->emetteur;
    }

    public function getDateEnvoi()
    {
        return $this->created_at;
    }
}
