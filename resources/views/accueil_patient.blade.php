<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil Patient</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-image: url('/images/background.jpg');
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
            color: #fff;
        }
        .overlay {
            background-color: rgba(0, 0, 0, 0.6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .welcome-box {
            text-align: center;
            padding: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
        }
        h1 { font-size: 36px; margin-bottom: 20px; }
        p { font-size: 18px; }
        .btn {
            margin-top: 30px;
            padding: 12px 25px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="overlay">
    <div class="welcome-box">
        <div style="font-size: 80px; margin-bottom: 20px;">🙋‍♀️</div>
        <h1>Bienvenue {{ $utilisateur->name }} 👋</h1>
        <p>Rôle : Patient</p>
        <a href="{{ route('rendezvous.index') }}" class="btn">Voir mes rendez-vous</a>
    </div>
</div>
</body>
</html>
