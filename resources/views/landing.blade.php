@extends('layouts.app')

@section('content')
<div class="hero au">
    <div class="eyb"><div class="eyb-l"></div>Excellence & Accompagnement</div>
    <h1 class="ht">Votre avenir,<br><em>notre passion.</em></h1>
    <p class="hp">NB WEB vous accompagne à chaque étape de vos projets avec une expertise dédiée en visa, immobilier et solutions digitales.</p>
</div>

<div class="services-section">
    <div class="divider au d1">Choisissez votre service</div>
    
    <div class="cg">
        <a href="{{ auth()->check() ? route('visas.create') : route('login') }}" class="card au d2">
            <div class="cn">Visa & Voyage</div>
            <div class="cd">Solutions de mobilité internationale : visas Schengen, études, travail et tourisme. Dossier géré de A à Z.</div>
            <div class="ca">→</div>
        </a>

        <a href="{{ auth()->check() ? route('immobiliers.create') : route('login') }}" class="card au d3">
            <div class="cn">Immobilier</div>
            <div class="cd">Recherche personnalisée, gestion locative et investissements immobiliers stratégiques dans les meilleures régions.</div>
            <div class="ca">→</div>
        </a>

        <a href="{{ auth()->check() ? route('informatiques.create') : route('login') }}" class="card au d4">
            <div class="cn">Informatique</div>
            <div class="cd">Conception de plateformes digitales, applications sur-mesure et transformation numérique pour vos projets.</div>
            <div class="ca">→</div>
        </a>

        <a href="{{ auth()->check() ? route('others.create') : route('login') }}" class="card au d5">
            <div class="cn">Autres Services</div>
            <div class="cd">Conseil juridique, orientations administratives et services sur-mesure selon vos besoins spécifiques.</div>
            <div class="ca">→</div>
        </a>
    </div>
</div>

@guest
    <div class="box au" style="margin-top: 100px; text-align: center; max-width: 800px; margin-left: auto; margin-right: auto;">
        <div class="fh">Commencer l'expérience NB WEB</div>
        <div class="fsb" style="max-width: 500px; margin-left: auto; margin-right: auto;">Rejoignez notre plateforme pour soumettre vos dossiers et bénéficier d'un accompagnement d'exception.</div>
        <div style="display: flex; gap: 16px; justify-content: center; align-items: center;">
            <a href="{{ route('register') }}" class="btn-n" style="width: auto; padding: 16px 44px; text-decoration: none; border-radius: 100px; display: inline-flex;">Créer un compte</a>
            <span style="color: var(--sl); font-weight: 600; font-size: 13px;">OU</span>
            <a href="{{ route('login') }}" class="lk" style="margin: 0; font-weight: 700;">Se connecter</a>
        </div>
    </div>
@endguest
@endsection
