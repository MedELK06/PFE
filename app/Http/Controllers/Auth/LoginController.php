<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Etudiant;
use App\Models\Utilisateur;
use App\Models\AcceptedStudent;
use App\Models\AuthorizedAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Auth\VerifyIdentifierRequest;
use App\Http\Requests\Auth\LoginCredentialsRequest;

class LoginController extends Controller
{
    public function showLogin() {
        if (session('utilisateur_id')) return $this->redirectToSuccess();
        return view('auth.login');
    }

    public function verifyLoginId(VerifyIdentifierRequest $request) {
        $id = $request->identifier;

        $etudiant = Etudiant::where('cne', $id)->with('utilisateur')->first();
        if ($etudiant) return redirect()->route('login.password', ['identifier' => $id, 'role' => 'etudiant']);

        $agent = Agent::where('code', $id)->with('utilisateur')->first();
        if ($agent) return redirect()->route('login.password', ['identifier' => $id, 'role' => 'agent']);

        $accepted = AcceptedStudent::where('cne', $id)->first();
        if ($accepted) return redirect()->route('register.etudiant', ['cne' => $id])->with('info', 'Bienvenue ! Veuillez finaliser votre dossier.');

        $authorized = AuthorizedAgent::where('code', $id)->first();
        if ($authorized) return redirect()->route('register.agent', ['code' => $id])->with('info', 'Bienvenue ! Veuillez finaliser votre compte agent.');

        return back()->withErrors(['identifier' => "Identifiant non reconnu. Si vous êtes nouveau, assurez-vous d'être sur la liste des acceptés."]);
    }

    public function showLoginPassword(Request $request) {
        $identifier = $request->query('identifier');
        $role = $request->query('role');
        
        if (!$identifier || !$role) return redirect()->route('login');

        $name = "";
        if ($role === 'etudiant') {
            $e = Etudiant::where('cne', $identifier)->with('utilisateur')->first();
            $name = $e ? $e->utilisateur->prenom_util . ' ' . $e->utilisateur->nom_util : "";
        } else {
            $a = Agent::where('code', $identifier)->with('utilisateur')->first();
            $name = $a ? $a->utilisateur->prenom_util . ' ' . $a->utilisateur->nom_util : "";
        }

        return view('auth.login-password', compact('identifier', 'role', 'name'));
    }

    public function login(LoginCredentialsRequest $request) {
        $user = Utilisateur::where('email_util', $request->email)->first();

        $authorized = false;
        if ($user) {
            if ($request->role === 'etudiant' && $user->etudiant && $user->etudiant->cne === $request->identifier) {
                $authorized = true;
            } elseif ($request->role === 'agent' && $user->agent && $user->agent->code === $request->identifier) {
                $authorized = true;
            }
        }

        if (!$authorized || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Email ou mot de passe incorrect pour cet identifiant.'])->withInput();
        }

        $this->setSession($user);
        return $this->redirectToSuccess();
    }

    public function logout(Request $request) {
        $request->session()->flush();
        return redirect()->route('welcome');
    }

    protected function setSession($user) {
        session([
            'utilisateur_id'     => $user->id_utilisateur,
            'utilisateur_role'   => $user->role,
            'utilisateur_nom'    => $user->nom_util,
            'utilisateur_prenom' => $user->prenom_util,
            'utilisateur_email'  => $user->email_util,
        ]);
        if ($user->etudiant) session(['etudiant_cne' => $user->etudiant->cne]);
        if ($user->agent)    session(['agent_code' => $user->agent->code]);
    }

    protected function redirectToSuccess() {
        $role = session('utilisateur_role');
        return redirect()->route($role === 'agent' ? 'agent.dashboard' : 'pre_inscription.show');
    }
}
