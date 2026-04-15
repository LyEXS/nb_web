<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'NB Web') }} — From Homes to Horizons</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Instrument+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="mesh">
        <div class="blob b1"></div>
        <div class="blob b2"></div>
        <div class="blob b3"></div>
    </div>

    <nav>
        <a href="{{ route('landing') }}" class="logo">
            <div class="lm">
                <img class="icon" src="{{ asset('favicon.ico') }}" alt="">
            </div>
            <div>
                <div class="ln">NB WEB</div>
                <div class="lt">From Homes to Horizons</div>
            </div>
        </a>

        <div class="nav-r">
            @auth
                <div class="nav-crumb" style="margin-right: 10px;">{{ auth()->user()->name }}</div>
                <a href="{{ route('client.demandes') }}" class="btn-adm" style="margin-right: 4px;">🗂️ Mes Demandes</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn-adm"
                        style="background: var(--gp); color: var(--gd); border-color: var(--gd);">⬡ Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-adm">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-adm">Connexion</a>
                <a href="{{ route('register') }}" class="btn-adm"
                    style="background:var(--n); color:#fff; border-color:var(--n);">S'inscrire</a>
            @endauth
        </div>
    </nav>

    <div class="prog">
        <div class="pf" style="width: 100%;"></div>
    </div>

    <main class="page-wrap">
        @include('partials.feedback')
        @yield('content')
    </main>

    <footer
        style="margin-top: 120px; padding: 60px 0; text-align: center; position: relative; z-index: 1; border-top: 1px solid var(--bd);">
        <div class="ln" style="margin-bottom: 12px; font-size: 20px;">NB WEB</div>
        <p style="color: var(--sl); font-size: 14px; letter-spacing: 0.5px;">&copy; {{ date('Y') }} NB Web
            Services. Excellence & Accompagnement.</p>
        <div style="margin-top: 20px; display: flex; justify-content: center; gap: 24px;">
            <a href="#" class="lk"
                style="margin: 0; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Mentions Légales</a>
            <a href="#" class="lk"
                style="margin: 0; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Confidentialité</a>
        </div>
    </footer>
</body>

</html>
