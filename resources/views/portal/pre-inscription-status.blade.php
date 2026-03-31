@extends('layouts.dashboard')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div class="card" style="text-align: center; padding: 4rem 2rem;">
        @if($etudiant->dossier_statut === 'en cours')
            <div style="width:100px; height:100px; background:#dbeafe; color:#1e40af; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:3rem; margin: 0 auto 2rem;">
                <i class="fas fa-clock"></i>
            </div>
            <h1>Dossier en cours de traitement</h1>
            <p style="color:var(--text-muted); margin-top:1rem; font-size:1.1rem;">Votre dossier a été soumis avec succès. Un agent de l'université examine actuellement vos documents.</p>

            @if($etudiant->motif_decision)
                <div style="margin: 2rem 0; padding: 1.2rem; background: #f0f9ff; border: 1px solid #7dd3fc; border-radius: 12px; text-align: left;">
                    <h3 style="color:#0369a1; font-size:1rem; margin-bottom:0.4rem;"><i class="fas fa-comment-dots"></i> Note de l'administration:</h3>
                    <p style="color:var(--primary); font-size:0.95rem;">{{ $etudiant->motif_decision }}</p>
                </div>
            @endif
        
        @elseif($etudiant->dossier_statut === 'accepter')
            <div style="width:100px; height:100px; background:#d1fae5; color:#065f46; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:3rem; margin: 0 auto 2rem;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Félicitations ! Dossier Accepté</h1>
            <p style="color:var(--text-muted); margin-top:1rem; font-size:1.1rem;">Votre pré-inscription est validée par les services académiques.</p>
            
            @if($etudiant->motif_decision)
                <div style="margin: 2rem 0; padding: 1.2rem; background: #f0fdf4; border: 1px solid #86efac; border-radius: 12px; text-align: left;">
                    <h3 style="color:#15803d; font-size:1rem; margin-bottom:0.4rem;"><i class="fas fa-info-circle"></i> Instructions supplémentaires:</h3>
                    <p style="color:var(--primary); font-size:0.95rem;">{{ $etudiant->motif_decision }}</p>
                </div>
            @endif

            <div style="margin-top:2.5rem; display:flex; flex-direction:column; gap:1rem; align-items:center;">
                <a href="{{ route('pre_inscription.recu') }}" class="btn btn-primary" style="background:var(--success); border:none; padding:1rem 2rem; font-size:1.1rem;">
                    <i class="fas fa-download"></i> Télécharger le Reçu de Pré-inscription (PDF)
                </a>
                <p style="font-size:0.9rem; color:var(--text-muted);">Ce document est requis pour votre inscription définitive sur campus.</p>
            </div>

        @elseif($etudiant->dossier_statut === 'a couriger')
            <div style="width:100px; height:100px; background:#fef3c7; color:#92400e; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:3rem; margin: 0 auto 2rem;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1>Dossier à modifier</h1>
            <p style="color:var(--text-muted); margin-top:1rem; font-size:1.1rem;">Certaines informations ou documents de votre dossier sont incorrects ou incomplets.</p>
            
            @if($etudiant->motif_decision)
                <div style="margin: 2rem 0; padding: 1.2rem; background: #fffbeb; border: 1px solid #f59e0b; border-radius: 12px; text-align: left;">
                    <h3 style="color:#92400e; font-size:1rem; margin-bottom:0.4rem;"><i class="fas fa-edit"></i> Correction demandée par l'agent:</h3>
                    <p style="color:var(--primary); font-size:0.95rem;">{{ $etudiant->motif_decision }}</p>
                </div>
            @endif

            <div style="margin-top:1.5rem;">
                <a href="{{ route('pre_inscription.show', ['modify' => 1]) }}" class="btn btn-primary" style="background:var(--warning); border:none; color:white;">
                    <i class="fas fa-edit"></i> Modifier mes informations
                </a>
            </div>

        @elseif($etudiant->dossier_statut === 'refuser')
            <div style="width:100px; height:100px; background:#fee2e2; color:#991b1b; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:3rem; margin: 0 auto 2rem;">
                <i class="fas fa-times-circle"></i>
            </div>
            <h1>Dossier Refusé</h1>
            <p style="color:var(--text-muted); margin-top:1rem; font-size:1.1rem;">Nous regrettons de vous informer que votre dossier de pré-inscription a été refusé.</p>
            
            @if($etudiant->motif_decision)
                <div style="margin: 2rem 0; padding: 1.2rem; background: #fef2f2; border: 1px solid #ef4444; border-radius: 12px; text-align: left;">
                    <h3 style="color:#991b1b; font-size:1rem; margin-bottom:0.4rem;"><i class="fas fa-comment-dots"></i> Motif du refus:</h3>
                    <p style="color:var(--primary); font-size:0.95rem;">{{ $etudiant->motif_decision }}</p>
                </div>
            @endif
        @endif
    </div>

    <!-- Student Info Summary -->
    <div class="card" style="margin-top:2rem;">
        <div class="card-header">
            <h3>Récapitulatif des informations</h3>
        </div>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
            <div>
                <p style="color:var(--text-muted); font-size:0.9rem;">Nom complet</p>
                <p style="font-weight:600;">{{ $etudiant->utilisateur->nom_util }} {{ $etudiant->utilisateur->prenom_util }}</p>
            </div>
            <div>
                <p style="color:var(--text-muted); font-size:0.9rem;">CNE / Code Massar</p>
                <p style="font-weight:600;">{{ $etudiant->cne }}</p>
            </div>
            <div>
                <p style="color:var(--text-muted); font-size:0.9rem;">Filière</p>
                <p style="font-weight:600;">{{ $etudiant->filiere->nom ?? 'Filière #' . $etudiant->filiere_id }}</p>
            </div>
            <div>
                <p style="color:var(--text-muted); font-size:0.9rem;">E-mail de contact</p>
                <p style="font-weight:600;">{{ $etudiant->utilisateur->email_util }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
