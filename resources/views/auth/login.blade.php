@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 60vh;">
    <div class="box au" style="max-width: 400px; width: 100%; padding: 44px 40px;">
        <div style="text-align: center; margin-bottom: 32px;">
            <div class="lm" style="width: 44px; height: 44px; border-radius: 11px; margin: 0 auto;">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M10 2L17.5 15.5H2.5L10 2Z" fill="#C9A84C"/>
                    <circle cx="5.5" cy="15.5" r="2.5" fill="rgba(255,255,255,.22)"/>
                </svg>
            </div>
            <div class="fh" style="margin-top: 14px;">Bon retour !</div>
            <div class="fsb" style="margin-bottom: 0;">Connectez-vous à votre compte</div>
        </div>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="f">
                <label>Adresse e-mail</label>
                <input type="email" name="email" placeholder="vous@email.com" required value="{{ old('email') }}">
                <div class="fu"></div>
            </div>
            <div class="f">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
                <div class="fu"></div>
            </div>
            
            <button type="submit" class="btn btn-n">Se connecter →</button>
            
            <div style="text-align: center; margin-top: 18px;">
                <a href="{{ route('register') }}" class="lk">← Créer un compte</a>
            </div>
        </form>

        <div class="divider">Ou continuer avec</div>
        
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
