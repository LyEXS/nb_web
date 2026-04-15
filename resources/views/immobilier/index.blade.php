@extends('layouts.app')

@section('content')
<div class="box">
    <h2 class="form-title">Demandes Immobilier</h2>
    <p><a class="btn-primary" href="{{ route('immobiliers.create') }}">Nouvelle demande</a></p>
    <table style="width:100%; text-align:left; border-collapse:collapse;" style="width:100%; text-align:left; border-collapse:collapse;">
        <thead>
            <tr>
                <th>Type de bien</th>
                <th>Transaction</th>
                <th>Ville</th>
                <th>Budget</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->asset_type }}</td>
                    <td>{{ $item->transaction_type }}</td>
                    <td>{{ $item->city }}</td>
                    <td>{{ $item->budget }}</td>
                    <td><a class="btn-secondary" href="{{ route('immobiliers.show', $item) }}">Voir</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucune demande.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
