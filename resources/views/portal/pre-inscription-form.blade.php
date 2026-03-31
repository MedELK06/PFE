@extends('layouts.dashboard')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h1>Détails du Dossier</h1>
                <p style="color:var(--text-muted);">Veuillez compléter votre dossier d'inscription.</p>
            </div>
            @if($etudiant->dossier_statut === 'a couriger')
                <span class="badge badge-a-couriger">Correction demandée</span>
            @endif
        </div>

        <form method="POST" action="{{ route('pre_inscription.store') }}" enctype="multipart/form-data">
            @csrf

            <h3 style="margin-bottom:1.5rem; color:var(--primary); border-bottom:1px solid var(--border); padding-bottom:0.5rem;">Informations Personnelles</h3>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" value="{{ $etudiant->utilisateur->nom_util }}" readonly style="background:var(--bg-light);">
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" value="{{ $etudiant->utilisateur->prenom_util }}" readonly style="background:var(--bg-light);">
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label>Code Massar (CNE)</label>
                    <input type="text" value="{{ $etudiant->cne }}" readonly style="background:var(--bg-light);">
                </div>
                <div class="form-group">
                    <label>CIN (Carte d'Identité)</label>
                    <input type="text" value="{{ $etudiant->cin }}" readonly style="background:var(--bg-light);">
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label>Adresse Email de contact</label>
                    <input type="email" name="email_util" value="{{ old('email_util', $etudiant->utilisateur->email_util) }}" required>
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone', $etudiant->telephone) }}" required placeholder="+212 6...">
                </div>
            </div>

            <div class="form-group">
                <label>Date de Naissance</label>
                <input type="date" name="naissance" value="{{ old('naissance', $etudiant->naissance) }}" required>
            </div>

            <div class="form-group">
                <label>Filière Demandée</label>
                <select name="filiere_id" required>
                    <option value="">Sélectionnez votre filière</option>
                    @foreach($filieres as $filiere)
                        <option value="{{ $filiere->id }}" {{ old('filiere_id', $etudiant->filiere_id) == $filiere->id ? 'selected' : '' }}>
                            {{ $filiere->nom }}
                        </option>
                    @endforeach
                </select>
                <p style="font-size:0.8rem; color:var(--text-muted); mt-1">Note: Vous ne pouvez choisir que la filière dans laquelle vous avez été accepté(e).</p>
            </div>

            <h3 style="margin: 2rem 0 1.5rem; color:var(--primary); border-bottom:1px solid var(--border); padding-bottom:0.5rem;">Documents Numérisés (PDF ou Images)</h3>
            <p style="font-size:0.9rem; color:var(--text-muted); margin-bottom:1.5rem;">
                @if($etudiant->dossier_statut === 'a couriger')
                    Veuillez re-télécharger uniquement les documents qui nécessitent une correction.
                @else
                    Tous les documents sont obligatoires pour une première soumission.
                @endif
            </p>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label>CIN Recto</label>
                    <input type="file" name="carte_recto" {{ $etudiant->dossier_statut ? '' : 'required' }} accept="image/*,application/pdf">
                </div>
                <div class="form-group">
                    <label>CIN Verso</label>
                    <input type="file" name="carte_verso" {{ $etudiant->dossier_statut ? '' : 'required' }} accept="image/*,application/pdf">
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label>Attestation du Baccalauréat</label>
                    <input type="file" name="bac" {{ $etudiant->dossier_statut ? '' : 'required' }} accept="image/*,application/pdf">
                </div>
                <div class="form-group">
                    <label>Relevé de Notes</label>
                    <input type="file" name="releve_note" {{ $etudiant->dossier_statut ? '' : 'required' }} accept="image/*,application/pdf">
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label>Attestation d'Assurance</label>
                    <input type="file" name="assurance" {{ $etudiant->dossier_statut ? '' : 'required' }} accept="image/*,application/pdf">
                </div>
                <div class="form-group">
                    <label>Photo Personnelle (Format passeport)</label>
                    <input type="file" name="photo" {{ $etudiant->dossier_statut ? '' : 'required' }} accept="image/*">
                </div>
            </div>

            <div style="margin-top:2.5rem; display:flex; gap:1rem;">
                <button type="submit" class="btn btn-primary" style="padding:1rem 2.5rem;">
                    {{ $etudiant->dossier_statut === 'a couriger' ? 'Mettre à jour le dossier' : 'Soumettre le dossier' }}
                    <i class="fas fa-paper-plane" style="margin-left:8px;"></i>
                </button>
                @if($etudiant->dossier_statut === 'a couriger')
                    <a href="{{ route('pre_inscription.show') }}" class="btn btn-outline">Annuler</a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
