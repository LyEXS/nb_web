@extends('layouts.app')

@section('content')
<div class="box">
    <h2 class="form-title">Demandes Autres</h2>
    <p><a class="btn-primary" href="{{ route('others.create') }}">Nouvelle demande</a></p>
    <table style="width:100%; text-align:left; border-collapse:collapse;" style="width:100%; text-align:left; border-collapse:collapse;">
        <thead>
            <tr>
                <th>Categorie</th>
                <th>Urgence</th>
                <th>Objet</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->urgency }}</td>
                    <td>{{ $item->object }}</td>
                    <td><a class="btn-secondary" href="{{ route('others.show', $item) }}">Voir</a></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucune demande.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
