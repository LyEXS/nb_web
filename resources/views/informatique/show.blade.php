@extends('layouts.app')

@section('content')
<div class="box">
    <h2 class="form-title">Detail Demande Informatique</h2>
    @php($features = json_decode($item->functionnalities ?? '[]', true) ?: [])
    <div class="services-grid">
        <div class="svc-card box"><strong>Prestation:</strong> {{ $item->prestation_type }}</div>
        <div class="svc-card box"><strong>Projet:</strong> {{ $item->project_name }}</div>
        <div class="svc-card box"><strong>Budget:</strong> {{ $item->budget }}</div>
    </div>
    <div style="margin-top: 12px;">
        <strong>Fonctionnalites</strong>
        @if (count($features))
            <ul>
                @foreach ($features as $feature)
                    <li>{{ $feature }}</li>
                @endforeach
            </ul>
        @else
            <p>Aucune fonctionnalite precisee.</p>
        @endif
    </div>
    <div><strong>Description</strong><p>{{ $item->desc }}</p></div>
</div>
@endsection
