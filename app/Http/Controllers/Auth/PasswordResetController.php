<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Etudiant;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewPasswordMail;
use Illuminate\Support\Str;
use App\Http\Requests\Auth\VerifyIdentifierRequest;

class PasswordResetController extends Controller
{
    public function showForgotPassword(Request $request) {
        $identifier = $request->query('identifier');
        $name = $request->query('name');
        return view('auth.forgot-password', compact('identifier', 'name'));
    }

    public function verifyForgotPassword(VerifyIdentifierRequest $request) {
        $id = $request->identifier;

        // Check if an account exists for this identifier
        $etudiant = Etudiant::where('cne', $id)->with('utilisateur')->first();
        if ($etudiant) {
            $name = $etudiant->utilisateur->prenom_util . ' ' . $etudiant->utilisateur->nom_util;
            return redirect()->route('password.request', ['identifier' => $id, 'name' => $name]);
        }

        $agent = Agent::where('code', $id)->with('utilisateur')->first();
        if ($agent) {
             $name = $agent->utilisateur->prenom_util . ' ' . $agent->utilisateur->nom_util;
            return redirect()->route('password.request', ['identifier' => $id, 'name' => $name]);
        }

        return back()->withErrors(['identifier' => "Aucun compte n'a été trouvé avec cet identifiant."]);
    }

    public function sendNewPassword(Request $request) {
        $request->validate([
            'email_util' => 'required|email',
            'identifier' => 'required|string',
        ]);

        $user = Utilisateur::with(['etudiant', 'agent'])
            ->where('email_util', $request->email_util)->first();

        if (!$user) return back()->withErrors(['email_util' => 'Aucun compte associé à cet email.']);

        // Check instance ownership
        $match = false;
        if ($user->role === 'etudiant') $match = ($user->etudiant->cne === $request->identifier);
        elseif ($user->role === 'agent') $match = ($user->agent->code === $request->identifier);

        if (!$match) return back()->withErrors(['identifier' => 'L\'identifiant ne correspond pas au compte.']);

        $newPassword = Str::random(10);
        $user->password = Hash::make($newPassword);
        $user->save();

        try {
            Mail::to($user->email_util)->send(new NewPasswordMail($newPassword));
            return back()->with('success', "Mot de passe réinitialisé. Vérifiez votre email ({$user->email_util}).");
        } catch (\Exception $e) {
            return back()->withErrors(['email_util' => "Erreur d'envoi d'email : " . $e->getMessage()]);
        }
    }
}
