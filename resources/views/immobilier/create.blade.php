@extends('layouts.app')

@section('content')
    <div class="fw">
        <a href="{{ route('landing') }}" class="back au">← Retour</a>
        <div class="fpt au d1">Demande Immobilier</div>


        <div class="box au d3">
            <form method="POST" action="{{ route('immobiliers.store') }}">
                @csrf

                <div class="ssl">Type de recherche</div>

                <div class="r2">
                    <div class="f">
                        <label>Type de bien</label>
                        <select name="asset_type" required>
                            <option value="">Sélectionner</option>
                            @foreach (['Maison / Villa', 'Appartement', 'Local commercial', 'Terrain'] as $type)
                                <option value="{{ $type }}" @selected(old('asset_type') === $type)>{{ $type }}
                                </option>
                            @endforeach
                        </select>
                        <div class="fu"></div>
                    </div>
                    <div class="f">
                        <label>Type de transaction</label>
                        <select name="transaction_type" required>
                            <option value="">Sélectionner</option>
                            @foreach (['Achat', 'Location', 'Investissement locatif', 'Nuitée'] as $type)
                                <option value="{{ $type }}" @selected(old('transaction_type') === $type)>{{ $type }}
                                </option>
                            @endforeach
                        </select>
                        <div class="fu"></div>
                    </div>
                </div>

                <div class="ssl">Localisation & Budget</div>

                <div class="r2">
                    <div class="f">
                        <label>Ville / Secteur</label>
                        <input name="city" required value="{{ old('city') }}" placeholder="Ex: Alger, Oran, Paris...">
                        <div class="fu"></div>
                    </div>
                    <div class="f">
                        <label>Budget maximum (€)</label>
                        <input type="number" step="0.01" name="budget" value="{{ old('budget') }}"
                            placeholder="Ex: 150000">
                        <div class="fu"></div>
                    </div>
                </div>

                <div class="f">
                    <label>Surface souhaitée (m²)</label>
                    <input type="number" step="0.01" name="surface" value="{{ old('surface') }}" placeholder="Ex: 80">
                    <div class="fu"></div>
                </div>

                <div class="ssl">Critères spécifiques</div>

                <div class="f">
                    <label>Options & Commodités</label>
                    <div class="chks">
                        @php($selectedCriteria = old('criterias', []))
                        @foreach (['Proche école', 'Parking inclus', 'Ascenseur', 'Jardin ou terrasse', 'Vue sur mer', 'Centre ville'] as $criteria)
                            <label class="cl">
                                <input type="checkbox" name="criterias[]" value="{{ $criteria }}"
                                    @checked(in_array($criteria, $selectedCriteria))>
                                <div class="c-box"></div>
                                <span>{{ $criteria }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="f" style="margin-top: 24px;">
                    <label>Description détaillée</label>
                    <textarea name="desc" placeholder="Décrivez le bien de vos rêves ou vos impératifs...">{{ old('desc') }}</textarea>
                </div>

                <div class="sr">
                    <button type="submit" class="btn btn-submit" style="width: auto; padding: 16px 48px;">Enregistrer ma
                        recherche →</button>
                </div>
            </form>
        </div>
    </div>
@endsection
