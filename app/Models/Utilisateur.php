<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use Notifiable;

    protected $table = 'utilisateur';
    protected $primaryKey = 'id_utilisateur';

    protected $fillable = [
        'nom_util',
        'prenom_util',
        'email_util',
        'password',
        'role',
    ];

    protected $hidden = ['password'];

    // We use 'email_util' for authentication
    public function getEmailForPasswordReset()
    {
        return $this->email_util;
    }

    // Relationship to etudiant
    public function etudiant()
    {
        return $this->hasOne(Etudiant::class, 'id_utilisateur', 'id_utilisateur');
    }

    // Relationship to agent
    public function agent()
    {
        return $this->hasOne(Agent::class, 'id_utilisateur', 'id_utilisateur');
    }
}
