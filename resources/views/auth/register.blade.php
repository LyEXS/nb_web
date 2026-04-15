@extends('layouts.app')

@section('content')
<div class="two-col">
    <div class="hero">
        <div class="eyb au d1"><div class="eyb-l"></div>Bienvenue sur NB WEB</div>
        <h1 class="ht au d2">Votre avenir,<br><em>notre passion.</em></h1>
        <p class="hp au d3">Visa, immobilier, digital — NB WEB vous accompagne à chaque étape, de chez vous jusqu'aux horizons les plus ambitieux.</p>
        <div class="pills au d4">
            <div class="pill"><div class="pd" style="background:var(--gd)"></div>Traitement rapide</div>
            <div class="pill"><div class="pd" style="background:var(--gr)"></div>Suivi personnalisé</div>
            <div class="pill"><div class="pd" style="background:var(--n)"></div>100% sécurisé</div>
        </div>
    </div>

    <div class="box au d1" style="padding: 44px;">
        <div class="fh">Créer votre compte</div>
        <div class="fsb">Quelques informations pour commencer</div>
        
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="r2">
                <div class="f">
                    <label>Prénom</label>
                    <input name="first_name" placeholder="Votre prénom" required value="{{ old('first_name') }}">
                    <div class="fu"></div>
                </div>
                <div class="f">
                    <label>Nom</label>
                    <input name="last_name" placeholder="Votre nom" required value="{{ old('last_name') }}">
                    <div class="fu"></div>
                </div>
            </div>
            
            <div class="f">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="vous@email.com" required value="{{ old('email') }}">
                <div class="fu"></div>
            </div>
            
            <div class="r2">
                <div class="f">
                    <label>Téléphone</label>
                    <input name="phone" placeholder="+213 ..." value="{{ old('phone') }}">
                    <div class="fu"></div>
                </div>
                <div class="f">
                    <label>Date de naissance</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}">
                    <div class="fu"></div>
                </div>
            </div>
            
            <div class="r2">
                <div class="f">
                    <label>Mot de passe</label>
                    <input type="password" name="password" placeholder="Min. 8 caractères" required>
                    <div class="fu"></div>
                </div>
                <div class="f">
                    <label>Confirmation</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" required>
                    <div class="fu"></div>
                </div>
            </div>

            <button type="submit" class="btn btn-n" style="margin-top: 12px;">Créer mon compte →</button>
            
            <div style="text-align: center; margin-top: 18px;">
                <a href="{{ route('login') }}" class="lk">J'ai déjà un compte — Se connecter</a>
            </div>
        </form>

        <div class="divider">Ou s'inscrire avec</div>
        
        <a href="{{ route('google.redirect') }}" class="btn btn-adm" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            Google
        </a>
    </div>
</div>
@endsection
