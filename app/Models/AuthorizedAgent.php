<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuthorizedAgent extends Model
{
    use HasFactory;

    protected $table = 'authorized_agents';
    protected $fillable = [
        'code',
        'email',
        'nom',
        'prenom',
        'photo',
        'cin',
        'age',
        'telephone',
    ];
}
