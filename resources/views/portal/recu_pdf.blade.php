<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cursus-up - Reçu de Pré-inscription - {{ $etudiant->cne }}</title>
    <style>
        body { font-family: 'Outfit', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1e293b; line-height: 1.5; padding: 30px; background: #fff; }
        .receipt-container { max-width: 750px; margin: 0 auto; border: 1px solid #e2e8f0; padding: 40px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-radius: 12px; position: relative; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 25px; margin-bottom: 35px; }
        .logo-section { display: flex; align-items: center; gap: 15px; }
        .logo-section img { height: 65px; }
        .logo-section h1 { margin: 0; font-size: 28px; color: #0f172a; font-weight: 800; letter-spacing: -0.5px; }
        
        .receipt-info { text-align: right; font-size: 14px; color: #64748b; }
        .receipt-title { text-align: center; margin-bottom: 45px; }
        .receipt-title h2 { margin: 0; font-size: 24px; color: #0f172a; border-bottom: 2px solid #3b82f6; display: inline-block; padding-bottom: 5px; }
        .receipt-number { display: block; margin-top: 10px; font-weight: 600; color: #3b82f6; font-size: 13px; }

        .content { display: flex; gap: 50px; align-items: flex-start; }
        .student-photo { width: 140px; height: 170px; border-radius: 8px; border: 2px solid #f1f5f9; overflow: hidden; background: #f8fafc; flex-shrink: 0; }
        .student-photo img { width: 100%; height: 100%; object-fit: cover; }
        
        .student-details { flex-grow: 1; }
        .detail-row { display: flex; margin-bottom: 15px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; }
        .detail-label { width: 150px; font-weight: 700; color: #64748b; font-size: 14px; text-transform: uppercase; }
        .detail-value { font-weight: 600; color: #0f172a; font-size: 16px; }

        .footer { margin-top: 60px; border-top: 2px solid #f1f5f9; padding-top: 30px; display: flex; justify-content: space-between; align-items: center; }
        .legal-notice { font-size: 11px; color: #94a3b8; max-width: 400px; }
        .stamp-area { text-align: center; border: 2px dashed #cbd5e1; padding: 20px; border-radius: 12px; min-width: 200px; height: 100px; display: flex; align-items: center; justify-content: center; color: #cbd5e1; font-weight: 700; font-size: 12px; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .receipt-container { border: none; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 30px;">
        <button onclick="window.print()" style="padding: 12px 25px; background: #0f172a; color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 700; font-family: 'Outfit'; box-shadow: 0 4px 12px rgba(15,23,42,0.2);">
            Imprimer mon Reçu Officiel
        </button>
    </div>

    <div class="receipt-container">
        <div class="header">
            <div class="logo-section">
                <img src="{{ asset('logo_cursus_up.png') }}" alt="Cursus-up Logo" style="height: 65px; width: 65px; object-fit: cover; mix-blend-mode: multiply;">
                <h1>Cursus-up</h1>
            </div>
            <div class="receipt-info">
                <p><strong>École Supérieure de Technologie Oujda</strong></p>
                <p>Année Universitaire: 2025/2026</p>
                <p>Date: {{ date('d/m/Y') }}</p>
            </div>
        </div>

        <div class="receipt-title">
            <h2>Reçu de Pré-inscription</h2>
            <span class="receipt-number">ID Transaction: {{ strtoupper(substr(md5($etudiant->cne . time()), 0, 10)) }}</span>
        </div>

        <div class="content">
            <div class="student-photo">
                @if($etudiant->photo_personnelle)
                    <img src="{{ asset($etudiant->photo_personnelle) }}" alt="Photo Étudiant">
                @else
                    <div style="height: 100%; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #cbd5e1; text-align: center; padding: 10px;">PHOTO<br>OFFICIELLE</div>
                @endif
            </div>

            <div class="student-details">
                <div class="detail-row">
                    <span class="detail-label">Nom</span>
                    <span class="detail-value">{{ strtoupper($etudiant->utilisateur->nom_util) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Prénom</span>
                    <span class="detail-value">{{ ucfirst($etudiant->utilisateur->prenom_util) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">CNE</span>
                    <span class="detail-value">{{ $etudiant->cne }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">CIN</span>
                    <span class="detail-value">{{ $etudiant->cin }}</span>
                </div>
                <div class="detail-row" style="border-bottom: none;">
                    <span class="detail-label">Filière</span>
                    <span class="detail-value" style="color: #3b82f6;">{{ $etudiant->filiere->nom ?? 'Non spécifiée' }}</span>
                </div>
            </div>
        </div>

        <div class="footer">
            <div class="legal-notice">
                Ce document est généré par la plateforme Cursus-up. 
                Il confirme la réception de votre dossier de pré-inscription numérique à l'EST Oujda.
            </div>
            <div class="stamp-area">
                CACHET DE L'ÉTABLISSEMENT
            </div>
        </div>
    </div>
</body>
</html>
