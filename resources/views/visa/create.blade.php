@extends('layouts.app')

@section('content')
    <div class="fw">
        <a href="{{ route('landing') }}" class="back au">← Retour</a>
        <div class="fpt au d1">Demande Visa & Voyage</div>


        <div class="box au d3">
            <form method="POST" action="{{ route('visas.store') }}">
                @csrf

                <div class="ssl">Détails du voyage</div>

                <div class="r2">
                    <div class="f">
                        <label>Type de visa</label>
                        <select name="visa_type" required>
                            <option value="">Sélectionner</option>
                            @foreach (['Visa étude', 'Visa professionnelle', 'Visa long séjour', 'Visa transit', 'Visa tourisme'] as $type)
                                <option value="{{ $type }}" @selected(old('visa_type') === $type)>{{ $type }}
                                </option>
                            @endforeach
                        </select>
                        <div class="fu"></div>
                    </div>
                    <div class="f">
                        <label>Pays de destination</label>
                        <input type="text" name="dest_country" list="country-list" required
                            value="{{ old('dest_country') }}" placeholder="Ex: France, Canada...">
                        <datalist id="country-list">
                            @include('partials.country-options')
                        </datalist>
                        <div class="fu"></div>
                    </div>
                </div>

                <div class="r2">
                    <div class="f">
                        <label>Date de départ prévue</label>
                        <input type="date" name="boarding_date" required value="{{ old('boarding_date') }}">
                        <div class="fu"></div>
                    </div>
                    <div class="f">
                        <label>Durée du séjour</label>
                        <input type="text" name="duration" required value="{{ old('duration') }}"
                            placeholder="Ex: 15 jours, 3 mois...">
                        <div class="fu"></div>
                    </div>
                </div>

                <div class="ssl">Documents & Informations</div>

                <div class="f">
                    <label>Documents en votre possession</label>
                    <div class="chks">
                        @php($selectedDocs = old('current_docs', []))
                        @foreach (['Passeport valide (+6 mois)', 'Justificatif de revenus', 'Réservation hôtelière', 'Assurance voyage', 'Lettre d\'invitation'] as $doc)
                            <label class="cl">
                                <input type="checkbox" name="current_docs[]" value="{{ $doc }}"
                                    @checked(in_array($doc, $selectedDocs))>
                                <div class="c-box"></div>
                                <span>{{ $doc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="f" style="margin-top: 24px;">
                    <label>Notes complémentaires</label>
                    <textarea name="desc" placeholder="Précisez votre situation professionnelle, voyages antérieurs...">{{ old('desc') }}</textarea>
                </div>

                <div class="sr">
                    <button type="submit" class="btn btn-submit" style="width: auto; padding: 16px 48px;">Envoyer la
                        demande →</button>
                </div>
            </form>
        </div>
    </div>
@endsection
