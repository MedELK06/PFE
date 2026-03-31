@extends('layouts.app')

@section('content')
<h1>Dossier Candidat</h1>
<p class="subtitle">Veuillez renseigner vos informations d'identité</p>

@if($errors->any())
    <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#ef4444; font-size:0.9rem;">
        <ul style="margin:0; padding-left:1rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.etudiant.post') }}">
    @csrf
    <div class="input-row">
        <div class="form-group">
            <label class="form-label">Nom</label>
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
        <label class="form-label">Code Massar (CNE)</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-id-badge input-icon"></i>
            <input type="text" name="cne" class="form-control" placeholder="Ex: R123456789" 
                   value="{{ request('cne', old('cne')) }}" 
                   {{ request('cne') ? 'readonly' : '' }} required>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">CIN (Carte d'Identité)</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-address-card input-icon"></i>
            <input type="text" name="cin" class="form-control" placeholder="Ex: AB123456" value="{{ old('cin') }}" required>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Adresse Email</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-envelope input-icon"></i>
            <input type="email" name="email_util" class="form-control" placeholder="exemple@email.com" value="{{ old('email_util') }}" required>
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
        Valider l'inscription <i class="fa-solid fa-check" style="margin-left:12px;"></i>
    </button>
</form>

<div class="text-center mt-4">
    <a href="{{ route('login') }}" class="link" style="font-size:0.95rem; color:var(--text-muted);">
        <i class="fa-solid fa-arrow-left" style="margin-right:8px;"></i> Retour
    </a>
</div>
@endsection
