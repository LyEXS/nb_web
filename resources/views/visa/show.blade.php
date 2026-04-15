@extends('layouts.app')

@section('content')
<div class="box">
    <h2 class="form-title">Detail Demande Visa</h2>
    @php($docs = json_decode($visa->current_docs ?? '[]', true) ?: [])
    <div class="services-grid">
        <div class="svc-card box"><strong>Type:</strong> {{ $visa->visa_type }}</div>
        <div class="svc-card box"><strong>Pays destination:</strong> {{ $visa->dest_country }}</div>
        <div class="svc-card box"><strong>Date depart:</strong> {{ $visa->boarding_date }}</div>
        <div class="svc-card box"><strong>Duree:</strong> {{ $visa->duration }}</div>
        <div class="svc-card box">
            <strong>Documents:</strong>
            @if (count($docs))
                <ul>
                    @foreach ($docs as $doc)
                        <li>{{ $doc }}</li>
                    @endforeach
                </ul>
            @else
                <p>Aucun document precise.</p>
            @endif
        </div>
    </div>
    <div style="margin-top: 12px;"><strong>Description</strong><p>{{ $visa->desc }}</p></div>
</div>
@endsection
