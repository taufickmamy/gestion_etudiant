<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gestion des Étudiants</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="home-page">
    <div class="home-bg" aria-hidden="true">
        <div class="home-blob home-blob-1"></div>
        <div class="home-blob home-blob-2"></div>
        <div class="home-grid"></div>
    </div>

    <header class="home-nav">
        <div class="home-nav-inner">
            <a href="{{ route('home') }}" class="home-brand">
                <span class="home-brand-logo">GE</span>
                Gestion des Étudiants
            </a>
            <nav class="home-nav-links">
                <a href="{{ route('home') }}">Accueil</a>
                @auth
                    <a href="{{ route('dashboard') }}">Tableau de bord</a>
                    <a href="{{ route('students.index') }}">Étudiants</a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Déconnexion</a>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
                @else
                    <a href="{{ route('login') }}">Connexion</a>
                    <a href="{{ route('register') }}" class="home-cta-link">S'inscrire</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <section class="home-hero">
            <div class="home-hero-content">
                <span class="home-badge">Plateforme de suivi académique</span>
                <h1>Gérez vos étudiants en toute simplicité</h1>
                <p class="home-subtitle">
                    Une plateforme moderne pour enregistrer, suivre et exporter les dossiers
                    de vos étudiants : statuts, filières, statistiques en temps réel et export CSV.
                </p>
                <div class="home-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Accéder au tableau de bord</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Se connecter</a>
                        <a href="{{ route('register') }}" class="btn btn-ghost btn-lg">Créer un compte</a>
                    @endauth
                </div>
            </div>
        </section>

        <section class="home-features">
            <div class="home-feature-card">
                <div class="home-feature-icon">📋</div>
                <h3>Gestion complète</h3>
                <p>Ajoutez, modifiez et supprimez les fiches étudiants avec recherche et filtres avancés.</p>
            </div>
            <div class="home-feature-card">
                <div class="home-feature-icon">📊</div>
                <h3>Statistiques en direct</h3>
                <p>Un tableau de bord clair : total, étudiants actifs, diplômés et derniers inscrits.</p>
            </div>
            <div class="home-feature-card">
                <div class="home-feature-icon">📤</div>
                <h3>Export CSV</h3>
                <p>Exportez vos données en CSV avec encodage UTF-8, prêt pour Excel ou vos outils.</p>
            </div>
        </section>
    </main>

    <footer class="home-footer">
        <p>© {{ date('Y') }} Gestion des Étudiants — Application de démonstration Laravel</p>
    </footer>
</body>
</html>
