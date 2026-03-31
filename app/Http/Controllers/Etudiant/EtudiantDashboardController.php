<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class EtudiantDashboardController extends Controller
{
    public function profile()
    {
        $etudiant = Etudiant::where('id_utilisateur', session('utilisateur_id'))->first();
        if (!$etudiant) return redirect()->route('welcome');
        return view('etudiant.profile', compact('etudiant'));
    }

    public function updateProfile(Request $request)
    {
        $etudiant = Etudiant::where('id_utilisateur', session('utilisateur_id'))->first();
        if (!$etudiant) return redirect()->route('welcome');
        
        $userId = session('utilisateur_id');
        
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:utilisateur,email_util,' . $userId . ',id_utilisateur',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'telephone' => $request->telephone,
            'naissance' => $request->date_naissance,
        ];

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'etudiant_' . $etudiant->cne . '_' . time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/etudiants');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            
            // Delete old photo if exists
            if ($etudiant->photo_personnelle && file_exists(public_path($etudiant->photo_personnelle))) {
                unlink(public_path($etudiant->photo_personnelle));
            }

            $file->move($destinationPath, $filename);
            $data['photo_personnelle'] = 'uploads/etudiants/' . $filename;
        }

        $etudiant->update($data);
        
        // Update user record to keep names and email in sync
        $etudiant->utilisateur->update([
            'nom_util'    => $request->nom,
            'prenom_util' => $request->prenom,
            'email_util'  => $request->email
        ]);

        // Update session data
        session([
            'utilisateur_nom'    => $request->nom,
            'utilisateur_prenom' => $request->prenom,
            'utilisateur_email'  => $request->email,
        ]);

        return redirect()->back()->with('success', 'Votre profil a été mis à jour avec succès.');
    }
}
