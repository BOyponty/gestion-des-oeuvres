<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cartel;
use App\Models\Artwork;
use Barryvdh\DomPDF\Facade\Pdf;

class CartelController extends Controller
{
    public function index(Request $request)
    {
        $query = Cartel::with('artwork');
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('artwork', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('artist_name', 'like', "%{$search}%");
            });
        }
        $cartels = $query->latest()->get();
        $totalCartels = Cartel::count();
        $artworksWithoutCartel = Artwork::doesntHave('cartel')->get();
        return view('cartels', compact('cartels', 'totalCartels', 'artworksWithoutCartel'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['artwork_id' => 'required|exists:artworks,id']);
        $exists = Cartel::where('artwork_id', $validated['artwork_id'])->exists();
        if ($exists) return redirect()->back()->with('error', 'Un cartel existe déjà pour cette œuvre.');
        Cartel::create(['artwork_id' => $validated['artwork_id'], 'status' => 'non_généré']);
        return redirect()->route('cartels')->with('success', 'Cartel associé avec succès !');
    }

    public function update(Request $request, Cartel $cartel)
    {
        $validated = $request->validate(['status' => 'required|in:généré,non_généré']);
        $cartel->update(['status' => $validated['status'], 'generated_at' => $validated['status'] === 'généré' ? now() : null]);
        return redirect()->route('cartels')->with('success', 'Cartel modifié avec succès !');
    }

    public function destroy(Cartel $cartel)
    {
        $cartel->delete();
        return redirect()->route('cartels')->with('success', 'Cartel supprimé avec succès !');
    }

    public function downloadPdf(Cartel $cartel)
    {
        $pdf = Pdf::loadView('pdf.cartel', compact('cartel'));
        return $pdf->download('cartel-' . str_replace(' ', '-', $cartel->artwork->title) . '.pdf');
    }

    // --- NOUVELLE MÉTHODE : TÉLÉCHARGEMENT GROUPÉ ---
    public function downloadSelection(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Veuillez sélectionner au moins un cartel.');
        }

        $cartels = Cartel::with('artwork')->whereIn('id', $ids)->get();

        $pdf = Pdf::loadView('pdf.cartels-selection', compact('cartels'));

        return $pdf->download('cartels-selection.pdf');
    }

        public function generateSelection(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Veuillez sélectionner au moins un cartel.');
        }

        // Mettre à jour le statut de tous les cartels sélectionnés
        Cartel::whereIn('id', $ids)->update([
            'status' => 'généré',
            'generated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Les cartels sélectionnés ont été générés avec succès !');
    }
}
