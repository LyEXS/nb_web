@extends('layouts.admin')

@section('admin_content')
<div class="ph2">
    <a href="{{ route('admin.visas') }}" style="color: var(--sl); text-decoration: none; font-size: 14px;">← Retour aux visas</a>
    <h1 class="pt" style="margin-top: 12px;">Détails Visa #{{ $visa->id }}</h1>
    <p class="ps2">Soumise le {{ $visa->created_at->format('d/m/Y à H:i') }} | Statut : <strong style="color: var(--gd);">{{ $visa->status }}</strong></p>
</div>

<div class="box" style="margin-bottom: 40px; padding: 32px; background: #fff; border: 1px solid var(--bd); border-radius: 12px;">
    <h3 style="margin-top: 0; color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">👤 Profil Client</h3>
    @if($visa->user)
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; margin-bottom: 32px; background: #f8f9fc; padding: 20px; border-radius: 8px;">
            <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Nom complet</small><strong>{{ $visa->user->first_name ? $visa->user->first_name . ' ' . $visa->user->last_name : $visa->user->name }}</strong></div>
            <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Adresse E-mail</small><a href="mailto:{{ $visa->user->email }}" style="color: var(--gd); font-weight: 600; text-decoration: none;">{{ $visa->user->email }}</a></div>
            <div>
                <small style="color: var(--sl); display: block; margin-bottom: 4px;">Téléphone</small>
                @if($visa->user->phone)
                    <a href="tel:{{ $visa->user->phone }}" style="color: var(--n); font-weight: 600; text-decoration: none;">📞 {{ $visa->user->phone }}</a>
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

    <h3 style="margin-top: 0; color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">✈️ Informations du voyage</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Type de visa</small><strong>{{ $visa->visa_type }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Pays de destination</small><strong>{{ $visa->dest_country }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Date de départ</small><strong>{{ \Carbon\Carbon::parse($visa->boarding_date)->format('d/m/Y') }}</strong></div>
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Durée prévue</small><strong>{{ $visa->duration }}</strong></div>
    </div>

    @php
        $rawDocs = $visa->current_docs;
        $docs = [];
        if ($rawDocs) {
            $decoded = json_decode($rawDocs, true);
            if (is_array($decoded)) {
                $docs = $decoded;
            } else {
                $docs = explode(',', str_replace(['[', ']', '"'], '', $rawDocs));
            }
        }
    @endphp

    @if(count($docs) > 0)
    <h3 style="color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">📄 Documents en possession</h3>
    <ul style="margin-bottom: 32px; padding-left: 20px;">
        @foreach($docs as $doc)
            @if(trim($doc))
                <li style="margin-bottom: 8px;">{{ trim($doc) }}</li>
            @endif
        @endforeach
    </ul>
    @endif

    <h3 style="color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">📝 Notes complémentaires</h3>
    <div style="background: #f8f9fc; padding: 20px; border-radius: 8px; white-space: pre-line; line-height: 1.6;">
        {{ $visa->desc ?: 'Aucune note complémentaire fournie par le client.' }}
    </div>
</div>
@endsection
