<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursus-up - Pré-inscription ESTO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
        :root {
            --mist-gray-light: #f8fafc;
            --mist-gray: #e2e8f0;
            --mist-gray-dark: #cbd5e1;
            --midnight-blue: #0f172a;
            --midnight-blue-light: #1e293b;
            --midnight-blue-hover: #334155;
            --text-muted: #64748b;
            --error-color: #ef4444;
            --success-color: #10b981;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body { background-color: var(--mist-gray-light); color: var(--midnight-blue); min-height: 100vh; display: flex; overflow-x: hidden; }
        .split-layout { display: flex; width: 100%; min-height: 100vh; }
        .hero-panel { flex: 1; display: none; background-color: var(--mist-gray); position: relative; overflow: hidden; }
        @media (min-width: 900px) { .hero-panel { display: block; } }
        .hero-image { width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; animation: slowZoom 20s ease-out infinite alternate; }
        .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(15,23,42,0.2), rgba(226,232,240,0.4)); z-index: 1; }
        .hero-content { position: absolute; bottom: 0; left: 0; width: 100%; padding: 4rem; color: var(--midnight-blue); z-index: 2; background: linear-gradient(to top, rgba(226,232,240,0.95) 0%, rgba(226,232,240,0) 100%); animation: slideUpFade 1s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.5s; opacity: 0; }
        .hero-content h2 { font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem; letter-spacing: -0.5px; }
        .hero-content p { font-size: 1.15rem; max-width: 80%; }
        .form-panel { flex: 1; max-width: 600px; background: #ffffff; padding: 3rem 4rem; display: flex; flex-direction: column; justify-content: center; position: relative; z-index: 10; box-shadow: -10px 0 30px rgba(15,23,42,0.05); }
        @media (min-width: 900px) { .form-panel { flex: 0 0 580px; } }
        h1 { font-size: 2.25rem; font-weight: 800; margin-bottom: 0.5rem; color: var(--midnight-blue); letter-spacing: -0.5px; animation: slideDownFade 0.6s ease forwards; opacity: 0; }
        .subtitle { color: var(--text-muted); margin-bottom: 2.5rem; font-size: 1.1rem; animation: slideDownFade 0.6s ease forwards; animation-delay: 0.1s; opacity: 0; }
        .btn { display: inline-flex; align-items: center; justify-content: center; width: 100%; padding: 1.1rem 1.5rem; font-size: 1.1rem; font-weight: 600; color: white; background: var(--midnight-blue); border: none; border-radius: 12px; cursor: pointer; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); text-decoration: none; box-shadow: 0 8px 15px rgba(15,23,42,0.15); position: relative; overflow: hidden; }
        .btn::after { content: ''; position: absolute; top: 50%; left: 50%; width: 0; height: 0; background: rgba(255,255,255,0.15); border-radius: 50%; transform: translate(-50%, -50%); transition: width 0.6s ease, height 0.6s ease; }
        .btn:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 12px 25px rgba(15,23,42,0.25); background: var(--midnight-blue-hover); }
        .btn:hover::after { width: 400px; height: 400px; }
        .btn:active { transform: translateY(1px); }
        .btn-outline { background: transparent; border: 2px solid var(--midnight-blue); color: var(--midnight-blue); box-shadow: none; }
        .btn-outline:hover { background: rgba(15,23,42,0.05); color: var(--midnight-blue); box-shadow: none; }
        .form-group { margin-bottom: 1.5rem; position: relative; animation: slideUpFade 0.6s cubic-bezier(0.2,0.8,0.2,1) forwards; opacity: 0; }
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.95rem; color: var(--midnight-blue); font-weight: 600; }
        .input-wrapper { position: relative; transition: transform 0.3s ease; }
        .input-wrapper:focus-within { transform: scale(1.01); }
        .input-icon { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--text-muted); transition: color 0.3s ease; z-index: 2; font-size: 1.1rem; }
        .input-wrapper:focus-within .input-icon { color: var(--midnight-blue); }
        .form-control { width: 100%; padding: 1.1rem 1rem 1.1rem 50px; background: rgba(248,250,252,0.8); border: 2px solid var(--mist-gray-dark); border-radius: 12px; color: var(--midnight-blue); font-size: 1.05rem; transition: all 0.3s ease; }
        .form-control:focus { outline: none; border-color: var(--midnight-blue); background: white; box-shadow: 0 0 0 4px rgba(15,23,42,0.1); }
        .form-control::placeholder { color: #94a3b8; font-weight: 300; }
        .toggle-password { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); color: var(--text-muted); cursor: pointer; z-index: 10; padding: 5px; font-size: 1.1rem; transition: color 0.3s ease, transform 0.2s ease; }
        .toggle-password:hover { color: var(--midnight-blue); transform: translateY(-50%) scale(1.1); }
        .role-cards { display: flex; gap: 1.2rem; margin-bottom: 2.5rem; }
        .role-card { flex: 1; background: #ffffff; border: 2px solid var(--mist-gray-dark); border-radius: 16px; padding: 2.5rem 1rem; text-align: center; cursor: pointer; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); animation: slideUpFade 0.6s ease forwards; opacity: 0; text-decoration: none; color: var(--midnight-blue); display: block; }
        .role-card:nth-child(1) { animation-delay: 0.1s; }
        .role-card:nth-child(2) { animation-delay: 0.3s; }
        .role-card:hover { transform: translateY(-8px); border-color: var(--midnight-blue-light); box-shadow: 0 15px 30px rgba(15,23,42,0.08); }
        .role-card i { font-size: 3rem; color: var(--midnight-blue-light); margin-bottom: 1.2rem; transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); display: block; }
        .role-card:hover i { color: var(--midnight-blue); transform: scale(1.15) rotate(-5deg); }
        .role-card h3 { font-size: 1.25rem; font-weight: 700; }
        .action-links { display: flex; flex-direction: column; gap: 1.2rem; margin-top: 2rem; animation: slideUpFade 0.6s ease forwards; animation-delay: 0.3s; opacity: 0; }
        .link { color: var(--midnight-blue); text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: inline-block; }
        .link:hover { color: var(--midnight-blue-hover); transform: translateY(-1px); text-decoration: underline; }
        .text-center { text-align: center; }
        .mt-4 { margin-top: 1.5rem; }
        .error-msg { color: var(--error-color); font-size: 0.85rem; margin-top: 0.4rem; }
        .input-row { display: flex; gap: 1.5rem; }
        .input-row .form-group { flex: 1; }
        .success-icon { width: 90px; height: 90px; background: rgba(16,185,129,0.1); color: var(--success-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin: 0 auto 1.5rem; animation: successPop 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        @keyframes successPop { 0% { transform: scale(0) rotate(-45deg); opacity: 0; } 60% { transform: scale(1.2) rotate(10deg); opacity: 1; } 100% { transform: scale(1) rotate(0); opacity: 1; } }
        .download-btn { background: linear-gradient(135deg, var(--success-color), #059669); box-shadow: 0 8px 20px rgba(16,185,129,0.3); animation: pulse-success 2.5s infinite; color: white; }
        .download-btn:hover { background: #059669; color: white; }
        @keyframes pulse-success { 0% { box-shadow: 0 0 0 0 rgba(16,185,129,0.4); } 70% { box-shadow: 0 0 0 20px rgba(16,185,129,0); } 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); } }
        @keyframes slowZoom { 0% { transform: scale(1); } 100% { transform: scale(1.08); } }
        @keyframes slideUpFade { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        @keyframes slideDownFade { 0% { opacity: 0; transform: translateY(-20px); } 100% { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <div class="split-layout">
        <div class="hero-panel">
            <div class="hero-overlay"></div>
            <img src="{{ asset('student-hero.png') }}" alt="Campus Universitaire" class="hero-image">
            <div class="hero-content" style="background: linear-gradient(to top, rgba(226,232,240,0.95) 0%, rgba(226,232,240,0.4) 100%);">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <img src="{{ asset('logo_cursus_up.png') }}" alt="Cursus-up Logo" style="height: 75px; width: 75px; object-fit: cover; mix-blend-mode: multiply; filter: contrast(1.1) brightness(1.05);">
                    <h2 style="margin: 0;">Cursus-up</h2>
                </div>
                <p>Étape obligatoire pour finaliser votre dossier académique et accéder aux services de l'ÉCOLE SUPÉRIEURE DE TECHNOLOGIE OUJDA.</p>
            </div>
        </div>
        <div class="form-panel">
            @yield('content')
        </div>
    </div>
    <script>
        document.querySelectorAll('.toggle-password').forEach(icon => {
            icon.addEventListener('click', function () {
                const input = this.closest('.input-wrapper').querySelector('input[type="password"], input[type="text"]');
                if (input) {
                    if (input.type === 'password') {
                        input.type = 'text';
                        this.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                        input.type = 'password';
                        this.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
