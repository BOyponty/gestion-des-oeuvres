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
        // 1. Statistiques globales
        $totalArtworks = Artwork::count();
        $totalCartels = Cartel::count();
        $totalCertificates = Certificate::count();

        // 2. Œuvres incomplètes (sans cartel OU sans certificat)
        $incompleteArtworks = Artwork::doesntHave('cartel')
            ->orDoesntHave('certificate')
            ->latest()
            ->take(5)
            ->get();

        // 3. Données pour le graphique (Répartition par technique)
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
