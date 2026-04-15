@extends('layouts.admin')

@section('admin_content')
<div class="ph2">
    <a href="{{ route('admin.others') }}" style="color: var(--sl); text-decoration: none; font-size: 14px;">← Retour aux autres demandes</a>
    <h1 class="pt" style="margin-top: 12px;">Détails Demande #{{ $other->id }}</h1>
    <p class="ps2">Soumise le {{ $other->created_at->format('d/m/Y à H:i') }} | Statut : <strong style="color: var(--gd);">{{ $other->status }}</strong></p>
</div>

<div class="box" style="margin-bottom: 40px; padding: 32px; background: #fff; border: 1px solid var(--bd); border-radius: 12px;">
    <h3 style="margin-top: 0; color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">👤 Profil Client</h3>
    @if($other->user)
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; margin-bottom: 32px; background: #f8f9fc; padding: 20px; border-radius: 8px;">
            <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Nom complet</small><strong>{{ $other->user->first_name ? $other->user->first_name . ' ' . $other->user->last_name : $other->user->name }}</strong></div>
            <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Adresse E-mail</small><a href="mailto:{{ $other->user->email }}" style="color: var(--gd); font-weight: 600; text-decoration: none;">{{ $other->user->email }}</a></div>
            <div>
                <small style="color: var(--sl); display: block; margin-bottom: 4px;">Téléphone</small>
                @if($other->user->phone)
                    <a href="tel:{{ $other->user->phone }}" style="color: var(--n); font-weight: 600; text-decoration: none;">📞 {{ $other->user->phone }}</a>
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

    <h3 style="margin-top: 0; color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">📋 Aperçu</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
        <div><small style="color: var(--sl); display: block; margin-bottom: 4px;">Catégorie</small><strong>{{ $other->category }}</strong></div>
        <div>
            <small style="color: var(--sl); display: block; margin-bottom: 4px;">Urgence</small>
            @if($other->urgency == 'Immédiatement' || $other->urgency == 'Sous 48 h')
                <strong style="color: var(--rd);">{{ $other->urgency }}</strong>
            @else
                <strong>{{ $other->urgency ?: 'Non spécifié' }}</strong>
            @endif
        </div>
        <div style="grid-column: span 2;">
            <small style="color: var(--sl); display: block; margin-bottom: 4px;">Objet de la demande</small>
            <strong style="font-size: 18px;">{{ $other->object }}</strong>
        </div>
    </div>

    <h3 style="color: var(--n); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--bd);">📝 Description complète</h3>
    <div style="background: #f8f9fc; padding: 20px; border-radius: 8px; white-space: pre-line; line-height: 1.6;">
        {{ $other->desc ?: 'Aucun détail fourni.' }}
    </div>
</div>
@endsection
