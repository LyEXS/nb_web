<?php

namespace App\Http\Controllers;

use App\Models\Informatique;
use App\Services\AdminRequestNotificationService;
use Illuminate\Http\Request;

class InformatiqueController extends Controller
{
    public function index()
    {
        $items = Informatique::latest()->get();

        return view('informatique.index', compact('items'));
    }

    public function create()
    {
        return view('informatique.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'prestation_type' => 'required|string|in:Site vitrine,Site e-commerce,Application mobile,Logiciel metier,Maintenance et support,Formation(s)',
            'project_name' => 'required|string|max:160',
            'budget' => 'nullable|numeric|in:1000,3000,7000,15000,30000',
            'functionnalities' => 'nullable|array',
            'functionnalities.*' => 'string|in:Paiement en ligne,Espace membre,Tableau de bord,Application mobile,Referencement SEO',
            'desc' => 'nullable|string',
        ]);

        $data['functionnalities'] = isset($data['functionnalities'])
            ? json_encode(array_values($data['functionnalities']), JSON_UNESCAPED_UNICODE)
            : null;

        $data['user_id'] = auth()->id();
        $item = Informatique::create($data);

        app(AdminRequestNotificationService::class)->notifyNewRequest('Informatique', [
            'utilisateur' => optional($request->user())->email,
            'prestation' => $item->prestation_type,
            'projet' => $item->project_name,
            'budget' => $item->budget,
        ]);

        return redirect()->route('landing')->with('success', 'Demande informatique envoyee avec succes.');
    }

    public function show(Informatique $informatique)
    {
        return view('informatique.show', ['item' => $informatique]);
    }
}
