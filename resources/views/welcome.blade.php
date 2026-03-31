@extends('layouts.app')

@section('content')
<div style="text-align:center; margin-bottom:2rem;">
    <img src="{{ asset('logo_cursus_up.png') }}" alt="Cursus-up Logo" style="height:140px; width:140px; object-fit:cover; margin-bottom:1rem; mix-blend-mode: multiply; filter: contrast(1.1);">
    <h1>Bienvenue sur Cursus-up</h1>
    <p class="subtitle" style="margin-bottom:0.5rem;">Plateforme d'admission de l'École Supérieure de Technologie Oujda</p>
</div>

<div class="action-links">
    <a href="{{ route('login') }}" class="btn">
        <i class="fa-solid fa-folder-plus" style="margin-right:12px;"></i> Créer mon compte
    </a>
    <a href="{{ route('login') }}" class="btn btn-outline" style="margin-top:1rem;">
        <i class="fa-solid fa-right-to-bracket" style="margin-right:12px;"></i>  Se connecter
    </a>
    <a href="{{ route('password.request') }}" class="link" style="margin-top:1.5rem; display:block; text-align:center;">
        <i class="fa-solid fa-key" style="margin-right:8px;"></i> Mot de passe oublié ?
    </a>
</div>
@endsection
