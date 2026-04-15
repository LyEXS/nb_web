@extends('layouts.app')

@section('content')
<div class="al">
    <aside class="sb">
        <div>
            <div class="sl2">Dashboard</div>
            <a href="{{ route('admin.dashboard') }}" class="si2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>📋</span>Vue d'ensemble</a>
            
            <div class="sl2">Catégories</div>
            <a href="{{ route('admin.visas') }}" class="si2 {{ request()->routeIs('admin.visas') ? 'active' : '' }}"><span>✈️</span>Visas</a>
            <a href="{{ route('admin.immobilier') }}" class="si2 {{ request()->routeIs('admin.immobilier') ? 'active' : '' }}"><span>🏠</span>Immobilier</a>
            <a href="{{ route('admin.informatique') }}" class="si2 {{ request()->routeIs('admin.informatique') ? 'active' : '' }}"><span>💻</span>Informatique</a>
            <a href="{{ route('admin.others') }}" class="si2 {{ request()->routeIs('admin.others') ? 'active' : '' }}"><span>✦</span>Autres</a>
        </div>
        <div style="margin-top: auto; padding: 20px 16px; border-top: 1px solid rgba(255,255,255,.08);">
            <div style="display:flex;align-items:center;gap:9px;">
                <div class="sav">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div><div class="snu">{{ auth()->user()->name }}</div><div class="sro">Administrateur</div></div>
            </div>
        </div>
    </aside>

    <main class="am">
        @yield('admin_content')
    </main>
</div>
@endsection
