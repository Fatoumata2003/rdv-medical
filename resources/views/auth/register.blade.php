<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .register-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: -5px;
            margin-bottom: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="register-box">
    <h2>Créer un compte</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="error">
            <ul style="padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ✅ On utilise maintenant la route register.attempt --}}
    <form method="POST" action="{{ route('register.attempt') }}">
        @csrf
        <input type="text" name="name" placeholder="Nom complet" value="{{ old('name') }}" required>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required>

        <select name="role" required>
            <option value="">-- Choisissez votre rôle --</option>
            <option value="patient" {{ old('role') === 'patient' ? 'selected' : '' }}>Patient</option>
            <option value="medecin" {{ old('role') === 'medecin' ? 'selected' : '' }}>Médecin</option>
        </select>

        <button type="submit">S’inscrire</button>
    </form>

    <p style="margin-top: 20px;">
        Déjà inscrit ?
        <a href="{{ route('login') }}">Connectez-vous ici</a>
    </p>
</div>
</body>
</html>
