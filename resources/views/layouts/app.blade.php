<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Plateforme Médicale')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 40px;
            text-align: center;
        }

        h1, h2 {
            color: #2c3e50;
        }

        p {
            color: #34495e;
            font-size: 18px;
        }

        .box, .form-box, .table-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: inline-block;
            margin-top: 30px;
            max-width: 800px;
        }

        input, select {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(8px);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .site-name {
            font-size: 20px;
            font-weight: bold;
            color: #1a1a1a;
            background-color: white;
            padding: 6px 12px;
            border-radius: 8px;
            border: 2px solid #3498db;
        }

        .navbar-links {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .navbar-links a {
            color: #1a1a1a;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .navbar-links a:hover {
            color: #3498db;
            text-decoration: underline;
        }

        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-button {
            background-color: #3498db;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .user-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 40px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            min-width: 160px;
            z-index: 1000;
        }

        .user-dropdown a {
            display: block;
            padding: 10px 15px;
            color: #1a1a1a;
            text-decoration: none;
            font-weight: normal;
        }

        .user-dropdown a:hover {
            background-color: #f0f0f0;
        }

        .user-menu:hover .user-dropdown {
            display: block;
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                align-items: center;
            }

            .navbar-links {
                justify-content: center;
            }

            .user-menu {
                margin-top: 10px;
            }
        }

        footer {
            margin-top: 40px;
            color: #7f8c8d;
            font-size: 14px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="site-name">Plateforme Médicale</div>

    <div class="navbar-links">
        <a href="{{ route('home') }}">🏠 Accueil</a>
        <a href="{{ route('rendezvous.index') }}">📅 Rendez-vous</a>
        <a href="{{ route('notifications.index') }}">🔔 Notifications</a>
        <a href="{{ route('messages-ia.index') }}">🤖 Messages IA</a>

        @auth
            @if(Auth::user()->role === 'medecin')
                <a href="{{ route('rendezvous.statistiques') }}">📊 Statistiques</a>
            @endif
        @endauth
    </div>

    @auth
        <div class="user-menu">
            <button class="user-button">{{ Auth::user()->name }}</button>
            <div class="user-dropdown">
                <a href="#">👤 Profil</a>
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Déconnexion</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    @endauth
</nav>

<div class="container">
    @yield('content')
</div>

@include('partials.footer')
</body>
</html>
