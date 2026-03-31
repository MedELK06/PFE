@extends('layouts.app')

@section('content')
<div class="text-center">
    <div class="success-icon">
        <i class="fa-solid fa-check"></i>
    </div>
    <h2 style="font-size: 2rem; font-weight: 800; color: var(--midnight-blue); margin-bottom: 0.5rem;">Inscription Réussie</h2>
    <p class="subtitle">Votre compte a été enregistré avec succès.</p>

    <div style="padding:2.5rem; background:rgba(16,185,129,0.05); border:2px dashed rgba(16,185,129,0.3); border-radius:16px; margin-bottom:2rem;">
        <i class="fa-solid fa-file-pdf" style="font-size:3.5rem; color:#ef4444; margin-bottom:1.5rem; display:block;"></i>
        <h3 style="margin-bottom:0.5rem; font-weight:600; font-size:1.3rem;">Bordereau de Pré-inscription</h3>
        <p style="font-size:0.95rem; color:var(--text-muted); margin-bottom:1.5rem; line-height:1.5;">
            Veuillez télécharger et imprimer ce document officiel pour finaliser votre dossier physique.
        </p>
        <a href="#" class="btn download-btn" onclick="alert('Téléchargement PDF en cours de développement.')">
            <i class="fa-solid fa-download" style="margin-right:12px;"></i> Télécharger le PDF
        </a>
    </div>

    <a href="{{ route('login') }}" class="link" style="font-size:1.05rem;">
        Accéder à la connexion <i class="fa-solid fa-arrow-right" style="margin-left:8px;"></i>
    </a>

    <div style="margin-top:1rem;">
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" style="background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:0.9rem; font-family:inherit;">
                <i class="fa-solid fa-right-from-bracket" style="margin-right:5px;"></i> Déconnexion
            </button>
        </form>
    </div>
</div>
@endsection
