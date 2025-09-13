<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil Médecin</title>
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
        ul { list-style: none; padding: 0; margin-top: 20px; }
        li { font-size: 16px; margin-bottom: 8px; }
    </style>
</head>
<body>
<div class="overlay">
    <div class="welcome-box">
        <div style="font-size: 80px; margin-bottom: 20px;">🩺</div>
        <h1>Bienvenue Dr. {{ $utilisateur->name }} 👋</h1>
        <p>Rôle : Médecin</p>
        <a href="{{ route('rendezvous.index') }}" class="btn">Gérer mes patients</a>

        <h2 style="margin-top: 40px;">Statistiques des rendez-vous :</h2>
        <ul>
            <li>Confirmés : {{ $stats['confirmés'] }}</li>
            <li>En attente : {{ $stats['en_attente'] }}</li>
            <li>Refusés : {{ $stats['refusés'] }}</li>
        </ul>
    </div>
</div>
</body>
</html>
