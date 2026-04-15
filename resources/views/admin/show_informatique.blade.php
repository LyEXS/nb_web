@extends('layouts.admin')

@section('admin_content')
<div class="ph2">
    <a href="{{ route('admin.informatique') }}" style="color: var(--sl); text-decoration: none; font-size: 14px;">← Retour à l'informatique</a>
    <h1 class="pt" style="margin-top: 12px;">Détails Projet #{{ $informatique->id }}</h1>
    <p class="ps2">Soumis le {{ $informatique->created_at->format('d/m/Y à H:i') }} | Statut : <strong style="color: var(--gd);">{{ $informatique->status }}</strong></p>
</div>

<div class="box" style="margin-bottom: 40px; padding: 32px; background: #fff; border: 1px solid var(--bd); border-radius: 12px;">
    <h3 style="margin-top: 0; color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">👤 Profil Client</h3>
    @if($informatique->user)
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; margin-bottom: 32px; background: #f8f9fc; padding: 20px; border-radius: 8px;">
            <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Nom complet</small><strong>{{ $informatique->user->first_name ? $informatique->user->first_name . ' ' . $informatique->user->last_name : $informatique->user->name }}</strong></div>
            <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Adresse E-mail</small><a href="mailto:{{ $informatique->user->email }}" style="color: var(--gd); font-weight: 600; text-decoration: none;">{{ $informatique->user->email }}</a></div>
            <div>
                <small style="color: var(--sl); display: block; margin-bottom: 4px;">Téléphone</small>
                @if($informatique->user->phone)
                    <a href="tel:{{ $informatique->user->phone }}" style="color: var(--n); font-weight: 600; text-decoration: none;">📞 {{ $informatique->user->phone }}</a>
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

    <h3 style="margin-top: 0; color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">💻 Détails du Projet</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Type de prestation</small><strong>{{ $informatique->prestation_type }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Nom du Projet (Entreprise)</small><strong>{{ $informatique->project_name }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Budget Estimatif</small><strong>{{ $informatique->budget ? number_format($informatique->budget, 2, ',', ' ') . ' DZD' : 'Non précisé' }}</strong></div>
    </div>

    @php
        $rawFuncs = $informatique->functionnalities;
        $funcs = [];
        if ($rawFuncs) {
            $decoded = json_decode($rawFuncs, true);
            if (is_array($decoded)) {
                $funcs = $decoded;
            } else {
                $funcs = explode(',', str_replace(['[', ']', '"'], '', $rawFuncs));
            }
        }
    @endphp

    @if(count($funcs) > 0)
    <h3 style="color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">⚡ Fonctionnalités souhaitées</h3>
    <ul style="margin-bottom: 32px; padding-left: 20px;">
        @foreach($funcs as $func)
            @if(trim($func))
                <li style="margin-bottom: 8px;">{{ trim($func) }}</li>
            @endif
        @endforeach
    </ul>
    @endif

    <h3 style="color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">📝 Cahier des charges</h3>
    <div style="background: #f8f9fc; padding: 20px; border-radius: 8px; white-space: pre-line; line-height: 1.6;">
        {{ $informatique->desc ?: 'Aucune description spécifique n\'a été fournie.' }}
    </div>
</div>
@endsection
