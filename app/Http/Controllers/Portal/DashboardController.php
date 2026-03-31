<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function welcome() {
        if (session('utilisateur_id')) {
            $role = session('utilisateur_role');
            return redirect()->route($role === 'agent' ? 'success.agent' : 'pre_inscription.show');
        }
        return view('welcome');
    }

    public function successEtudiant() {
        if (!session('utilisateur_id') || session('utilisateur_role') !== 'etudiant') {
            return redirect()->route('welcome');
        }
        return view('portal.success-etudiant', [
            'nom'    => session('utilisateur_nom'),
            'prenom' => session('utilisateur_prenom'),
            'email'  => session('utilisateur_email'),
            'cne'    => session('etudiant_cne'),
        ]);
    }

    public function successAgent() {
        if (!session('utilisateur_id') || session('utilisateur_role') !== 'agent') {
            return redirect()->route('welcome');
        }
        return view('portal.success-agent', [
            'nom'    => session('utilisateur_nom'),
            'prenom' => session('utilisateur_prenom'),
        ]);
    }

    public function changePassword(Request $request) {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $user = \App\Models\Utilisateur::find(session('utilisateur_id'));
        
        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Votre mot de passe a été modifié avec succès.');
    }
}
