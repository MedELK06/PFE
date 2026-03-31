@extends('layouts.app')

@section('content')
<h1>Créer mon dossier</h1>
<p class="subtitle">Étape 1 : Vérification de votre éligibilité</p>

@if($errors->any())
    <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#ef4444; font-size:0.9rem;">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('register.check.post') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">Identifiant (CNE ou Code Agent)</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-id-card input-icon"></i>
            <input type="text" name="identifier" class="form-control" placeholder="Entrez votre CNE ou Code d'agent" value="{{ old('identifier') }}" required autofocus>
        </div>
        <p style="font-size:0.8rem; color:var(--text-muted); margin-top:0.5rem;">
            Seuls les étudiants figurant sur la liste des acceptés et les agents autorisés peuvent créer un dossier.
        </p>
    </div>

    <button type="submit" class="btn">
        Vérifier l'identifiant <i class="fa-solid fa-shield-check" style="margin-left:12px;"></i>
    </button>
</form>

<div class="text-center mt-4">
    <span style="color:var(--text-muted); font-size:0.95rem;">Déjà inscrit ?</span>
    <a href="{{ route('login') }}" class="link" style="margin-left:8px;">Se connecter</a>
</div>

<div class="text-center" style="margin-top:1.5rem;">
    <a href="{{ route('welcome') }}" class="link" style="font-size:0.95rem; color:var(--text-muted);">
        <i class="fa-solid fa-arrow-left" style="margin-right:8px;"></i> Retour
    </a>
</div>
@endsection
