@extends('layouts.admin')

@section('admin_content')
<div class="ph2">
    <a href="{{ route('admin.immobilier') }}" style="color: var(--sl); text-decoration: none; font-size: 14px;">← Retour à l'immobilier</a>
    <h1 class="pt" style="margin-top: 12px;">Détails Recherche #{{ $immobilier->id }}</h1>
    <p class="ps2">Soumise le {{ $immobilier->created_at->format('d/m/Y à H:i') }} | Statut : <strong style="color: var(--gd);">{{ $immobilier->status }}</strong></p>
</div>

<div class="box" style="margin-bottom: 40px; padding: 32px; background: #fff; border: 1px solid var(--bd); border-radius: 12px;">
    <h3 style="margin-top: 0; color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">👤 Profil Client</h3>
    @if($immobilier->user)
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; margin-bottom: 32px; background: #f8f9fc; padding: 20px; border-radius: 8px;">
            <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Nom complet</small><strong>{{ $immobilier->user->first_name ? $immobilier->user->first_name . ' ' . $immobilier->user->last_name : $immobilier->user->name }}</strong></div>
            <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Adresse E-mail</small><a href="mailto:{{ $immobilier->user->email }}" style="color: var(--gd); font-weight: 600; text-decoration: none;">{{ $immobilier->user->email }}</a></div>
            <div>
                <small style="color: var(--sl); display: block; margin-bottom: 4px;">Téléphone</small>
                @if($immobilier->user->phone)
                    <a href="tel:{{ $immobilier->user->phone }}" style="color: var(--n); font-weight: 600; text-decoration: none;">📞 {{ $immobilier->user->phone }}</a>
                @else
                    <span style="color: var(--sl);">Non renseigné</span>
                @endif
            </div>
        </div>
    @else
        <div style="margin-bottom: 32px; padding: 20px; background: #fff3cd; color: #856404; border-radius: 8px;">
            Cette demande a été créée par un utilisateur invité ou l'auteur n'est plus disponible.
        </div>
    @endif

    <h3 style="margin-top: 0; color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">🏠 Recherche globale</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Type de bien</small><strong>{{ $immobilier->asset_type }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Type de transaction</small><strong>{{ $immobilier->transaction_type }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Ville / Secteur</small><strong>{{ $immobilier->city }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Budget maximum</small><strong>{{ $immobilier->budget ? number_format($immobilier->budget, 2, ',', ' ') . ' €' : 'Non précisé' }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Surface</small><strong>{{ $immobilier->surface ? $immobilier->surface . ' m²' : 'Non précisée' }}</strong></div>
    </div>

    @php
        $rawCrit = $immobilier->criterias;
        $crits = [];
        if ($rawCrit) {
            $decoded = json_decode($rawCrit, true);
            if (is_array($decoded)) {
                $crits = $decoded;
            } else {
                $crits = explode(',', str_replace(['[', ']', '"'], '', $rawCrit));
            }
        }
    @endphp

    @if(count($crits) > 0)
    <h3 style="color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">⭐ Critères & Options</h3>
    <ul style="margin-bottom: 32px; padding-left: 20px;">
        @foreach($crits as $crit)
            @if(trim($crit))
                <li style="margin-bottom: 8px;">{{ trim($crit) }}</li>
            @endif
        @endforeach
    </ul>
    @endif

    <h3 style="color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">📝 Détails et impératifs</h3>
    <div style="background: #f8f9fc; padding: 20px; border-radius: 8px; white-space: pre-line; line-height: 1.6;">
        {{ $immobilier->desc ?: 'Aucune description complémentaire.' }}
    </div>
</div>
@endsection
