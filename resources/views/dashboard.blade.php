@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<!-- Importation de Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8">

    <!-- Ligne du haut : Bannière + Cartes de stats -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Bannière de bienvenue (Effet exact de la maquette) -->
        <div class="lg:col-span-1 rounded-2xl p-8 text-white flex flex-col justify-center shadow-lg h-full min-h-[220px]"
             style="background: linear-gradient(to right, #0d1b4d 0%, #2a1b5e 60%, #4a2c7a 100%); position: relative; overflow: hidden;">

            <!-- Halo lumineux subtil -->
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at 80% 20%, rgba(255,255,255,0.05) 0%, transparent 70%);"></div>

            <!-- Contenu -->
            <div style="position: relative; z-index: 1;">
                <h2 class="text-4xl font-bold mb-3 leading-tight tracking-tight">Salut<br>Yasnine</h2>
                <p class="text-blue-100 text-sm font-light opacity-80">Bienvenue dans votre espace de gestion</p>
            </div>
        </div>

        <!-- Cartes de statistiques (2 colonnes sur 2 lignes) -->
        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">

            <!-- Total Œuvres -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-800">Total Oeuvres</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $totalArtworks }} oeuvres enregistrées</p>
                </div>
                <div class="w-14 h-14 bg-[#fee2e2] rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-palette text-2xl text-[#ef4444]"></i>
                </div>
            </div>

            <!-- Total Cartels -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-800">Total Cartels</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $totalCartels }} cartels générés</p>
                </div>
                <div class="w-14 h-14 bg-[#e0e7ff] rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-tag text-2xl text-[#4f46e5]"></i>
                </div>
            </div>

            <!-- Total Certificats -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-800">Total Certificats</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $totalCertificates }} certificats générés</p>
                </div>
                <div class="w-14 h-14 bg-[#f3e8ff] rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-certificate text-2xl text-[#9333ea]"></i>
                </div>
            </div>

            <!-- Bloc vide pour l'alignement -->
            <div class="hidden sm:block"></div>
        </div>
    </div>

    <!-- Ligne du bas : Tableau + Graphique -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Tableau des œuvres incomplètes (2/3 de la largeur) -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Liste des oeuvres sans cartel et certificat</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-sm border-b border-gray-100">
                            <th class="py-4 px-6 font-medium w-1/4">Oeuvre</th>
                            <th class="py-4 px-6 font-medium text-center w-1/2">Nom</th>
                            <th class="py-4 px-6 font-medium text-right w-1/4">Informations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incompleteArtworks as $artwork)
                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                <td class="py-3 px-6">
                                    <div class="w-16 h-16 rounded-md overflow-hidden bg-gray-200">
                                        @if($artwork->image_path)
                                            <img src="{{ asset('storage/' . $artwork->image_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="flex items-center justify-center w-full h-full"><i class="fa-regular fa-image text-gray-400"></i></div>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <h4 class="text-base font-bold text-gray-800">{{ $artwork->title }}</h4>
                                </td>
                                <td class="py-3 px-6 text-right space-y-1">
                                    @if(!$artwork->cartel)
                                        <span class="inline-block bg-[#fef9c3] text-[#a16207] px-3 py-1 rounded-full text-xs font-medium">Sans cartel</span>
                                    @endif
                                    <br>
                                    @if(!$artwork->certificate)
                                        <span class="inline-block bg-[#fee2e2] text-[#ef4444] px-3 py-1 rounded-full text-xs font-medium">Sans Certification</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-10 text-center text-gray-500">
                                    <i class="fa-solid fa-check-circle text-4xl text-green-400 mb-3"></i>
                                    <p>Toutes les œuvres ont un cartel et un certificat !</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Graphique en anneau (1/3 de la largeur) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
            <h3 class="text-lg font-bold text-gray-800 mb-6 text-center">Répartition</h3>

            <div class="relative flex-1 flex items-center justify-center min-h-[220px]">
                <canvas id="techniqueChart"></canvas>
                <div class="absolute text-center">
                    <p class="text-xs text-gray-500 font-medium leading-tight">Total d'oeuvre<br>enregistrés</p>
                </div>
            </div>

            <!-- Légende personnalisée -->
            <div class="grid grid-cols-2 gap-y-3 gap-x-4 mt-6">
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-[#2563eb]"></span>
                    <span class="text-sm text-gray-600">Peinture</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-[#d946ef]"></span>
                    <span class="text-sm text-gray-600">Sculpture</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-[#facc15]"></span>
                    <span class="text-sm text-gray-600">Photographie</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-[#f97316]"></span>
                    <span class="text-sm text-gray-600">Montage</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script pour générer le graphique avec les vraies données -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('techniqueChart').getContext('2d');
        const labels = @json($chartLabels);
        const data = @json($chartData);

        // Couleurs exactes de la maquette
        const backgroundColors = [
            '#2563eb', // Peinture (Bleu)
            '#d946ef', // Sculpture (Magenta)
            '#facc15', // Photographie (Jaune)
            '#f97316', // Montage (Orange)
            '#8b5cf6'  // Autre (Violet)
        ];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels.length > 0 ? labels : ['Aucune donnée'],
                datasets: [{
                    data: data.length > 0 ? data : [1],
                    backgroundColor: backgroundColors,
                    borderWidth: 0,
                    cutout: '80%' // Anneau plus fin comme sur la maquette
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endsection
