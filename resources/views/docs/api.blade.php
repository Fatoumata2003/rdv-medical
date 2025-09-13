<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Documentation API</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 40px;
            text-align: left;
        }
        .doc-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: auto;
        }
        h1, h2 {
            color: #2c3e50;
        }
        p, code {
            font-size: 16px;
            color: #34495e;
        }
        code {
            background-color: #ecf0f1;
            padding: 2px 6px;
            border-radius: 4px;
        }
        .route {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="doc-box">
    <h1>📘 Documentation de l'API</h1>
    <p>Voici les principales routes disponibles dans l’API de la plateforme de rendez-vous médical.</p>

    <div class="route">
        <h2>🔐 Authentification</h2>
        <p><strong>POST</strong> <code>/api/login</code> — Connexion du patient</p>
        <p><strong>POST</strong> <code>/api/register</code> — Inscription du patient</p>
    </div>

    <div class="route">
        <h2>📅 Rendez-vous</h2>
        <p><strong>GET</strong> <code>/api/rendezvous</code> — Liste des rendez-vous du patient (token requis)</p>
        <p><strong>POST</strong> <code>/api/rendezvous</code> — Prendre un rendez-vous (token requis)</p>
    </div>

    <div class="route">
        <h2>🔔 Notifications</h2>
        <p><strong>GET</strong> <code>/api/notifications</code> — Voir les notifications du patient</p>
    </div>

    <div class="route">
        <h2>🤖 Assistant IA</h2>
        <p><strong>POST</strong> <code>/api/messages</code> — Envoyer un message à l’assistant IA</p>
        <p><strong>GET</strong> <code>/api/messages</code> — Historique des échanges</p>
    </div>

    <div class="route">
        <h2>🔐 Sécurité</h2>
        <p>Toutes les routes protégées nécessitent un <strong>Bearer Token</strong> dans l’en-tête <code>Authorization</code>.</p>
    </div>
</div>
</body>
</html>
