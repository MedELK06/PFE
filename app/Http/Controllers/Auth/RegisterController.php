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
use App\Http\Requests\Registration\StoreEtudiantRequest;
use App\Http\Requests\Registration\StoreAgentRequest;

class RegisterController extends Controller
{
    public function showRegistrationCheck() {
        if (session('utilisateur_id')) return $this->redirectToSuccess();
        return view('auth.verify-id');
    }

    public function verifyRegistrationId(VerifyIdentifierRequest $request) {
        $id = $request->identifier;

        if (Etudiant::where('cne', $id)->first()) return redirect()->route('login')->with('info', 'Vous avez déjà un compte pour cet identifiant. Veuillez vous connecter.');
        if (Agent::where('code', $id)->first()) return redirect()->route('login')->with('info', 'Ce code agent possède déjà un compte. Veuillez vous connecter.');

        if (AcceptedStudent::where('cne', $id)->first()) {
            return redirect()->route('register.etudiant', ['cne' => $id]);
        }

        if (AuthorizedAgent::where('code', $id)->first()) {
            return redirect()->route('register.agent', ['code' => $id]);
        }

        return back()->withErrors(['identifier' => "Cet identifiant n'est pas autorisé pour l'inscription."]);
    }

    public function showRegister(Request $request) {
        $cne = $request->query('cne');
        $code = $request->query('code');
        
        if ($cne) {
            $accepted = AcceptedStudent::where('cne', $cne)->first();
            if (!$accepted) return redirect()->route('register.check')->withErrors(['identifier' => 'CNE invalide.']);
            return view('auth.register-etudiant', [
                'cne' => $cne,
                'nom' => $accepted->nom,
                'prenom' => $accepted->prenom
            ]);
        }
        
        if ($code) {
            $authorized = AuthorizedAgent::where('code', $code)->first();
            if (!$authorized) return redirect()->route('register.check')->withErrors(['identifier' => 'Code agent invalide.']);
            return view('auth.register-agent', [
                'code' => $code,
                'nom' => $authorized->nom,
                'prenom' => $authorized->prenom,
                'cin' => $authorized->cin,
                'email' => $authorized->email_academique
            ]);
        }
        
        return redirect()->route('register.check');
    }

    public function registerEtudiant(StoreEtudiantRequest $request) {
        $accepted = AcceptedStudent::where('cne', $request->cne)->first();
        if (!$accepted) {
            return back()->withErrors(['cne' => 'Identifiant non reconnu ou non autorisé.']);
        }

        // Strict verification of identity
        if (strtoupper($accepted->nom) !== strtoupper($request->nom_util) || 
            strtoupper($accepted->prenom) !== strtoupper($request->prenom_util)) {
            return back()->withErrors(['nom_util' => 'L\'identité ne correspond pas au CNE fourni.']);
        }

        $user = Utilisateur::create([
            'nom_util'    => $request->nom_util,
            'prenom_util' => $request->prenom_util,
            'email_util'  => $request->email_util,
            'password'    => Hash::make($request->password),
            'role'        => 'etudiant',
        ]);

        Etudiant::create([
            'id_utilisateur' => $user->id_utilisateur,
            'cne'            => $request->cne,
            'cin'            => $request->cin,
        ]);

        $this->setSession($user);
        return redirect()->route('pre_inscription.show');
    }

    public function registerAgent(StoreAgentRequest $request) {
        $authorized = AuthorizedAgent::where('code', $request->code)->first();
        if (!$authorized) {
            return back()->withErrors(['code' => 'Code agent non autorisé.']);
        }

        // Strict verification of identity
        if (strtoupper($authorized->nom) !== strtoupper($request->nom_util)) {
            return back()->withErrors(['nom_util' => 'L\'identité ne correspond pas au code agent fourni.']);
        }

        $user = Utilisateur::create([
            'nom_util'    => $request->nom_util,
            'prenom_util' => $request->prenom_util,
            'role'        => 'agent',
            'email_util'  => $request->email_util,
            'password'    => Hash::make($request->password),
        ]);

        Agent::create([
            'id_utilisateur' => $user->id_utilisateur,
            'code'           => $request->code,
            'cin'            => $request->cin,
            'nom'            => $request->nom_util,
            'prenom'         => $request->prenom_util,
            'age'            => $authorized->age ?? null,
            'telephone'      => $authorized->telephone ?? '',
        ]);

        $this->setSession($user);
        return $this->redirectToSuccess();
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
