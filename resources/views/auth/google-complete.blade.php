@extends('layouts.app')

@section('content')
<div class="box" style="max-width: 640px; margin: 0 auto;">
    <h1 class="form-title">Completer le profil</h1>
    <p class="form-sub">Nous avons recupere ton compte Google. Merci d'ajouter les informations manquantes.</p>

    @if ($errors->any())
        <div class="flash" style="background:#fef2f2;color:#991b1b;border-color:#fecaca;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="svc-card box" style="margin-bottom: 14px;">
        <p><strong>Nom:</strong> {{ $googleSignup['name'] ?: ($googleSignup['first_name'].' '.$googleSignup['last_name']) }}</p>
        <p style="margin: 0;"><strong>Email:</strong> {{ $googleSignup['email'] }}</p>
    </div>

    <form method="POST" action="{{ route('google.complete.submit') }}">
        @csrf
        <div class="row2">
            <div class="field">
                <label for="phone">Numero de telephone</label>
                <input id="phone" name="phone" required value="{{ old('phone') }}" placeholder="Ex: +33 6 12 34 56 78">
            </div>
            <div class="field">
                <label for="birth_date">Date de naissance</label>
                <input type="date" id="birth_date" name="birth_date" required value="{{ old('birth_date') }}">
            </div>
        </div>

        <button type="submit" class="btn-primary">Finaliser mon inscription</button>
    </form>
</div>
@endsection
