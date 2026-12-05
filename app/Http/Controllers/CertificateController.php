<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;
use App\Models\Artwork;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $query = Certificate::with('artwork');
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('artwork', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('artist_name', 'like', "%{$search}%");
            });
        }
        $certificates = $query->latest()->get();
        $totalCertificates = Certificate::count();
        $artworksWithoutCertificate = Artwork::doesntHave('certificate')->get();
        return view('certificats', compact('certificates', 'totalCertificates', 'artworksWithoutCertificate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['artwork_id' => 'required|exists:artworks,id']);
        $exists = Certificate::where('artwork_id', $validated['artwork_id'])->exists();
        if ($exists) return redirect()->back()->with('error', 'Un certificat existe déjà pour cette œuvre.');
        Certificate::create(['artwork_id' => $validated['artwork_id'], 'status' => 'non_généré']);
        return redirect()->route('certificats')->with('success', 'Certificat associé avec succès !');
    }

    public function update(Request $request, Certificate $certificate)
    {
        $validated = $request->validate(['status' => 'required|in:généré,non_généré']);
        $certificate->update(['status' => $validated['status'], 'generated_at' => $validated['status'] === 'généré' ? now() : null]);
        return redirect()->route('certificats')->with('success', 'Certificat modifié avec succès !');
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();
        return redirect()->route('certificats')->with('success', 'Certificat supprimé avec succès !');
    }

    public function downloadPdf(Certificate $certificate)
    {
        $pdf = Pdf::loadView('pdf.certificate', compact('certificate'));
        return $pdf->download('certificat-' . str_replace(' ', '-', $certificate->artwork->title) . '.pdf');
    }

    // --- NOUVELLE MÉTHODE : TÉLÉCHARGEMENT GROUPÉ ---
    public function downloadSelection(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Veuillez sélectionner au moins un certificat.');
        }

        $certificates = Certificate::with('artwork')->whereIn('id', $ids)->get();

        $pdf = Pdf::loadView('pdf.certificates-selection', compact('certificates'));

        return $pdf->download('certificats-selection.pdf');
    }

        public function generateSelection(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Veuillez sélectionner au moins un certificat.');
        }

        // Mettre à jour le statut de tous les certificats sélectionnés
        Certificate::whereIn('id', $ids)->update([
            'status' => 'généré',
            'generated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Les certificats sélectionnés ont été générés avec succès !');
    }
}
