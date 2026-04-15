<?php

namespace App\Http\Controllers;

use App\Models\Immobilier;
use App\Models\Informatique;
use App\Models\Other;
use App\Models\Visa;
use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'visas_count' => Visa::count(),
            'immobiliers_count' => Immobilier::count(),
            'informatiques_count' => Informatique::count(),
            'others_count' => Other::count(),
        ]);
    }

    // --- VISAS ---
    public function visas(Request $request)
    {
        $query = Visa::with('user');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('visa_type', 'like', "%$s%")
                  ->orWhere('dest_country', 'like', "%$s%")
                  ->orWhere('desc', 'like', "%$s%");
            });
        }
        return view('admin.visas', [
            'visas' => $query->latest()->paginate(20),
        ]);
    }

    public function showVisa($id)
    {
        $visa = Visa::findOrFail($id);
        return view('admin.show_visa', compact('visa'));
    }

    public function updateVisaStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $visa = Visa::findOrFail($id);
        $visa->update(['status' => $request->status]);
        return back()->with('success', 'Statut mis à jour !');
    }

    // --- IMMOBILIER ---
    public function immobilier(Request $request)
    {
        $query = Immobilier::with('user');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('asset_type', 'like', "%$s%")
                  ->orWhere('transaction_type', 'like', "%$s%")
                  ->orWhere('city', 'like', "%$s%")
                  ->orWhere('desc', 'like', "%$s%");
            });
        }
        return view('admin.immobilier', [
            'immobiliers' => $query->latest()->paginate(20),
        ]);
    }

    public function showImmobilier($id)
    {
        $immobilier = Immobilier::findOrFail($id);
        return view('admin.show_immobilier', compact('immobilier'));
    }

    public function updateImmobilierStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $immobilier = Immobilier::findOrFail($id);
        $immobilier->update(['status' => $request->status]);
        return back()->with('success', 'Statut mis à jour !');
    }

    // --- INFORMATIQUE ---
    public function informatique(Request $request)
    {
        $query = Informatique::with('user');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('prestation_type', 'like', "%$s%")
                  ->orWhere('project_name', 'like', "%$s%")
                  ->orWhere('desc', 'like', "%$s%");
            });
        }
        return view('admin.informatique', [
            'informatiques' => $query->latest()->paginate(20),
        ]);
    }

    public function showInformatique($id)
    {
        $informatique = Informatique::findOrFail($id);
        return view('admin.show_informatique', compact('informatique'));
    }

    public function updateInformatiqueStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $informatique = Informatique::findOrFail($id);
        $informatique->update(['status' => $request->status]);
        return back()->with('success', 'Statut mis à jour !');
    }

    // --- OTHER ---
    public function others(Request $request)
    {
        $query = Other::with('user');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('category', 'like', "%$s%")
                  ->orWhere('object', 'like', "%$s%")
                  ->orWhere('desc', 'like', "%$s%");
            });
        }
        return view('admin.autres', [
            'others' => $query->latest()->paginate(20),
        ]);
    }

    public function showOther($id)
    {
        $other = Other::findOrFail($id);
        return view('admin.show_other', compact('other'));
    }

    public function updateOtherStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $other = Other::findOrFail($id);
        $other->update(['status' => $request->status]);
        return back()->with('success', 'Statut mis à jour !');
    }
}
