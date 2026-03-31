@extends('layouts.app')

@section('content')
<h1>Identification</h1>
<p class="subtitle">Entrez votre identifiant pour continuer</p>

@if($errors->any())
    <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#ef4444; font-size:0.9rem;">
        {{ $errors->first() }}
    </div>
@endif

@if(session('info'))
    <div style="background:rgba(59,130,246,0.08); border:1px solid rgba(59,130,246,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#3b82f6; font-size:0.9rem;">
        {{ session('info') }}
    </div>
@endif

<form method="POST" action="{{ route('login.verify.id') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">Identifiant (CNE ou Code Agent)</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-id-card input-icon"></i>
            <input type="text" name="identifier" class="form-control" placeholder="Entrez votre CNE ou Code Agent" value="{{ old('identifier') }}" required autofocus>
        </div>
    </div>

    <button type="submit" class="btn">
        Continuer <i class="fa-solid fa-arrow-right" style="margin-left:12px;"></i>
    </button>
</form>

<div class="text-center" style="margin-top:1.5rem;">
    <a href="{{ route('password.request') }}" class="link" style="font-size:0.95rem; color:var(--midnight-blue);">
        <i class="fa-solid fa-key" style="margin-right:8px;"></i> Mot de passe oublié ?
    </a>
</div>

<div class="text-center" style="margin-top:1.5rem;">
    <a href="{{ route('welcome') }}" class="link" style="font-size:0.95rem; color:var(--text-muted);">
        <i class="fa-solid fa-arrow-left" style="margin-right:8px;"></i> Retour
    </a>
</div>
@endsection
