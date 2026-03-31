@extends('layouts.dashboard')

@section('content')
<div style="display: flex; gap: 2rem; align-items: flex-start;">
    <!-- Left: Info & Documents -->
    <div style="flex: 2;">
        <div class="card">
            <div class="card-header">
                <h2>Dossier de l'Étudiant</h2>
                <span class="badge badge-{{ str_replace(' ', '-', $student->dossier_statut ?? 'en cours') }}">
                    {{ $student->dossier_statut ?? 'En cours' }}
                </span>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <h3 style="font-size:1.1rem; margin-bottom:1rem; border-bottom:1px solid var(--border); padding-bottom:0.5rem;">Informations Personnelles</h3>
                    <p><strong>Nom Complets:</strong> {{ $student->utilisateur->nom_util }} {{ $student->utilisateur->prenom_util }}</p>
                    <p><strong>CNE:</strong> {{ $student->cne }}</p>
                    <p><strong>CIN:</strong> {{ $student->cin }}</p>
                    <p><strong>E-mail:</strong> {{ $student->utilisateur->email_util }}</p>
                    <p><strong>Téléphone:</strong> {{ $student->telephone }}</p>
                    <p><strong>Date de Naissance:</strong> {{ $student->naissance }}</p>
                </div>
                <div>
                    <h3 style="font-size:1.1rem; margin-bottom:1rem; border-bottom:1px solid var(--border); padding-bottom:0.5rem;">Inscription</h3>
                    <p><strong>Filière Demandée:</strong> {{ $student->filiere->nom ?? 'Filière #' . $student->filiere_id }}</p>
                    <p><strong>Date de demande:</strong> {{ $student->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            <h3 style="font-size:1.1rem; margin-bottom:1.5rem; border-bottom:1px solid var(--border); padding-bottom:0.5rem;">Documents Téléchargés</h3>
            <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                @php
                    $docs = [
                        'photo_personnelle' => 'Photo Personnelle',
                        'scan_bac' => 'Baccalauréat',
                        'releve_notes' => 'Relevé de Notes',
                        'scan_cin' => 'CIN Recto',
                        'scan_cin_verso' => 'CIN Verso',
                        'scan_assurance' => 'Assurance'
                    ];
                @endphp

                @foreach($docs as $col => $label)
                <div style="background:var(--bg-light); border:1px solid var(--border); border-radius:12px; padding:1rem; text-align:center;">
                    @if($student->$col)
                        @php
                            $extension = pathinfo($student->$col, PATHINFO_EXTENSION);
                            $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                        @endphp
                        
                        @if($isImage)
                            <img src="{{ asset($student->$col) }}" style="width:100%; height:80px; object-fit:cover; border-radius:8px; margin-bottom:0.5rem;">
                        @else
                            <i class="fas fa-file-pdf" style="font-size:2rem; color:var(--danger); margin-bottom:0.5rem;"></i>
                        @endif
                        
                        <div style="font-size:0.85rem; font-weight:600; margin-bottom:0.25rem;">{{ $label }}</div>
                        @php $origCol = 'orig_'.$col; @endphp
                        @if($student->$origCol)
                            <div style="font-size:0.7rem; color:var(--text-muted); margin-bottom:0.5rem; word-break:break-all;" title="{{ $student->$origCol }}">
                                <i class="fas fa-paperclip"></i> {{ Str::limit($student->$origCol, 20) }}
                            </div>
                        @endif
                        <a href="{{ asset($student->$col) }}" target="_blank" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.75rem; width:100%;">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                    @else
                        <div style="color:var(--text-muted); font-style:italic;">Pas encore fourni</div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right: Decision Form -->
    <div style="flex: 1;">
        <div class="card" style="position: sticky; top: 6rem;">
            <h3>Décision du Dossier</h3>
            <p style="font-size:0.9rem; color:var(--text-muted); margin-bottom:1.5rem;">Prenez une décision pour ce dossier de pré-inscription.</p>

            <form action="{{ route('agent.student.status', $student->id_utilisateur) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Statut Final</label>
                    <select name="statut" id="statut_select" required>
                        <option value="en cours" {{ $student->dossier_statut == 'en cours' ? 'selected' : '' }}>En cours</option>
                        <option value="accepter" {{ $student->dossier_statut == 'accepter' ? 'selected' : '' }}>Accepter le dossier</option>
                        <option value="refuser" {{ $student->dossier_statut == 'refuser' ? 'selected' : '' }}>Refuser le dossier</option>
                        <option value="a couriger" {{ $student->dossier_statut == 'a couriger' ? 'selected' : '' }}>Demander correction</option>
                    </select>
                </div>

                <div class="form-group" id="motif_group">
                    <label>Motif / Feedback (Optionnel)</label>
                    <textarea name="motif" rows="4" placeholder="Expliquez pourquoi le dossier a été refusé ou doit être corrigé...">{{ $student->motif_decision }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">
                    <i class="fas fa-save"></i> Enregistrer la Décision
                </button>
            </form>
        </div>
        
        <a href="{{ route('agent.dashboard') }}" class="btn btn-outline" style="width:100%; margin-top:1rem;">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>
@endsection
