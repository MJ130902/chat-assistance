<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Administrateur extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'administrateurs';
    protected $primaryKey = 'idAdmin';
    protected $guard = 'admin';

    protected $fillable = [
        'login',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Méthode pour gérer les psychologues
    public function gererPsychologues()
    {
        return Psychologue::all();
    }

    // Méthode pour modérer les messages
    public function modererMessages()
    {
        return Message::all();
    }
}
