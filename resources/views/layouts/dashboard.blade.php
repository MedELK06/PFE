<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Portrait de Pré-inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f172a;
            --primary-light: #1e293b;
            --accent: #3b82f6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg-light: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body { background-color: var(--bg-light); color: var(--text-main); min-height: 100vh; display: flex; flex-direction: column; }

        nav { background: white; border-bottom: 2px solid var(--border); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); display: flex; align-items: center; gap: 0.5rem; }
        .nav-links { display: flex; gap: 1.5rem; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--text-muted); font-weight: 500; transition: color 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); }

        .container { flex: 1; width: 100%; max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 2rem; margin-bottom: 2rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        h1, h2, h3 { color: var(--primary); letter-spacing: -0.5px; }

        .badge { padding: 0.5rem 1rem; border-radius: 999px; font-size: 0.85rem; font-weight: 600; text-transform: capitalize; }
        .badge-en-cours { background: #dbeafe; color: #1e40af; }
        .badge-accepter { background: #d1fae5; color: #065f46; }
        .badge-refuser { background: #fee2e2; color: #991b1b; }
        .badge-a-couriger { background: #fef3c7; color: #92400e; }

        .btn { padding: 0.75rem 1.5rem; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s; border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.95rem; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-light); transform: translateY(-2px); }
        .btn-outline { border: 2px solid var(--border); background: transparent; color: var(--text-main); }
        .btn-outline:hover { background: var(--bg-light); border-color: var(--text-muted); }

        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th { text-align: left; padding: 1rem; color: var(--text-muted); font-size: 0.9rem; font-weight: 600; border-bottom: 2px solid var(--border); }
        td { padding: 1.25rem 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tr:hover td { background: var(--bg-light); }

        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main); }
        input, select, textarea { width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border); border-radius: 10px; font-size: 1rem; transition: border-color 0.3s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--accent); }

        .alert { padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #ef4444; }

        footer { background: var(--primary); color: white; padding: 3rem 1rem; text-align: center; margin-top: auto; }

        @media (max-width: 768px) {
            nav { flex-direction: column; gap: 1rem; padding: 1rem; }
            .nav-links { gap: 1rem; flex-wrap: wrap; justify-content: center; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <nav>
        <div class="logo">
            <img src="{{ asset('logo_cursus_up.png') }}" alt="Cursus-up Logo" style="height: 48px; width: 48px; object-fit: cover; mix-blend-mode: multiply; filter: contrast(1.1) brightness(1.05);">
            <span style="color: var(--primary);">Cursus-up</span>
        </div>
        <ul class="nav-links">
            @if(session('utilisateur_role') === 'agent')
                <li><a href="{{ route('agent.dashboard') }}" class="{{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('agent.profile') }}" class="{{ request()->routeIs('agent.profile') ? 'active' : '' }}">Mon Profil</a></li>
            @else
                <li><a href="{{ route('pre_inscription.show') }}" class="{{ request()->routeIs('pre_inscription.show') ? 'active' : '' }}">Ma Pré-inscription</a></li>
                <li><a href="{{ route('etudiant.profile') }}" class="{{ request()->routeIs('etudiant.profile') ? 'active' : '' }}">Mon Profil</a></li>
            @endif
            
            <li style="display: flex; align-items: center; gap: 0.75rem; padding-left: 1rem; border-left: 1px solid var(--border); margin-left: 0.5rem;">
                @php
                    $currentUser = \App\Models\Utilisateur::find(session('utilisateur_id'));
                    $userPhoto = null;
                    if($currentUser) {
                        if($currentUser->role === 'agent' && $currentUser->agent) {
                            $userPhoto = $currentUser->agent->photo;
                        } elseif($currentUser->role === 'etudiant' && $currentUser->etudiant) {
                            $userPhoto = $currentUser->etudiant->photo_personnelle;
                        }
                    }
                @endphp
                <div style="text-align: right; line-height: 1.2;">
                    <div style="font-weight: 700; font-size: 0.85rem; color: var(--primary);">
                        {{ $currentUser ? strtoupper($currentUser->nom_util) : session('utilisateur_nom') }} 
                        {{ $currentUser ? ucfirst($currentUser->prenom_util) : '' }}
                    </div>
                    <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">{{ session('utilisateur_role') }}</div>
                </div>
                <img src="{{ $userPhoto ? asset($userPhoto) : 'https://ui-avatars.com/api/?name='.urlencode($currentUser->nom_util.' '.$currentUser->prenom_util).'&background=f1f5f9&color=64748b' }}" 
                     style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border);">
            </li>

            <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:var(--danger); font-weight:600; cursor:pointer; font-family:inherit; padding: 0.5rem 1rem;">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="list-style:none;">
                    @foreach($errors->all() as $error)
                        <li><i class="fas fa-info-circle"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Cursus-up - École Supérieure de Technologie Oujda (ESTO)</p>
    </footer>

    @yield('scripts')
</body>
</html>
