@extends('layouts.app')

@section('content')
<div class="box">
    <h2 class="form-title">Demandes Visa</h2>
    <p><a href="{{ route('visas.create') }}" class="btn-primary">Nouvelle demande</a></p>
    <table style="width:100%; text-align:left; border-collapse:collapse;" style="width:100%; text-align:left; border-collapse:collapse;">
        <thead>
            <tr>
                <th>Type</th>
                <th>Pays destination</th>
                <th>Date départ</th>
                <th>Durée</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visas as $visa)
                <tr>
                    <td>{{ $visa->visa_type }}</td>
                    <td>{{ $visa->dest_country }}</td>
                    <td>{{ $visa->boarding_date }}</td>
                    <td>{{ $visa->duration }}</td>
                    <td><a href="{{ route('visas.show', $visa) }}" class="btn-secondary">Voir</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucune demande.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
