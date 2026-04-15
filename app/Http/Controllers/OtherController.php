<?php

namespace App\Http\Controllers;

use App\Models\Other;
use App\Services\AdminRequestNotificationService;
use Illuminate\Http\Request;

class OtherController extends Controller
{
    public function index()
    {
        $items = Other::latest()->get();

        return view('other.index', compact('items'));
    }

    public function create()
    {
        return view('other.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string|in:Conseil et orientation,Legalisation',
            'urgency' => 'nullable|string|in:Pas urgent,Cette semaine,Sous 48 h,Immediatement',
            'object' => 'required|string|max:160',
            'desc' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();
        $item = Other::create($data);

        app(AdminRequestNotificationService::class)->notifyNewRequest('Autre', [
            'utilisateur' => optional($request->user())->email,
            'categorie' => $item->category,
            'urgence' => $item->urgency,
            'objet' => $item->object,
        ]);

        return redirect()->route('landing')->with('success', 'Demande envoyee avec succes.');
    }

    public function show(Other $other)
    {
        return view('other.show', ['item' => $other]);
    }
}
