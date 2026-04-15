@extends('layouts.admin')

@section('admin_content')
<div class="ph2">
    <h1 class="pt">Autres Demandes</h1>
    <p class="ps2">Consultez et gérez les demandes génériques ({{ $others->total() }} résultats).</p>
</div>

<form method="GET" action="{{ route('admin.others') }}" style="display: flex; gap: 12px; margin-bottom: 24px; align-items: stretch; flex-wrap: wrap;">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Recherche textuelle..." style="flex: 1; min-width: 250px; padding: 12px; border: 1px solid var(--bd); border-radius: 8px;">
    <select name="status" style="padding: 12px; border: 1px solid var(--bd); border-radius: 8px; width: 220px;">
        <option value="">Tous les statuts</option>
        <option value="En attente" @selected(request('status') === 'En attente')>En attente</option>
        <option value="En cours" @selected(request('status') === 'En cours')>En cours</option>
        <option value="Traité" @selected(request('status') === 'Traité')>Traité</option>
        <option value="Annulé" @selected(request('status') === 'Annulé')>Annulé</option>
    </select>
    <button type="submit" class="btn btn-submit" style="width: auto; padding: 12px 24px;">Rechercher</button>
    <a href="{{ route('admin.others') }}" style="color: var(--sl); text-decoration: none;">Réinitialiser</a>
</form>

@if(session('success'))
    <div style="padding: 12px 20px; background: #d4edda; color: #155724; border-radius: 8px; margin-bottom: 24px; font-weight: 600;">
        {{ session('success') }}
    </div>
@endif

<div style="margin-bottom: 40px; overflow-x: auto;">
    <table class="dt">
        <thead>
            <tr><th>Date</th><th>Client</th><th>Catégorie</th><th>Objet</th><th>Urgence</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($others as $v)
                <tr>
                    <td>{{ $v->created_at->format('d/m/Y') }}</td>
                    <td>{{ $v->user ? ($v->user->first_name ? $v->user->first_name . ' ' . $v->user->last_name : $v->user->name) : 'Anonyme' }}</td>
                    <td><strong>{{ $v->category }}</strong></td>
                    <td>{{ $v->object }}</td>
                    <td>
                        @if($v->urgency == 'Immédiatement' || $v->urgency == 'Sous 48 h')
                            <span style="color: var(--rd); font-weight: 600;">{{ $v->urgency }}</span>
                        @else
                            {{ $v->urgency }}
                        @endif
                    </td>
                    <td style="width: 150px;">
                        <form method="POST" action="{{ route('admin.others.status', $v->id) }}" style="margin: 0;">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" style="padding: 6px; border: 1px solid var(--bd); border-radius: 6px; font-size: 13px; font-weight: 500; outline: none; width: 100%;">
                                <option value="En attente" @selected($v->status === 'En attente')>En attente</option>
                                <option value="En cours" @selected($v->status === 'En cours')>En cours</option>
                                <option value="Traité" @selected($v->status === 'Traité')>Traité</option>
                                <option value="Annulé" @selected($v->status === 'Annulé')>Annulé</option>
                            </select>
                        </form>
                    </td>
                    <td style="width: 80px; text-align: center;">
                        <a href="{{ route('admin.others.show', $v->id) }}" style="text-decoration: none; font-size: 20px;" title="Voir détails">👁️</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="es">Aucune demande trouvée.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 16px;">
        {{ $others->links() }}
    </div>
</div>
@endsection
