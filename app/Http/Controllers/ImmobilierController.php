<?php

namespace App\Http\Controllers;

use App\Models\Immobilier;
use App\Services\AdminRequestNotificationService;
use Illuminate\Http\Request;

class ImmobilierController extends Controller
{
    public function index()
    {
        $items = Immobilier::latest()->get();

        return view('immobilier.index', compact('items'));
    }

    public function create()
    {
        return view('immobilier.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_type' => 'required|string',
            'transaction_type' => 'required|string',
            'city' => 'required|string|max:120',
            'budget' => 'nullable|numeric|min:0',
            'surface' => 'nullable|numeric|min:0',
            'criterias' => 'nullable|array',
            'criterias.*' => 'string',
            'desc' => 'nullable|string',
        ]);

        $data['criterias'] = isset($data['criterias'])
            ? json_encode(array_values($data['criterias']), JSON_UNESCAPED_UNICODE)
            : null;

        $data['user_id'] = auth()->id();
        $item = Immobilier::create($data);

        app(AdminRequestNotificationService::class)->notifyNewRequest('Immobilier', [
            'utilisateur' => optional($request->user())->email,
            'bien' => $item->asset_type,
            'transaction' => $item->transaction_type,
            'ville' => $item->city,
        ]);

        return redirect()->route('landing')->with('success', 'Demande immobiliere envoyee avec succes.');
    }

    public function show(Immobilier $immobilier)
    {
        return view('immobilier.show', ['item' => $immobilier]);
    }
}
