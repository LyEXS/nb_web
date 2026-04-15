@extends('layouts.app')

@section('content')
    <div class="fw">
        <a href="{{ route('landing') }}" class="back au">← Retour</a>
        <div class="fpt au d1">Autre Demande</div>

        <div class="box au d3">
            <form method="POST" action="{{ route('others.store') }}">
                @csrf

                <div class="ssl">Détails de la demande</div>

                <div class="r2">
                    <div class="f">
                        <label>Catégorie</label>
                        <select name="category" required>
                            <option value="">Sélectionner</option>
                            <option value="Conseil et orientation" @selected(old('category') === 'Conseil et orientation')>Conseil et orientation
                            </option>
                            <option value="Légalisation" @selected(old('category') === 'Légalisation')>Légalisation</option>
                        </select>
                        <div class="fu"></div>
                    </div>
                    <div class="f">
                        <label>Urgence</label>
                        <select name="urgency">
                            <option value="">Sélectionner</option>
                            <option value="Pas urgent" @selected(old('urgency') === 'Pas urgent')>Pas urgent</option>
                            <option value="Cette semaine" @selected(old('urgency') === 'Cette semaine')>Cette semaine</option>
                            <option value="Sous 48 h" @selected(old('urgency') === 'Sous 48 h')>Sous 48 h</option>
                            <option value="Immédiatement" @selected(old('urgency') === 'Immédiatement')>Immédiatement</option>
                        </select>
                        <div class="fu"></div>
                    </div>
                </div>

                <div class="f">
                    <label>Objet de la demande</label>
                    <input name="object" required value="{{ old('object') }}"
                        placeholder="Ex: Recherche de stage, Traduction de documents...">
                    <div class="fu"></div>
                </div>

                <div class="f" style="margin-top: 24px;">
                    <label>Description complète</label>
                    <textarea name="desc" placeholder="Expliquez-nous votre besoin en détail..." style="min-height: 150px;">{{ old('desc') }}</textarea>
                </div>

                <div class="sr">
                    <button type="submit" class="btn btn-submit" style="width: auto; padding: 16px 48px;">Envoyer ma
                        demande →</button>
                </div>
            </form>
        </div>
    </div>
@endsection
