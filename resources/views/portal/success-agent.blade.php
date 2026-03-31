@extends('layouts.app')

@section('content')
<div class="text-center">
    {{-- Animated Welcome Icon --}}
    <div style="width:100px; height:100px; background:linear-gradient(135deg, rgba(15,23,42,0.08), rgba(15,23,42,0.15)); color:var(--midnight-blue); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:3.5rem; margin:0 auto 1.5rem; animation:successPop 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;">
        <i class="fa-solid fa-shield-halved"></i>
    </div>

    <h2 style="font-size:2.2rem; font-weight:800; color:var(--midnight-blue); margin-bottom:0.5rem;">
        Bienvenue, <span style="position:relative;">Mr. {{ ucfirst($prenom) }} {{ strtoupper($nom) }}<span style="position:absolute; bottom:-4px; left:0; width:100%; height:3px; background:var(--midnight-blue); border-radius:2px;"></span></span>
    </h2>
    <p class="subtitle" style="margin-bottom:2rem;">Votre compte administratif a été créé avec succès.</p>

    {{-- Status Card --}}
    <div style="background:var(--mist-gray-light); border:2px solid var(--mist-gray-dark); border-radius:20px; overflow:hidden; margin-bottom:2rem; text-align:left;">
        {{-- Dark Header --}}
        <div style="background:var(--midnight-blue); padding:1.5rem 2rem; display:flex; align-items:center; gap:1rem;">
            <i class="fa-solid fa-building-columns" style="color:rgba(255,255,255,0.7); font-size:2rem;"></i>
            <div>
                <div style="color:rgba(255,255,255,0.6); font-size:0.8rem; text-transform:uppercase; letter-spacing:1px;">Portail Administratif</div>
                <div style="color:#fff; font-weight:700; font-size:1.1rem;">Compte Agent Validé</div>
            </div>
            <div style="margin-left:auto; background:rgba(16,185,129,0.2); border:1px solid rgba(16,185,129,0.5); border-radius:8px; padding:0.4rem 1rem;">
                <span style="color:#10b981; font-size:0.85rem; font-weight:600;">● Actif</span>
            </div>
        </div>

        {{-- Body --}}
        <div style="padding:1.5rem 2rem;">
            <p style="color:var(--text-muted); font-size:1rem; line-height:1.7;">
                Votre accès au portail administratif est maintenant confirmé. Vous pouvez désormais vous connecter pour accéder à l'espace de gestion des dossiers de pré-inscription.
            </p>
            <div style="margin-top:1.5rem; padding:1rem; background:#fff; border:1px solid var(--mist-gray-dark); border-radius:10px; display:flex; align-items:center; gap:1rem;">
                <i class="fa-solid fa-circle-info" style="color:var(--midnight-blue); font-size:1.3rem;"></i>
                <div style="font-size:0.9rem; color:var(--midnight-blue);">
                    <strong>Note :</strong> Gardez votre code agent confidentiel. Il ne peut pas être récupéré en cas de perte.
                </div>
            </div>
        </div>
    </div>

    {{-- Action buttons --}}
    <a href="{{ route('login') }}" class="btn" style="margin-bottom:1rem;">
        <i class="fa-solid fa-right-to-bracket" style="margin-right:12px;"></i> Accéder à mon espace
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
