<?php

namespace App\Http\Controllers;

use App\Models\Immobilier;
use App\Models\Informatique;
use App\Models\Other;
use App\Models\Visa;
use Illuminate\Http\Request;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $visas = Visa::where('user_id', $userId)->get()->map(function($v) {
            $v->global_type = 'Visa';
            $v->title = $v->visa_type . ' (' . $v->dest_country . ')';
            return $v;
        });

        $immobiliers = Immobilier::where('user_id', $userId)->get()->map(function($i) {
            $i->global_type = 'Immobilier';
            $i->title = $i->asset_type . ' - ' . $i->transaction_type;
            return $i;
        });

        $informatiques = Informatique::where('user_id', $userId)->get()->map(function($i) {
            $i->global_type = 'Informatique';
            $i->title = $i->prestation_type;
            return $i;
        });

        $others = Other::where('user_id', $userId)->get()->map(function($o) {
            $o->global_type = 'Autre';
            $o->title = $o->category;
            return $o;
        });

        $demandes = collect()
            ->merge($visas)
            ->merge($immobiliers)
            ->merge($informatiques)
            ->merge($others)
            ->sortByDesc('created_at');

        return view('client.demandes', compact('demandes'));
    }
}
