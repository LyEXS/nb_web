@extends('layouts.app')

@section('content')
<div class="box">
    <h2 class="form-title">Demandes Informatique</h2>
    <p><a class="btn-primary" href="{{ route('informatiques.create') }}">Nouvelle demande</a></p>
    <table style="width:100%; text-align:left; border-collapse:collapse;" style="width:100%; text-align:left; border-collapse:collapse;">
        <thead>
            <tr>
                <th>Prestation</th>
                <th>Projet</th>
                <th>Budget</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->prestation_type }}</td>
                    <td>{{ $item->project_name }}</td>
                    <td>{{ $item->budget }}</td>
                    <td><a class="btn-secondary" href="{{ route('informatiques.show', $item) }}">Voir</a></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucune demande.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
