<?php

namespace App\Http\Controllers;

use App\Models\Visa;
use App\Services\AdminRequestNotificationService;
use Illuminate\Http\Request;

class VisaController extends Controller
{
    public function index()
    {
        $visas = Visa::latest()->get();

        return view('visa.index', compact('visas'));
    }

    public function show(Visa $visa)
    {
        return view('visa.show', compact('visa'));
    }

    public function create()
    {
        return view('visa.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'visa_type' => 'required|string',
            'dest_country' => 'required|string|max:120',
            'boarding_date' => 'required|date',
            'duration' => 'required|string',
            'current_docs' => 'nullable|array',
            'current_docs.*' => 'string',
            'desc' => 'nullable|string',
        ]);

        $data['current_docs'] = isset($data['current_docs'])
            ? json_encode(array_values($data['current_docs']), JSON_UNESCAPED_UNICODE)
            : null;

        $data['user_id'] = auth()->id();
        $visa = Visa::create($data);

        app(AdminRequestNotificationService::class)->notifyNewRequest('Visa', [
            'utilisateur' => optional($request->user())->email,
            'type_visa' => $visa->visa_type,
            'pays' => $visa->dest_country,
        ]);

        return redirect()->route('landing')->with('success', 'Demande visa envoyee avec succes.');
    }
}
