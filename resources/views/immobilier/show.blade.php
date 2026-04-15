@extends('layouts.app')

@section('content')
<div class="box">
    <h2 class="form-title">Detail Demande Immobilier</h2>
    @php($criterias = json_decode($item->criterias ?? '[]', true) ?: [])
    <div class="services-grid">
        <div class="svc-card box"><strong>Type de bien:</strong> {{ $item->asset_type }}</div>
        <div class="svc-card box"><strong>Transaction:</strong> {{ $item->transaction_type }}</div>
        <div class="svc-card box"><strong>Ville:</strong> {{ $item->city }}</div>
        <div class="svc-card box"><strong>Budget:</strong> {{ $item->budget }}</div>
        <div class="svc-card box"><strong>Surface:</strong> {{ $item->surface }}</div>
    </div>
    <div style="margin-top: 12px;">
        <strong>Criteres</strong>
        @if (count($criterias))
            <ul>
                @foreach ($criterias as $criteria)
                    <li>{{ $criteria }}</li>
                @endforeach
            </ul>
        @else
            <p>Aucun critere precise.</p>
        @endif
    </div>
    <div><strong>Description</strong><p>{{ $item->desc }}</p></div>
</div>
@endsection
