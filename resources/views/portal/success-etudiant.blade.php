@extends('layouts.app')

@section('content')
<div class="text-center">
    <div class="success-icon">
        <i class="fa-solid fa-check"></i>
    </div>
    <h2 style="font-size:2rem; font-weight:800; color:var(--midnight-blue); margin-bottom:0.5rem;">Inscription Réussie !</h2>
    <p class="subtitle">Votre dossier de candidature a été enregistré.</p>

    {{-- RECEIPT CARD --}}
    <div style="background:var(--mist-gray-light); border:2px solid var(--mist-gray-dark); border-radius:20px; padding:2rem; margin-bottom:2rem; text-align:left; position:relative; overflow:hidden;">
        {{-- Header strip --}}
        <div style="background:var(--midnight-blue); margin:-2rem -2rem 1.5rem -2rem; padding:1.5rem 2rem; display:flex; align-items:center; gap:1rem;">
            <i class="fa-solid fa-university" style="color:rgba(255,255,255,0.8); font-size:2rem;"></i>
            <div>
                <div style="color:rgba(255,255,255,0.6); font-size:0.8rem; text-transform:uppercase; letter-spacing:1px;">Université — Portail de Pré-inscription</div>
                <div style="color:#fff; font-weight:700; font-size:1.1rem;">Bordereau de Pré-inscription</div>
            </div>
        </div>

        {{-- Info rows --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
            <div style="background:#fff; border:1px solid var(--mist-gray-dark); border-radius:10px; padding:1rem;">
                <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.3rem;">Nom</div>
                <div style="font-weight:700; color:var(--midnight-blue); font-size:1.05rem;">{{ strtoupper($nom) }}</div>
            </div>
            <div style="background:#fff; border:1px solid var(--mist-gray-dark); border-radius:10px; padding:1rem;">
                <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.3rem;">Prénom</div>
                <div style="font-weight:700; color:var(--midnight-blue); font-size:1.05rem;">{{ ucfirst($prenom) }}</div>
            </div>
            <div style="background:#fff; border:1px solid var(--mist-gray-dark); border-radius:10px; padding:1rem;">
                <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.3rem;">Adresse Email</div>
                <div style="font-weight:600; color:var(--midnight-blue); font-size:0.95rem; word-break:break-all;">{{ $email }}</div>
            </div>
            <div style="background:#fff; border:1px solid var(--mist-gray-dark); border-radius:10px; padding:1rem;">
                <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.3rem;">Code Massar (CNE)</div>
                <div style="font-weight:700; color:var(--midnight-blue); font-size:1.05rem; font-family:monospace;">{{ strtoupper($cne) }}</div>
            </div>
        </div>

        <div style="margin-top:1.5rem; padding:1rem; background:rgba(16,185,129,0.06); border:1px dashed rgba(16,185,129,0.4); border-radius:10px; display:flex; align-items:center; gap:1rem;">
            <i class="fa-solid fa-circle-check" style="color:#10b981; font-size:1.5rem;"></i>
            <div style="font-size:0.9rem; color:#065f46; font-weight:500;">Statut : <strong>Inscription validé</strong> — En attente de traitement administratif</div>
        </div>
    </div>
    <a href="{{ route('login') }}" class="btn" style="margin-bottom:1rem;">
        <i class="fa-solid fa-right-to-bracket" style="margin-right:12px;"></i> Continuer ma pre-inscription </a>
    <!-- 
    {{-- Download Button --}}
    <button type="button" class="btn download-btn" onclick="window.print()">
        <i class="fa-solid fa-download" style="margin-right:12px;"></i> Télécharger le Reçu (Imprimer)
    </button>
-->
    <div style="margin-top:1.5rem;">
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" style="background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:0.9rem; font-family:inherit;">
                <i class="fa-solid fa-right-from-bracket" style="margin-right:5px;"></i> Déconnexion
            </button>
        </form>
    </div>
</div>
@endsection
