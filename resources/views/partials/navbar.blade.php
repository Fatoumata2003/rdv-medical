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
