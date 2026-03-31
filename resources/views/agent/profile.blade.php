@extends('layouts.dashboard')

@section('styles')
<style>
    .profile-header {
        background: linear-gradient(120deg, var(--primary) 0%, var(--primary-light) 100%);
        height: 120px;
        border-radius: 20px 20px 0 0;
        position: relative;
        margin-bottom: 80px;
    }
    
    .profile-avatar-container {
        position: absolute;
        bottom: -45px;
        left: 40px;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 4px solid white;
        background: white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .profile-avatar-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .profile-avatar-container:hover img {
        transform: scale(1.1);
    }
    
    .profile-avatar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        opacity: 0;
        transition: opacity 0.3s;
        cursor: pointer;
    }
    
    .profile-avatar-container:hover .profile-avatar-overlay {
        opacity: 1;
    }
    
    .profile-title {
        position: absolute;
        bottom: -70px;
        left: 180px;
    }
    
    .profile-title h2 {
        margin: 0;
        font-size: 1.8rem;
        color: var(--primary);
    }
    
    .profile-title p {
        margin: 0;
        color: var(--text-muted);
        font-weight: 500;
    }
    
    .profile-card {
        background: white;
        border-radius: 0 0 20px 20px;
        padding: 2rem 2.5rem;
        border: 1px solid var(--border);
        border-top: none;
    }
    
    .form-section {
        margin-bottom: 2.5rem;
    }
    
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border);
    }
    
    .form-section-title i {
        color: var(--accent);
    }
    
    .input-wrapper {
        position: relative;
    }
    
    .input-wrapper i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
    }
    
    .input-wrapper input {
        padding-left: 2.8rem;
    }
    
    .readonly-field {
        background-color: #f1f5f9;
        cursor: not-allowed;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15,23,42,0.6);
        backdrop-filter: blur(4px);
        align-items: center;
        justify-content: center;
    }
    .modal-content {
        background-color: white;
        padding: 2.5rem;
        border-radius: 20px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        position: relative;
    }
    .modal-header {
        margin-bottom: 2rem;
        border-bottom: 1px solid var(--border);
        padding-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div class="profile-header">
        <div class="profile-avatar-container">
            <img id="avatar-preview" src="{{ $agent->photo ? asset($agent->photo) : 'https://ui-avatars.com/api/?name='.urlencode($agent->utilisateur->nom_util.' '.$agent->utilisateur->prenom_util).'&background=10B981&color=fff&size=200' }}" alt="Avatar">
            <label for="photo-upload" class="profile-avatar-overlay">
                <i class="fas fa-camera fa-2x"></i>
            </label>
        </div>
        <div class="profile-title">
            <h2>{{ strtoupper($agent->utilisateur->nom_util) }} {{ ucfirst($agent->utilisateur->prenom_util) }}</h2>
            <p>Code Agent: <span style="font-weight: 700; color: #fff; background: var(--accent); padding: 2px 8px; border-radius: 4px;">#{{ $agent->code }}</span></p>
        </div>
    </div>

    <div class="profile-card">
        @if(session('success'))
            <div style="background:rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#15803d; font-size:0.95rem;">
                <i class="fa-solid fa-check-circle" style="margin-right:8px;"></i> {{ session('success') }}
            </div>
        @endif
        
        @if($errors->any())
            <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:1rem; margin-bottom:1.5rem; color:#ef4444; font-size:0.9rem;">
                <ul style="margin:0; padding-left:1rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('agent.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <input type="file" id="photo-upload" name="photo" accept="image/*" style="display: none;">

            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-user-circle"></i> Informations Personnelles
                </div>
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label>Nom de famille</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user-tag"></i>
                            <input type="text" name="nom" class="form-control" value="{{ old('nom', $agent->utilisateur->nom_util) }}" required placeholder="Ex: ALAMI">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $agent->utilisateur->prenom_util) }}" required placeholder="Ex: Mohamed">
                        </div>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                    <div class="form-group">
                        <label>Numéro CIN</label>
                        <div class="input-wrapper">
                            <i class="fas fa-id-card"></i>
                            <input type="text" name="cin" class="form-control" value="{{ old('cin', $agent->cin) }}" required placeholder="Ex: AB123456">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Date de Naissance</label>
                        <div class="input-wrapper">
                            <i class="fas fa-calendar-alt"></i>
                            <input type="date" name="naissance" class="form-control" value="{{ old('naissance', $agent->naissance) }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-briefcase"></i> Contact & Professionnel
                </div>
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                    <div class="form-group">
                        <label>Email Académique</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email_univ" class="form-control" value="{{ old('email_univ', $agent->utilisateur->email_util) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Téléphone Professionnel</label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone"></i>
                            <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $agent->telephone) }}" required placeholder="Ex: 06 00 00 00 00">
                        </div>
                    </div>
                </div>
                
                <div class="form-group" style="margin-top: 1.5rem;">
                    <label>Code Agent (Identifiant Unique)</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock" style="color: var(--text-muted); opacity: 0.5;"></i>
                        <input type="text" value="{{ $agent->code }}" readonly class="form-control readonly-field">
                    </div>
                    <small style="color: var(--text-muted); font-size: 0.75rem;">Ce code est généré par le système et ne peut être modifié.</small>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; gap: 1rem; border-top: 1px solid var(--border); padding-top: 2rem; margin-top: 1rem;">
                <button type="button" class="btn btn-outline" style="color: #ef4444; border-color: #fecaca;" onclick="openPasswordModal()">
                    <i class="fas fa-key"></i> Changer le mot de passe
                </button>
                <div style="display: flex; gap: 1rem;">
                    <a href="{{ route('agent.dashboard') }}" class="btn btn-outline" style="padding: 0.8rem 2rem; text-decoration: none;">
                        Retour
                    </a>
                    <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2.5rem; background: var(--accent);">
                        <i class="fas fa-save"></i> Enregistrer le profil
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Password Change Modal -->
<div id="passwordModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 style="margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-lock" style="color: var(--accent);"></i> Sécuriser mon compte
            </h3>
        </div>
        <form action="{{ route('profile.change_password') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Mot de passe actuel</label>
                <div class="input-wrapper">
                    <i class="fas fa-shield-alt"></i>
                    <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                </div>
            </div>
            <div class="form-group">
                <label>Nouveau mot de passe</label>
                <div class="input-wrapper">
                    <i class="fas fa-key"></i>
                    <input type="password" name="new_password" class="form-control" required placeholder="Min. 6 caractères">
                </div>
            </div>
            <div class="form-group">
                <label>Confirmer le nouveau mot de passe</label>
                <div class="input-wrapper">
                    <i class="fas fa-check-double"></i>
                    <input type="password" name="new_password_confirmation" class="form-control" required placeholder="Répétez le mot de passe">
                </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: var(--accent);">
                    Mettre à jour mon mot de passe
                </button>
                <button type="button" class="btn btn-outline" style="width: 100%; justify-content: center;" onclick="closePasswordModal()">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openPasswordModal() {
        document.getElementById('passwordModal').style.display = 'flex';
    }
    function closePasswordModal() {
        document.getElementById('passwordModal').style.display = 'none';
    }
    // Close modal when clicking outside
    window.onclick = function(event) {
        let modal = document.getElementById('passwordModal');
        if (event.target == modal) {
            closePasswordModal();
        }
    }

    document.getElementById('photo-upload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
