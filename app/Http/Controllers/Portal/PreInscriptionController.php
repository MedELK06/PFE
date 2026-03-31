<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\AcceptedStudent;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PreInscriptionController extends Controller
{
    public function show(Request $request)
    {
        if (!session('utilisateur_id') || session('utilisateur_role') !== 'etudiant') {
            return redirect()->route('login');
        }

        $etudiant = Etudiant::with('utilisateur')->find(session('utilisateur_id'));

        if (!$etudiant) {
            session()->flush();
            return redirect()->route('login')->withErrors(['email' => 'Session expirée ou utilisateur introuvable. Veuillez vous reconnecter.']);
        }

        // If the dossier is already submitted and not "a couriger", show the status
        // EXCEPT if the user explicitly wants to modify (if it was "a couriger")
        if ($etudiant->dossier_statut && $etudiant->dossier_statut !== 'a couriger') {
            return view('portal.pre-inscription-status', [
                'etudiant' => $etudiant,
            ]);
        }

        if ($etudiant->dossier_statut === 'a couriger' && !$request->has('modify')) {
            return view('portal.pre-inscription-status', [
                'etudiant' => $etudiant,
            ]);
        }

        $filieres = Filiere::all();

        return view('portal.pre-inscription-form', [
            'etudiant' => $etudiant,
            'filieres' => $filieres,
        ]);
    }

    public function store(Request $request)
    {
        if (!session('utilisateur_id') || session('utilisateur_role') !== 'etudiant') {
            return redirect()->route('login');
        }

        $etudiant = Etudiant::with('utilisateur')->find(session('utilisateur_id'));

        if (!$etudiant) {
            session()->flush();
            return redirect()->route('login')->withErrors(['email' => 'Session expirée ou utilisateur introuvable. Veuillez vous reconnecter.']);
        }

        // Validate the request
        $request->validate([
            'email_util' => 'required|email',
            'telephone' => 'required',
            'naissance' => 'required|date',
            'filiere_id' => 'required|exists:filieres,id',
            // File validation - only required if new, or always required if student is resubmitting
            'carte_recto' => 'nullable|file|max:2048',
            'carte_verso' => 'nullable|file|max:2048',
            'bac' => 'nullable|file|max:2048',
            'releve_note' => 'nullable|file|max:2048',
            'assurance' => 'nullable|file|max:2048',
            'photo' => 'nullable|file|max:2048',
        ]);

        // Verify if student is accepted in this specific filiere
        $accepted = AcceptedStudent::where('cne', $etudiant->cne)
            ->where('filiere_id', $request->filiere_id)
            ->first();

        if (!$accepted) {
            return back()->withErrors(['filiere_id' => 'Vous n\'êtes pas accepté(e) dans cette filière. Veuillez vérifier votre choix.'])->withInput();
        }

        // Update student info
        $etudiant->utilisateur->email_util = $request->email_util;
        $etudiant->utilisateur->save();

        $etudiant->telephone = $request->telephone;
        $etudiant->naissance = $request->naissance;
        $etudiant->filiere_id = $request->filiere_id;
        $etudiant->dossier_statut = 'en cours'; // Reset to en cours after modification
        
        // Create the folder: {Nom}_{CNE}
        $folderName = Str::slug($etudiant->utilisateur->nom_util . '_' . $etudiant->utilisateur->prenom_util) . '_' . $etudiant->cne;
        $destinationDir = 'uploads/dossiers/' . $folderName;
        $destinationPath = public_path($destinationDir);
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        // Map form fields to DB columns
        $fileMapping = [
            'photo' => 'photo_personnelle',
            'bac' => 'scan_bac',
            'releve_note' => 'releve_notes',
            'carte_recto' => 'scan_cin',
            'carte_verso' => 'scan_cin_verso',
            'assurance' => 'scan_assurance'
        ];

        foreach ($fileMapping as $formKey => $dbColumn) {
            if ($request->hasFile($formKey)) {
                $file = $request->file($formKey);
                // Clear and professional file names
                $originalName = $file->getClientOriginalName();
                $filename = $formKey . '_' . strtoupper($etudiant->cne) . '.' . $file->getClientOriginalExtension();
                $file->move($destinationPath, $filename);
                $etudiant->$dbColumn = $destinationDir . '/' . $filename;
                
                // Track original filename
                $origCol = 'orig_' . $dbColumn;
                $etudiant->$origCol = $originalName;
            }
        }

        $etudiant->save();

        return redirect()->route('pre_inscription.show')->with('success', 'Votre dossier a été mis à jour avec succès et est maintenant en cours de traitement.');
    }

    public function downloadRecu()
    {
        if (!session('utilisateur_id') || session('utilisateur_role') !== 'etudiant') {
            return redirect()->route('login');
        }

        $etudiant = Etudiant::with('utilisateur')->find(session('utilisateur_id'));

        if (!$etudiant) {
            session()->flush();
            return redirect()->route('login');
        }

        if ($etudiant->dossier_statut !== 'accepter') {
            return redirect()->route('pre_inscription.show')->with('error', 'Votre dossier n\'est pas encore accepté.');
        }

        // Return a view that looks like a formal receipt
        return view('portal.recu_pdf', compact('etudiant'));
    }

}
