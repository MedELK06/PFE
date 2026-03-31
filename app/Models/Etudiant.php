<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $table = 'etudiant';
    protected $primaryKey = 'id_utilisateur';
    public $incrementing = false;

    protected $fillable = [
        'id_utilisateur',
        'cne',
        'cin',
        'naissance',
        'telephone',
        'filiere_id',
        'dossier_statut',
        'motif_decision',
        'photo_personnelle',
        'scan_bac',
        'scan_cin',
        'scan_cin_verso',
        'releve_notes',
        'scan_assurance',
        'orig_photo_personnelle',
        'orig_scan_bac',
        'orig_scan_cin',
        'orig_scan_cin_verso',
        'orig_releve_notes',
        'orig_scan_assurance',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }
}
