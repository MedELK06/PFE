<!DOCTYPE html>
<html>
<head>
    <title>Récupération de mot de passe</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;">
        <h2 style="color: #1e3a8a;">Bonjour,</h2>
        <p>Vous avez demandé la réinitialisation de votre mot de passe pour Cursus-up universitaire.</p>
        <p>Voici votre nouveau mot de passe temporaire :</p>
        <div style="background: #f3f4f6; padding: 15px; border-radius: 5px; font-size: 1.2rem; font-weight: bold; text-align: center; margin: 20px 0;">
            {{ $newPassword }}
        </div>
        <p>Nous vous recommandons de le changer dès votre première connexion.</p>
        <p>Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet email.</p>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 0.8rem; color: #777;">Ceci est un message automatique, merci de ne pas y répondre.</p>
    </div>
</body>
</html>
