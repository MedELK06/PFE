@extends('layouts.app')

@section('content')
<h1>Identification</h1>
<p class="subtitle">Heureux de vous revoir{{ $name ? ', ' . $name : '' }} !</p>

@if($errors->any())
    <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#ef4444; font-size:0.9rem;">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login.post') }}">
    @csrf
    <input type="hidden" name="identifier" value="{{ $identifier }}">
    <input type="hidden" name="role" value="{{ $role }}">

    <div class="form-group">
        <label class="form-label">CNE / Code Agent</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-check-circle input-icon" style="color:var(--success-color);"></i>
            <input type="text" class="form-control" value="{{ $identifier }}" disabled>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Adresse Email</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-envelope input-icon"></i>
            <input type="email" name="email" class="form-control" placeholder="votre.email@exemple.com" value="{{ old('email') }}" required autofocus>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Mot de passe</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
    </div>

    <button type="submit" class="btn">
        Se connecter <i class="fa-solid fa-right-to-bracket" style="margin-left:12px;"></i>
    </button>
</form>

<div class="text-center" style="margin-top:1.5rem;">
    <a href="{{ route('login') }}" class="link" style="font-size:0.95rem; color:var(--text-muted);">
        Ce n'est pas moi ? Changer d'identifiant
    </a>
</div>

<div class="text-center" style="margin-top:1rem;">
    <a href="{{ route('password.request') }}" class="link" style="font-size:0.95rem; color:var(--midnight-blue);">
        <i class="fa-solid fa-key" style="margin-right:8px;"></i> Mot de passe oublié ?
    </a>
</div>
@endsection
