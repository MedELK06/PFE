@extends('layouts.app')

@section('content')
<h1>Récupération de compte</h1>

@if(isset($identifier))
    <p class="subtitle">Identité confirmée pour <strong>{{ $name }}</strong>.<br>Veuillez entrer votre email pour recevoir le nouveau mot de passe.</p>
@else
    <p class="subtitle">Étape 1 : Vérification de votre identité</p>
@endif

@if(session('success'))
    <div style="background:rgba(34,197,94,0.08); border:1px solid rgba(34,197,94,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#22c55e; font-size:0.9rem;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#ef4444; font-size:0.9rem;">
        {{ $errors->first() }}
    </div>
@endif

@if(!isset($identifier))
    <!-- Step 1: Identity Check -->
    <form method="POST" action="{{ route('password.verify') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Identifiant (CNE ou Code Agent)</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-id-card input-icon"></i>
                <input type="text" name="identifier" class="form-control" placeholder="Entrez votre CNE ou Code Agent" value="{{ old('identifier') }}" required>
            </div>
        </div>
        
        <button type="submit" class="btn" style="margin-top:1rem;">
            Vérifier mon identité <i class="fa-solid fa-shield-check" style="margin-left:12px;"></i>
        </button>
    </form>
@else
    <!-- Step 2: Email Confirmation -->
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <input type="hidden" name="identifier" value="{{ $identifier }}">
        
        <div class="form-group">
            <label class="form-label">Votre identifiant (CNE/Code)</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-check-circle input-icon" style="color:#22c55e;"></i>
                <input type="text" class="form-control" value="{{ $identifier }}" disabled>
            </div>
        </div>

        <div class="form-group" style="margin-top:1.5rem;">
            <label class="form-label">Adresse Email associée au compte</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input type="email" name="email_util" class="form-control" placeholder="votre.email@exemple.com" required autofocus>
            </div>
        </div>
        
        <button type="submit" class="btn" style="margin-top:1rem;">
            Envoyer le nouveau mot de passe <i class="fa-solid fa-paper-plane" style="margin-left:12px;"></i>
        </button>
        
        <div class="text-center mt-3">
            <a href="{{ route('password.request') }}" class="link" style="font-size:0.85rem;">Ce n'est pas moi ? Recommencer</a>
        </div>
    </form>
@endif

<div class="text-center mt-4">
    <a href="{{ route('login') }}" class="link" style="font-size:0.95rem; color:var(--text-muted);">
        <i class="fa-solid fa-arrow-left" style="margin-right:8px;"></i> Retour à la connexion
    </a>
</div>
@endsection
