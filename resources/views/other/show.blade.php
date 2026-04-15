@extends('layouts.app')

@section('content')
<div class="box">
    <h2 class="form-title">Detail Demande Autre</h2>
    <div class="services-grid">
        <div class="svc-card box"><strong>Categorie:</strong> {{ $item->category }}</div>
        <div class="svc-card box"><strong>Urgence:</strong> {{ $item->urgency }}</div>
        <div class="svc-card box"><strong>Objet:</strong> {{ $item->object }}</div>
    </div>
    <div style="margin-top: 12px;"><strong>Description</strong><p>{{ $item->desc }}</p></div>
</div>
@endsection
