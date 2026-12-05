<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Cartel;
use App\Models\Certificate;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArtworks = Artwork::count();
        $totalCartels = Cartel::count();
        $totalCertificates = Certificate::count();

        // Œuvres qui n'ont pas de cartel ou pas de certificat
        $incompleteArtworks = Artwork::doesntHave('cartel')
            ->orDoesntHave('certificate')
            ->latest()
            ->take(5)
            ->get();

        // Données pour le graphique
        $techniques = Artwork::select('technique', DB::raw('count(*) as total'))
            ->groupBy('technique')
            ->get();

        $chartLabels = $techniques->pluck('technique')->toArray();
        $chartData = $techniques->pluck('total')->toArray();

        return view('dashboard', compact(
            'totalArtworks',
            'totalCartels',
            'totalCertificates',
            'incompleteArtworks',
            'chartLabels',
            'chartData'
        ));
    }
}
