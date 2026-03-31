@extends('layouts.app')

@section('content')
<h1>Inscription Agent Administratif</h1>
<p class="subtitle">Accès sécurisé au portail administratif</p>

@if($errors->any())
    <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#ef4444; font-size:0.9rem;">
        <ul style="margin:0; padding-left:1rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.agent.post') }}">
    @csrf
    <div class="input-row">
        <div class="form-group">
            <label class="form-label">Nom Complet</label>
            <div class="input-wrapper">
                <i class="fa-regular fa-user input-icon"></i>
                <input type="text" name="nom_util" class="form-control" placeholder="Nom" 
                       value="{{ $nom ?? old('nom_util') }}" 
                       {{ isset($nom) ? 'readonly' : '' }} required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Prénom</label>
            <div class="input-wrapper">
                <input type="text" name="prenom_util" class="form-control" style="padding-left:1rem;" placeholder="Prénom" 
                       value="{{ $prenom ?? old('prenom_util') }}" 
                       {{ isset($prenom) ? 'readonly' : '' }} required>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label" style="color:var(--midnight-blue);">Code Agent Administratif (Identifiant)</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-key input-icon"></i>
            <input type="text" name="code" class="form-control" style="border-color:rgba(15,23,42,0.4);" 
                   placeholder="Code d'accès fourni par l'administration" 
                   value="{{ request('code', old('code')) }}" 
                   {{ request('code') ? 'readonly' : '' }} required>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">CIN (Carte d'Identité)</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-address-card input-icon"></i>
            <input type="text" name="cin" class="form-control" placeholder="Ex: AX123456" 
                   value="{{ $cin ?? old('cin') }}" 
                   {{ isset($cin) ? 'readonly' : '' }} required>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Email Professionnel</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-envelope input-icon"></i>
            <input type="email" name="email_util" class="form-control" placeholder="prenom.nom@universite.edu" 
                   value="{{ $email ?? old('email_util') }}" 
                   {{ isset($email) ? 'readonly' : '' }} required>
        </div>
    </div>

    <div class="input-row">
        <div class="form-group">
            <label class="form-label">Mot de passe</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                <i class="fa-solid fa-eye toggle-password"></i>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Confirmation</label>
            <div class="input-wrapper">
                <input type="password" name="password_confirmation" class="form-control" style="padding-left:1rem;" placeholder="••••••••" required>
                <i class="fa-solid fa-eye toggle-password"></i>
            </div>
        </div>
    </div>

    <button type="submit" class="btn" style="margin-top:1rem;">
        Créer le compte Agent <i class="fa-solid fa-shield-halved" style="margin-left:12px;"></i>
    </button>
</form>

<div class="text-center mt-4">
    <a href="{{ route('login') }}" class="link" style="font-size:0.95rem; color:var(--text-muted);">
        <i class="fa-solid fa-arrow-left" style="margin-right:8px;"></i> Retour
    </a>
</div>
@endsection
