<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Etudiant; // Added this use statement for the relationship

class AcceptedStudent extends Model
{
    use HasFactory;

    protected $table = 'accepted_students';
    protected $fillable = ['cne', 'nom', 'prenom', 'filiere_id', 'date_naissance'];

    public function etudiant()
    {
        return $this->hasOne(Etudiant::class, 'cne', 'cne');
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id', 'id');
    }
}
