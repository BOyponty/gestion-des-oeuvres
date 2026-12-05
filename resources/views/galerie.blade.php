@extends('layouts.admin')

@section('title', 'Gestion de galerie')

@section('content')
<div x-data="{
        isAddModalOpen: {{ $errors->any() ? 'true' : 'false' }},
        isEditModalOpen: false,
        editArtwork: {}
    }">

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Barre d'outils -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <form action="{{ route('galerie') }}" method="GET" class="flex w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher" class="w-full sm:w-64 px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500">
                <button type="submit" class="bg-[#ef4444] text-white px-4 py-2 rounded-r-md hover:bg-red-600 transition"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <select class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500"><option>Date d'ajout</option></select>
            <select class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500"><option>Auteur</option></select>
            <button class="bg-[#ef4444] text-white p-2.5 rounded-md hover:bg-red-600 transition flex items-center justify-center"><i class="fa-solid fa-arrow-down-short-wide"></i></button>
        </div>

        <button @click="isAddModalOpen = true" class="bg-gray-900 text-white px-5 py-2.5 rounded-md font-medium hover:bg-gray-800 transition flex items-center space-x-2 w-full md:w-auto justify-center">
            <i class="fa-solid fa-plus-circle"></i> <span>Ajouter une Oeuvre</span>
        </button>
    </div>

    <!-- Onglets -->
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Total d'oeuvres ({{ $totalArtworks }})</h3>
        <div class="flex space-x-6 border-b border-gray-200">
            <a href="{{ route('galerie') }}" class="pb-2 font-medium {{ !request('status') ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-500' }}">Tous</a>
            <a href="{{ route('galerie', ['status' => 'disponible']) }}" class="pb-2 font-medium {{ request('status') == 'disponible' ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-500' }}">Disponible</a>
            <a href="{{ route('galerie', ['status' => 'vendue']) }}" class="pb-2 font-medium {{ request('status') == 'vendue' ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-500' }}">Vendue</a>
        </div>
    </div>

    <!-- Grille -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($artworks as $artwork)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
                <div class="relative h-64 bg-gray-200">
                    @if($artwork->image_path)<img src="{{ asset('storage/' . $artwork->image_path) }}" class="w-full h-full object-cover">@else<div class="flex items-center justify-center w-full h-full bg-gray-300 text-gray-500"><i class="fa-regular fa-image text-4xl"></i></div>@endif
                    @if($artwork->status === 'vendue')<span class="absolute top-4 right-4 bg-red-100 text-red-600 px-3 py-1 rounded-md text-xs font-semibold">Vendue</span>@endif
                </div>
                <div class="p-5">
                    <p class="text-xs font-semibold text-red-500 mb-1 uppercase tracking-wider">{{ $artwork->technique ?? 'Art' }}</p>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $artwork->title }}</h4>
                    <p class="text-sm text-gray-500 mb-3">{{ $artwork->artist_name }}</p>
                    <div class="grid grid-cols-3 gap-2 text-xs text-gray-500 mb-4 border-t pt-3">
                        <div><p class="text-gray-400">Dimensions</p><p class="font-medium text-gray-800">{{ $artwork->dimensions ?? '-' }}</p></div>
                        <div><p class="text-gray-400">Série</p><p class="font-medium text-gray-800">{{ $artwork->series ?? '-' }}</p></div>
                        <div><p class="text-gray-400">Année</p><p class="font-medium text-gray-800">{{ $artwork->year ?? '-' }}</p></div>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <a href="#" class="text-red-500 font-medium text-sm flex items-center hover:underline">Voir les détails <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></a>
                        <div x-data="{ openAction: false }" class="relative">
                            <button @click="openAction = !openAction" @click.away="openAction = false" class="text-gray-400 hover:text-gray-800 p-1"><i class="fa-solid fa-ellipsis"></i></button>
                            <div x-show="openAction" style="display: none;" x-transition class="absolute right-0 bottom-full mb-2 w-32 bg-white rounded-md shadow-lg border border-gray-100 z-10">
                                <button @click="isEditModalOpen = true; editArtwork = {{ json_encode($artwork) }}; openAction = false;" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center"><i class="fa-solid fa-pen text-blue-500 mr-2"></i> Modifier</button>
                                <form action="{{ route('galerie.destroy', $artwork->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette œuvre ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center"><i class="fa-solid fa-trash text-red-500 mr-2"></i> Supprimer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white p-10 rounded-xl text-center border border-dashed border-gray-300">
                <i class="fa-regular fa-image text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 font-medium">Aucune œuvre trouvée.</p>
            </div>
        @endforelse
    </div>

    <!-- MODALE : AJOUTER UNE OEUVRE (Fidèle à la maquette) -->
    <div x-show="isAddModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="isAddModalOpen" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="isAddModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isAddModalOpen" x-transition class="relative bg-white rounded-lg shadow-xl w-full max-w-4xl">

                <!-- Header -->
                <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Ajouter une oeuvre</h3>
                        <p class="text-sm text-gray-500">Renseigner toutes les informations pour enregistrer une oeuvre.</p>
                    </div>
                    <button @click="isAddModalOpen = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>

                <!-- Body -->
                <div class="px-8 py-6 max-h-[75vh] overflow-y-auto">
                    <form action="{{ route('galerie.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Nom de l'œuvre (pleine largeur) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom de l'oeuvre</label>
                            <input type="text" name="title" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>

                        <!-- Artiste / Année -->
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Artiste</label>
                                <input type="text" name="artist_name" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Année</label>
                                <input type="text" name="year" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                        </div>

                        <!-- Technique / Dimensions -->
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Technique</label>
                                <select name="technique" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                                    <option value="">Sélectionner...</option>
                                    <option value="Peinture">Peinture</option>
                                    <option value="Sculpture">Sculpture</option>
                                    <option value="Mixte">Mixte</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dimensions</label>
                                <input type="text" name="dimensions" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                        </div>

                        <!-- Drag & Drop -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Photo de l'oeuvre</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-10 flex flex-col items-center justify-center bg-gray-50 relative hover:bg-gray-100 transition">
                                <i class="fa-regular fa-file-image text-4xl text-gray-400 mb-3"></i>
                                <p class="text-sm font-medium text-gray-700">Choisir ou glisser déposer un fichier</p>
                                <p class="text-xs text-gray-500 mt-1">Format accepté: JPEG, PNG, JPG uniquement</p>
                                <input type="file" name="image" accept="image/jpeg, image/png, image/jpg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            </div>
                        </div>

                        <!-- Série / Statut -->
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Série</label>
                                <input type="text" name="series" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                                <select name="status" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                                    <option value="disponible">Disponible</option>
                                    <option value="vendue">Vendue</option>
                                </select>
                            </div>
                        </div>

                        <!-- Prix / Date d'acquisition -->
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Prix</label>
                                <input type="number" name="price" step="0.01" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date d'acquisition</label>
                                <input type="date" name="acquisition_date" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                        </div>

                        <!-- Options Cartel / Certificat -->
                        <div class="grid grid-cols-2 gap-6 pt-2">
                            <div class="flex items-start p-4 rounded-md border border-gray-200 bg-gray-50">
                                <input type="checkbox" name="create_cartel" id="create_cartel" class="mt-1 mr-3 w-4 h-4 rounded border-gray-300 text-red-500 focus:ring-red-500">
                                <div>
                                    <label for="create_cartel" class="text-sm font-medium text-gray-700 cursor-pointer">Cartel</label>
                                    <p class="text-xs text-gray-500 mt-1">Créer et attribuer un cartel à cette œuvre.</p>
                                </div>
                            </div>
                            <div class="flex items-start p-4 rounded-md border border-gray-200 bg-gray-50">
                                <input type="checkbox" name="create_certificate" id="create_certificate" class="mt-1 mr-3 w-4 h-4 rounded border-gray-300 text-red-500 focus:ring-red-500">
                                <div>
                                    <label for="create_certificate" class="text-sm font-medium text-gray-700 cursor-pointer">Certification</label>
                                    <p class="text-xs text-gray-500 mt-1">Joindre une certification à cette œuvre.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Footer (Bouton) -->
                        <div class="flex justify-end pt-6 border-t border-gray-100">
                            <button type="submit" class="bg-[#ef4444] text-white px-8 py-3 rounded-md font-medium hover:bg-red-600 transition">
                                Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODALE : MODIFIER UNE OEUVRE (Inchangée mais avec la nouvelle structure) -->
    <div x-show="isEditModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="isEditModalOpen" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="isEditModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isEditModalOpen" x-transition class="relative bg-white rounded-lg shadow-xl w-full max-w-4xl">
                <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Modifier l'oeuvre</h3>
                    <button @click="isEditModalOpen = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="px-8 py-6 max-h-[75vh] overflow-y-auto">
                    <form :action="'/galerie/' + editArtwork.id" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom de l'oeuvre</label>
                            <input type="text" name="title" x-model="editArtwork.title" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Artiste</label>
                                <input type="text" name="artist_name" x-model="editArtwork.artist_name" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Année</label>
                                <input type="text" name="year" x-model="editArtwork.year" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Technique</label>
                                <select name="technique" x-model="editArtwork.technique" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                                    <option value="">Sélectionner...</option>
                                    <option value="Peinture">Peinture</option>
                                    <option value="Sculpture">Sculpture</option>
                                    <option value="Mixte">Mixte</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dimensions</label>
                                <input type="text" name="dimensions" x-model="editArtwork.dimensions" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nouvelle photo (Optionnel)</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-10 flex flex-col items-center justify-center bg-gray-50 relative hover:bg-gray-100 transition">
                                <i class="fa-regular fa-file-image text-4xl text-gray-400 mb-3"></i>
                                <p class="text-sm font-medium text-gray-700">Choisir une nouvelle image</p>
                                <input type="file" name="image" accept="image/jpeg, image/png, image/jpg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Série</label>
                                <input type="text" name="series" x-model="editArtwork.series" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                                <select name="status" x-model="editArtwork.status" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                                    <option value="disponible">Disponible</option>
                                    <option value="vendue">Vendue</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Prix</label>
                                <input type="number" name="price" x-model="editArtwork.price" step="0.01" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date d'acquisition</label>
                                <input type="date" name="acquisition_date" x-model="editArtwork.acquisition_date" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-md">
                            </div>
                        </div>
                        <div class="flex justify-end pt-6 border-t border-gray-100">
                            <button type="button" @click="isEditModalOpen = false" class="mr-4 px-6 py-2.5 rounded-md text-gray-600 hover:bg-gray-100">Annuler</button>
                            <button type="submit" class="bg-[#ef4444] text-white px-8 py-2.5 rounded-md font-medium hover:bg-red-600">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection  
