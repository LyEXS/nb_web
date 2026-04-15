@extends('layouts.admin')

@section('admin_content')
<div class="ph2">
    <h1 class="pt">Vue d'ensemble</h1>
    <p class="ps2">Gérez et suivez toutes les demandes de services NB WEB.</p>
</div>

<div class="sr2">
    <div class="sb2">
        <div class="sl3">Total Visas</div>
        <div class="sv">{{ $visas_count }}</div>
    </div>
    <div class="sb2">
        <div class="sl3">Total Immo.</div>
        <div class="sv">{{ $immobiliers_count }}</div>
    </div>
    <div class="sb2">
        <div class="sl3">Total Infos.</div>
        <div class="sv">{{ $informatiques_count }}</div>
    </div>
    <div class="sb2">
        <div class="sl3">Total Autres</div>
        <div class="sv">{{ $others_count }}</div>
    </div>
</div>
@endsection
