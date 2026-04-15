@extends('layouts.app')

@section('content')
<main style="padding: 60px 20px; max-width: 1200px; margin: 0 auto; min-height: calc(100vh - 72px);">
    <h1 style="font-family: 'Syne', sans-serif; font-size: 32px; color: var(--n); margin-bottom: 8px;">Mes Demandes</h1>
    <p style="color: var(--sl); font-size: 16px; margin-bottom: 40px;">Suivez l'état d'avancement de toutes vos requêtes depuis cet espace sécurisé.</p>

    <div style="background: #fff; border-radius: 12px; border: 1px solid var(--bd); padding: 32px; box-shadow: 0 4px 12px rgba(0,0,0,.02);">
        @if($demandes->isEmpty())
            <div style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 48px; margin-bottom: 16px;">📂</div>
                <h3 style="color: var(--n); margin-bottom: 8px;">Aucune demande</h3>
                <p style="color: var(--sl); margin-bottom: 24px;">Vous n'avez soumis aucune demande pour le moment.</p>
                <a href="{{ route('landing') }}" class="btn btn-submit" style="display: inline-block; padding: 12px 24px; text-decoration: none;">Voir nos services</a>
            </div>
        @else
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr>
                            <th style="padding: 16px 20px; border-bottom: 1px solid var(--bd); color: var(--sl); font-size: 11px; text-transform: uppercase; letter-spacing: 2px;">Date</th>
                            <th style="padding: 16px 20px; border-bottom: 1px solid var(--bd); color: var(--sl); font-size: 11px; text-transform: uppercase; letter-spacing: 2px;">Catégorie</th>
                            <th style="padding: 16px 20px; border-bottom: 1px solid var(--bd); color: var(--sl); font-size: 11px; text-transform: uppercase; letter-spacing: 2px;">Sujet</th>
                            <th style="padding: 16px 20px; border-bottom: 1px solid var(--bd); color: var(--sl); font-size: 11px; text-transform: uppercase; letter-spacing: 2px;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($demandes as $d)
                            <tr style="transition: all 0.2s; border-bottom: 1px solid #f1f1f1;" onmouseover="this.style.backgroundColor='#fdfdfc'" onmouseout="this.style.backgroundColor='transparent'">
                                <td style="padding: 20px; font-size: 15px; color: var(--n2); white-space: nowrap;">{{ $d->created_at->format('d/m/Y') }}</td>
                                <td style="padding: 20px;">
                                    <span style="background: rgba(184, 147, 74, 0.1); color: var(--gd); padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">
                                        {{ $d->global_type }}
                                    </span>
                                </td>
                                <td style="padding: 20px; font-size: 15px; font-weight: 600; color: var(--n);">{{ $d->title }}</td>
                                <td style="padding: 20px; white-space: nowrap;">
                                    @php
                                        $bg = '#f8f9fa'; $c = '#6c757d';
                                        if($d->status == 'En attente') { $bg = '#fff3cd'; $c = '#856404'; }
                                        elseif($d->status == 'En cours') { $bg = '#cce5ff'; $c = '#004085'; }
                                        elseif($d->status == 'Traité') { $bg = '#d4edda'; $c = '#155724'; }
                                        elseif($d->status == 'Annulé') { $bg = '#f8d7da'; $c = '#721c24'; }
                                    @endphp
                                    <span style="background: {{ $bg }}; color: {{ $c }}; padding: 6px 14px; border-radius: 100px; font-size: 12px; font-weight: 700; text-transform: uppercase;">
                                        {{ $d->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</main>
@endsection
