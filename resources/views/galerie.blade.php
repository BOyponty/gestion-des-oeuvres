@extends('layouts.admin')

@section('title', 'Gestion de galerie')

@section('content')
<div x-data="{
        isAddModalOpen: {{ $errors->any() && !request()->isMethod('put') ? 'true' : 'false' }},
        isEditModalOpen: false,
        editArtwork: {}
    }">

    <!-- Message de succès -->
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Affichage des erreurs de validation -->
    @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Barre d'outils -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <form action="{{ route('galerie') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <div class="flex w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un titre ou un artiste..." class="w-full sm:w-64 px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500">
                <button type="submit" class="bg-[#ef4444] text-white px-4 py-2 rounded-r-md hover:bg-red-600 transition">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>

        <button @click="isAddModalOpen = true" class="bg-gray-900 text-white px-5 py-2.5 rounded-md font-medium hover:bg-gray-800 transition flex items-center space-x-2 w-full md:w-auto justify-center">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Ajouter une Oeuvre</span>
        </button>
    </div>

    <!-- Onglets -->
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Total d'oeuvres ({{ $totalArtworks }})</h3>
        <div class="flex space-x-6 border-b border-gray-200">
            <a href="{{ route('galerie') }}" class="pb-2 font-medium {{ !request('status') ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-500 hover:text-gray-800' }}">Tous</a>
            <a href="{{ route('galerie', ['status' => 'disponible']) }}" class="pb-2 font-medium {{ request('status') == 'disponible' ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-500 hover:text-gray-800' }}">Disponible</a>
            <a href="{{ route('galerie', ['status' => 'vendue']) }}" class="pb-2 font-medium {{ request('status') == 'vendue' ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-500 hover:text-gray-800' }}">Vendue</a>
        </div>
    </div>

    <!-- Grille des œuvres -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($artworks as $artwork)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
                <div class="relative h-64 bg-gray-200">
                    @if($artwork->image_path)
                        <img src="{{ asset('storage/' . $artwork->image_path) }}" alt="{{ $artwork->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex items-center justify-center w-full h-full bg-gray-300 text-gray-500">
                            <i class="fa-regular fa-image text-4xl"></i>
                        </div>
                    @endif

                    @if($artwork->status === 'vendue')
                        <span class="absolute top-4 right-4 bg-red-100 text-red-600 px-3 py-1 rounded-md text-xs font-semibold">Vendue</span>
                    @endif
                </div>

                <div class="p-5">
                    <p class="text-xs font-semibold text-red-500 mb-1 uppercase tracking-wider">{{ $artwork->technique ?? 'Art' }}</p>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $artwork->title }}</h4>
                    <p class="text-sm text-gray-500 mb-3">{{ $artwork->artist_name }}</p>

                    <div class="grid grid-cols-3 gap-2 text-xs text-gray-500 mb-4 border-t pt-3">
                        <div>
                            <p class="text-gray-400">Dimensions</p>
                            <p class="font-medium text-gray-800">{{ $artwork->dimensions ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">Série</p>
                            <p class="font-medium text-gray-800">{{ $artwork->series ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">Année</p>
                            <p class="font-medium text-gray-800">{{ $artwork->year ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <a href="#" class="text-red-500 font-medium text-sm flex items-center hover:underline">
                            Voir les détails <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                        </a>

                        <!-- Menu d'actions -->
                        <div x-data="{ openAction: false }" class="relative">
                            <button @click="openAction = !openAction" @click.away="openAction = false" class="text-gray-400 hover:text-gray-800 p-1">
                                <i class="fa-solid fa-ellipsis"></i>
                            </button>

                            <!-- Dropdown -->
                            <div x-show="openAction" style="display: none;" x-transition class="absolute right-0 bottom-full mb-2 w-32 bg-white rounded-md shadow-lg border border-gray-100 z-10">
                                <button @click="
                                    isEditModalOpen = true;
                                    editArtwork = {{ json_encode($artwork) }};
                                    openAction = false;
                                " class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center">
                                    <i class="fa-solid fa-pen text-blue-500 mr-2"></i> Modifier
                                </button>

                                <form action="{{ route('galerie.destroy', $artwork->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette œuvre ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center">
                                        <i class="fa-solid fa-trash text-red-500 mr-2"></i> Supprimer
                                    </button>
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

    <!-- ========================================== -->
    <!-- MODALE : AJOUTER UNE OEUVRE -->
    <!-- ========================================== -->
    <div x-show="isAddModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="isAddModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="isAddModalOpen = false"></div>

        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="isAddModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-3xl">

                <div class="bg-white px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900" id="modal-title">Ajouter une oeuvre</h3>
                        <p class="text-sm text-gray-500">Renseigner toutes les informations pour enregistrer une oeuvre.</p>
                    </div>
                    <button @click="isAddModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <div class="bg-white px-6 py-4 max-h-[70vh] overflow-y-auto">
                    <form action="{{ route('galerie.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'oeuvre <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Artiste <span class="text-red-500">*</span></label>
                                <input type="text" name="artist_name" value="{{ old('artist_name') }}" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Année</label>
                                <input type="text" name="year" value="{{ old('year') }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Technique</label>
                                <select name="technique" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="">Sélectionner...</option>
                                    <option value="Peinture" {{ old('technique') == 'Peinture' ? 'selected' : '' }}>Peinture</option>
                                    <option value="Sculpture" {{ old('technique') == 'Sculpture' ? 'selected' : '' }}>Sculpture</option>
                                    <option value="Mixte" {{ old('technique') == 'Mixte' ? 'selected' : '' }}>Mixte</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dimensions</label>
                                <input type="text" name="dimensions" value="{{ old('dimensions') }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Photo de l'oeuvre</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 flex flex-col items-center justify-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Choisir ou glisser déposer un fichier</p>
                                <p class="text-xs text-gray-500 mt-1">Format accepté: JPEG, PNG, JPG (Max 2Mo)</p>
                                <input type="file" name="image" accept="image/jpeg, image/png, image/jpg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Série</label>
                                <input type="text" name="series" value="{{ old('series') }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Statut <span class="text-red-500">*</span></label>
                                <select name="status" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="disponible" {{ old('status') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                    <option value="vendue" {{ old('status') == 'vendue' ? 'selected' : '' }}>Vendue</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prix</label>
                                <input type="number" name="price" step="0.01" value="{{ old('price') }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date d'acquisition</label>
                                <input type="date" name="acquisition_date" value="{{ old('acquisition_date') }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 text-gray-600">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 pt-2">
                            <div class="flex items-start bg-gray-50 p-3 rounded-md border border-gray-200">
                                <input type="checkbox" name="create_cartel" class="mt-1 mr-2 rounded text-red-500 focus:ring-red-500">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Cartel</p>
                                    <p class="text-xs text-gray-500">Créer et attribuer un cartel à cette œuvre.</p>
                                </div>
                            </div>
                            <div class="flex items-start bg-gray-50 p-3 rounded-md border border-gray-200">
                                <input type="checkbox" name="create_certificate" class="mt-1 mr-2 rounded text-red-500 focus:ring-red-500">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Certification</p>
                                    <p class="text-xs text-gray-500">Joindre une certification à cette œuvre.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-6 py-4 flex justify-end -mx-6 -mb-4 mt-6 border-t border-gray-100">
                            <button type="submit" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-600 transition">
                                Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODALE : MODIFIER UNE OEUVRE -->
    <!-- ========================================== -->
    <div x-show="isEditModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="isEditModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="isEditModalOpen = false"></div>

        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="isEditModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-3xl">

                <div class="bg-white px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900" id="modal-title">Modifier l'oeuvre</h3>
                        <p class="text-sm text-gray-500">Mettez à jour les informations de l'oeuvre.</p>
                    </div>
                    <button @click="isEditModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <div class="bg-white px-6 py-4 max-h-[70vh] overflow-y-auto">
                    <form :action="'/galerie/' + editArtwork.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'oeuvre <span class="text-red-500">*</span></label>
                            <input type="text" name="title" x-model="editArtwork.title" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Artiste <span class="text-red-500">*</span></label>
                                <input type="text" name="artist_name" x-model="editArtwork.artist_name" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Année</label>
                                <input type="text" name="year" x-model="editArtwork.year" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Technique</label>
                                <select name="technique" x-model="editArtwork.technique" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="">Sélectionner...</option>
                                    <option value="Peinture">Peinture</option>
                                    <option value="Sculpture">Sculpture</option>
                                    <option value="Mixte">Mixte</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dimensions</label>
                                <input type="text" name="dimensions" x-model="editArtwork.dimensions" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Photo de l'oeuvre (Laisser vide pour conserver l'actuelle)</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 flex flex-col items-center justify-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Choisir une nouvelle image</p>
                                <input type="file" name="image" accept="image/jpeg, image/png, image/jpg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Série</label>
                                <input type="text" name="series" x-model="editArtwork.series" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Statut <span class="text-red-500">*</span></label>
                                <select name="status" x-model="editArtwork.status" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md text-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="disponible">Disponible</option>
                                    <option value="vendue">Vendue</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prix</label>
                                <input type="number" name="price" x-model="editArtwork.price" step="0.01" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date d'acquisition</label>
                                <input type="date" name="acquisition_date" x-model="editArtwork.acquisition_date" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 text-gray-600">
                            </div>
                        </div>

                        <div class="bg-gray-50 px-6 py-4 flex justify-end -mx-6 -mb-4 mt-6 border-t border-gray-100">
                            <button type="button" @click="isEditModalOpen = false" class="mr-3 px-6 py-2 rounded-md font-medium text-gray-600 hover:bg-gray-200 transition">
                                Annuler
                            </button>
                            <button type="submit" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-600 transition">
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
