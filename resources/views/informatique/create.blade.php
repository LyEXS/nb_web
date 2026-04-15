@extends('layouts.app')

@section('content')
    <div class="fw">
        <a href="{{ route('landing') }}" class="back au">← Retour</a>
        <div class="fpt au d1">Demande Informatique</div>


        <div class="box au d3">
            <form method="POST" action="{{ route('informatiques.store') }}">
                @csrf

                <div class="ssl">Nature du projet</div>

                <div class="r2">
                    <div class="f">
                        <label>Type de prestation</label>
                        <select name="prestation_type" required>
                            <option value="">Sélectionner</option>
                            @foreach (['Site vitrine', 'Site e-commerce', 'Application mobile', 'Logiciel métier', 'Maintenance et support', 'Formation(s)'] as $type)
                                <option value="{{ $type }}" @selected(old('prestation_type') === $type)>{{ $type }}
                                </option>
                            @endforeach
                        </select>
                        <div class="fu"></div>
                    </div>
                    <div class="f">
                        <label>Nom du projet / Entreprise</label>
                        <input name="project_name" required value="{{ old('project_name') }}"
                            placeholder="Ex: Mon Projet Digital">
                        <div class="fu"></div>
                    </div>
                </div>

                <div class="f">
                    <label>Budget estimatif</label>
                    <select name="budget">
                        <option value="">Sélectionner une fourchette</option>
                        <option value="1000" @selected(old('budget') == 1000)>Moins de 10 000 DZD</option>
                        <option value="3000" @selected(old('budget') == 3000)>10 000 - 30 000 DZD</option>
                        <option value="7000" @selected(old('budget') == 7000)>30 000 - 70 000 DZD</option>
                        <option value="15000" @selected(old('budget') == 15000)>70 000 - 150 000 DZD</option>
                        <option value="30000" @selected(old('budget') == 30000)>Plus de 150 000 DZD</option>
                    </select>
                    <div class="fu"></div>
                </div>

                <div class="ssl">Fonctionnalités souhaitées</div>

                <div class="f">
                    <label>Options & Modules</label>
                    <div class="chks">
                        @php($selectedFeatures = old('functionnalities', []))
                        @foreach (['Paiement en ligne', 'Espace membre', 'Tableau de bord', 'Application mobile', 'Référencement SEO'] as $feature)
                            <label class="cl">
                                <input type="checkbox" name="functionnalities[]" value="{{ $feature }}"
                                    @checked(in_array($feature, $selectedFeatures))>
                                <div class="c-box"></div>
                                <span>{{ $feature }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="f" style="margin-top: 24px;">
                    <label>Cahier des charges simplifié</label>
                    <textarea name="desc" placeholder="Décrivez les objectifs de votre projet, vos inspirations...">{{ old('desc') }}</textarea>
                </div>

                <div class="sr">
                    <button type="submit" class="btn btn-submit" style="width: auto; padding: 16px 48px;">Lancer mon projet
                        →</button>
                </div>
            </form>
        </div>
    </div>
@endsection
