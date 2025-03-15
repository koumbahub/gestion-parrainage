<!DOCTYPE html>
<html>
<head>
    <title>Nouveau code d'authentification</title>
</head>
<body>
    <h1>Bonjour {{ $candidat->name }},</h1>
    <p>Nous vous informons que votre code d'authentification a été généré avec succès.</p>
    <p>Voici vos nouvelles informations d'authentification :</p>
    <p><strong>Nouveau code :</strong> {{ $newCode }}</p>
    <p>Veuillez garder ce code en sécurité et ne le partager avec personne.</p>
    <p>Cordialement,<br>L'équipe de gestion des candidats</p>
</body>
</html>
