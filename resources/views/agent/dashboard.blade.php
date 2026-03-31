@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h1>Gestion des Étudiants</h1>
            <p style="color:var(--text-muted);">Consultez et validez les dossiers de pré-inscription.</p>
        </div>
        <a href="{{ route('agent.export') }}" class="btn btn-primary">
            <i class="fas fa-file-excel"></i> Exporter en Excel (CSV)
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>CNE</th>
                    <th>Filière</th>
                    <th>Statut</th>
                    <th>Date Soumission</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:0.75rem;">
                            @if($student->photo_personnelle)
                                <img src="{{ asset($student->photo_personnelle) }}" style="width:40px; height:40px; border-radius:50%; object-fit: cover; border: 1px solid var(--border);">
                            @else
                                <div style="width:40px; height:40px; background:var(--border); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--text-muted);">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif
                            <div>
                                <div style="font-weight:700;">{{ $student->utilisateur->nom_util }} {{ $student->utilisateur->prenom_util }}</div>
                                <div style="font-size:0.85rem; color:var(--text-muted);">{{ $student->utilisateur->email_util }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-family:monospace; font-weight:600;">{{ $student->cne }}</td>
                    <td>{{ $student->filiere->nom ?? 'Non définie' }}</td>
                    <td>
                        <span class="badge badge-{{ str_replace(' ', '-', $student->dossier_statut ?? 'en cours') }}">
                            {{ $student->dossier_statut ?? 'Nouvelle demande' }}
                        </span>
                    </td>
                    <td style="font-size:0.9rem;">{{ $student->updated_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('agent.student.details', $student->id_utilisateur) }}" class="btn btn-outline" style="padding:0.5rem 1rem; font-size:0.85rem;">
                            <i class="fas fa-eye"></i> Voir Dossier
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:3rem; color:var(--text-muted);">
                        <i class="fas fa-folder-open" style="font-size:3rem; display:block; margin-bottom:1rem; opacity:0.3;"></i>
                        Aucun étudiant trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
