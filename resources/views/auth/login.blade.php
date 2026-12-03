@extends('layouts.admin')

@section('title', 'Gestion de galerie')

@section('content')
<div x-data="{ isAddModalOpen: false }">

    <!-- Barre d'outils (Recherche, Filtres, Bouton Ajouter) -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">

        <!-- Recherche & Filtres -->
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <!-- Recherche -->
            <div class="flex w-full sm:w-auto">
                <input type="text" placeholder="Rechercher" class="w-full sm:w-64 px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500">
                <button class="bg-[#ef4444] text-white px-4 py-2 rounded-r-md hover:bg-red-600 transition">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>

            <!-- Filtre Date -->
            <select class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                <option>Date d'ajout</option>
                <option>Plus récent</option>
                <option>Plus ancien</option>
            </select>

            <!-- Filtre Auteur -->
            <select class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                <option>Auteur</option>
                <option>KARL Coffi</option>
            </select>

            <!-- Bouton Trier -->
            <button class="bg-[#ef4444] text-white p-2.5 rounded-md hover:bg-red-600 transition flex items-center justify-center">
                <i class="fa-solid fa-arrow-down-short-wide"></i>
            </button>
        </div>

        <!-- Bouton Ajouter une œuvre -->
        <button @click="isAddModalOpen = true" class="bg-gray-900 text-white px-5 py-2.5 rounded-md font-medium hover:bg-gray-800 transition flex items-center space-x-2 w-full md:w-auto justify-center">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Ajouter une Oeuvre</span>
        </button>
    </div>

    <!-- En-tête de la liste et Onglets -->
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Total d'oeuvres (23)</h3>

        <div class="flex space-x-6 border-b border-gray-200">
            <button class="text-red-500 border-b-2 border-red-500 pb-2 font-medium">Tous</button>
            <button class="text-gray-500 hover:text-gray-800 pb-2 font-medium">Disponible</button>
            <button class="text-gray-500 hover:text-gray-800 pb-2 font-medium">Vendue</button>
        </div>
    </div>

    <!-- Grille des œuvres (Cartes) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Carte 1 (Vendue) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
            <div class="relative h-64 bg-gray-200">
                <!-- Image factice pour l'instant -->
                <img src="https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Oeuvre" class="w-full h-full object-cover">
                <span class="absolute top-4 right-4 bg-red-100 text-red-600 px-3 py-1 rounded-md text-xs font-semibold">Vendue</span>
            </div>
            <div class="p-5">
                <p class="text-xs font-semibold text-red-500 mb-1 uppercase tracking-wider">Peinture</p>
                <h4 class="text-lg font-bold text-gray-900 mb-1">Oeuvre abstraite figure émotionnelle</h4>
                <p class="text-sm text-gray-500 mb-3">KARL Coffi</p>
                <p class="text-sm text-gray-600 line-clamp-2 mb-4">Gorem ipsum dolor sit amet, consectetur adipiscing elit. Gorem ipsum dolor sit amet...</p>

                <!-- Métadonnées (Dimensions, Série, Année) -->
                <div class="grid grid-cols-3 gap-2 text-xs text-gray-500 mb-4 border-t pt-3">
                    <div>
                        <p class="text-gray-400">Dimensions</p>
                        <p class="font-medium text-gray-800">162x100</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Série</p>
                        <p class="font-medium text-gray-800">Ab-34</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Année</p>
                        <p class="font-medium text-gray-800">14-02-2026</p>
                    </div>
                </div>

                <!-- Actions de la carte -->
                <div class="flex items-center justify-between mt-4">
                    <a href="#" class="text-red-500 font-medium text-sm flex items-center hover:underline">
                        Voir les détails <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                    </a>
                    <button class="text-gray-400 hover:text-gray-800">
                        <i class="fa-solid fa-ellipsis"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Carte 2 (Disponible) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
            <div class="relative h-64 bg-gray-200">
                <img src="https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Oeuvre" class="w-full h-full object-cover">
            </div>
            <div class="p-5">
                <p class="text-xs font-semibold text-red-500 mb-1 uppercase tracking-wider">Peinture</p>
                <h4 class="text-lg font-bold text-gray-900 mb-1">Introspection 1</h4>
                <p class="text-sm text-gray-500 mb-3">KARL Coffi</p>
                <p class="text-sm text-gray-600 line-clamp-2 mb-4">Mixte (acrylique sur toile, pigments naturels). Les moments de la vie.</p>

                <div class="grid grid-cols-3 gap-2 text-xs text-gray-500 mb-4 border-t pt-3">
                    <div>
                        <p class="text-gray-400">Dimensions</p>
                        <p class="font-medium text-gray-800">100x100</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Série</p>
                        <p class="font-medium text-gray-800">Les moments</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Année</p>
                        <p class="font-medium text-gray-800">2026</p>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-4">
                    <a href="#" class="text-red-500 font-medium text-sm flex items-center hover:underline">
                        Voir les détails <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                    </a>
                    <button class="text-gray-400 hover:text-gray-800">
                        <i class="fa-solid fa-ellipsis"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Carte 3 (Vendue) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
            <div class="relative h-64 bg-gray-200">
                <img src="https://images.unsplash.com/photo-1561839561-b13bcfe95249?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Oeuvre" class="w-full h-full object-cover">
                <span class="absolute top-4 right-4 bg-red-100 text-red-600 px-3 py-1 rounded-md text-xs font-semibold">Vendue</span>
            </div>
            <div class="p-5">
                <p class="text-xs font-semibold text-red-500 mb-1 uppercase tracking-wider">Peinture</p>
                <h4 class="text-lg font-bold text-gray-900 mb-1">Extravagance 3</h4>
                <p class="text-sm text-gray-500 mb-3">Charbel Coffi</p>
                <p class="text-sm text-gray-600 line-clamp-2 mb-4">L'habit fait le moine. Mixte (acrylique sur toile, pigments naturels).</p>

                <div class="grid grid-cols-3 gap-2 text-xs text-gray-500 mb-4 border-t pt-3">
                    <div>
                        <p class="text-gray-400">Dimensions</p>
                        <p class="font-medium text-gray-800">45,5x45,5</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Série</p>
                        <p class="font-medium text-gray-800">L'habit</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Année</p>
                        <p class="font-medium text-gray-800">2026</p>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-4">
                    <a href="#" class="text-red-500 font-medium text-sm flex items-center hover:underline">
                        Voir les détails <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                    </a>
                    <button class="text-gray-400 hover:text-gray-800">
                        <i class="fa-solid fa-ellipsis"></i>
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- ========================================== -->
    <!-- MODALE : AJOUTER UNE OEUVRE (Alpine.js) -->
    <!-- ========================================== -->
    <div x-show="isAddModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">

        <!-- Fond sombre -->
        <div x-show="isAddModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="isAddModalOpen = false"></div>

        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Contenu de la modale -->
            <div x-show="isAddModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-3xl">

                <!-- Header Modale -->
                <div class="bg-white px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900" id="modal-title">Ajouter une oeuvre</h3>
                        <p class="text-sm text-gray-500">Renseigner toutes les informations pour enregistrer une oeuvre.</p>
                    </div>
                    <button @click="isAddModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <!-- Corps du formulaire -->
                <div class="bg-white px-6 py-4 max-h-[70vh] overflow-y-auto">
                    <form class="space-y-4">
                        <!-- Nom de l'œuvre -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'oeuvre</label>
                            <input type="text" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Artiste -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Artiste</label>
                                <input type="text" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <!-- Année -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Année</label>
                                <input type="text" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <!-- Technique -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Technique</label>
                                <select class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="">Sélectionner...</option>
                                    <option>Peinture</option>
                                    <option>Sculpture</option>
                                    <option>Mixte</option>
                                </select>
                            </div>
                            <!-- Dimensions -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dimensions</label>
                                <input type="text" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                        </div>

                        <!-- Drag & Drop Photo -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Photo de l'oeuvre</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 flex flex-col items-center justify-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Choisir ou glisser déposer un fichier</p>
                                <p class="text-xs text-gray-500 mt-1">Format accepté: JPEG, PNG, JPG uniquement</p>
                                <input type="file" class="hidden">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Série -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Série</label>
                                <input type="text" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <!-- Statut -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                                <select class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option>Disponible</option>
                                    <option>Vendue</option>
                                </select>
                            </div>
                            <!-- Prix -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prix</label>
                                <input type="number" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <!-- Date d'acquisition -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date d'acquisition</label>
                                <input type="date" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 text-gray-600">
                            </div>
                        </div>

                        <!-- Options Cartel et Certificat -->
                        <div class="grid grid-cols-2 gap-4 pt-2">
                            <div class="flex items-start bg-gray-50 p-3 rounded-md border border-gray-200">
                                <input type="checkbox" class="mt-1 mr-2 rounded text-red-500 focus:ring-red-500">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Cartel</p>
                                    <p class="text-xs text-gray-500">Créer et attribuer un cartel à cette œuvre.</p>
                                </div>
                            </div>
                            <div class="flex items-start bg-gray-50 p-3 rounded-md border border-gray-200">
                                <input type="checkbox" class="mt-1 mr-2 rounded text-red-500 focus:ring-red-500">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Certification</p>
                                    <p class="text-xs text-gray-500">Joindre une certification à cette œuvre.</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Footer Modale (Bouton Enregistrer) -->
                <div class="bg-gray-50 px-6 py-4 flex justify-end">
                    <button @click="isAddModalOpen = false" type="button" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-600 transition">
                        Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
