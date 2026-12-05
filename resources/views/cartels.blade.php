@extends('layouts.admin')

@section('title', 'Gestion des cartels')

@section('content')
<div x-data="{
        isCreateModalOpen: {{ $errors->any() ? 'true' : 'false' }},
        isDetailModalOpen: false,
        isEditModalOpen: false,
        selectedCartel: {},
        editCartel: {},
        selectedCartels: [],
        selectAll: false
    }">

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">{{ session('error') }}</div>
    @endif

    <!-- Barre d'outils -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <form action="{{ route('cartels') }}" method="GET" class="w-full md:w-auto flex-1">
            <div class="flex w-full">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un auteur ou une oeuvre..." class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500">
                <button type="submit" class="bg-[#ef4444] text-white px-6 py-2 rounded-r-md font-medium hover:bg-red-600 transition">Rechercher</button>
            </div>
        </form>

        <button @click="isCreateModalOpen = true" class="bg-gray-900 text-white px-5 py-2.5 rounded-md font-medium hover:bg-gray-800 transition flex items-center space-x-2 w-full md:w-auto justify-center">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Créer un cartel</span>
        </button>
    </div>

    <!-- En-tête de la liste -->
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Total des cartels ({{ $totalCartels }})</h3>
        <div class="flex space-x-3">
            <!-- Téléchargement groupé -->
            <form action="{{ route('cartels.downloadSelection') }}" method="POST">
                @csrf
                <template x-for="id in selectedCartels" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="submit" :disabled="selectedCartels.length === 0"
                        class="bg-green-500 text-white px-4 py-2 rounded-md font-medium hover:bg-green-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Télécharger la sélection (<span x-text="selectedCartels.length"></span>)
                </button>
            </form>

            <!-- GÉNÉRATION GROUPÉE (Mis à jour) -->
            <form action="{{ route('cartels.generateSelection') }}" method="POST">
                @csrf
                <template x-for="id in selectedCartels" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="submit" :disabled="selectedCartels.length === 0"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md font-medium hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Générer la sélection
                </button>
            </form>
        </div>
    </div>

    <!-- Tableau des cartels -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-500 text-sm border-b border-gray-200">
                    <th class="py-4 px-6 w-12">
                        <input type="checkbox"
                               x-model="selectAll"
                               @change="selectAll ? selectedCartels = {{ $cartels->pluck('id') }} : selectedCartels = []"
                               class="rounded text-red-500 focus:ring-red-500">
                    </th>
                    <th class="py-4 px-4 font-medium">Oeuvre</th>
                    <th class="py-4 px-4 font-medium">Informations</th>
                    <th class="py-4 px-4 font-medium">Dimensions</th>
                    <th class="py-4 px-4 font-medium">Série</th>
                    <th class="py-4 px-4 font-medium text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cartels as $cartel)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-4 px-6">
                            <input type="checkbox"
                                   value="{{ $cartel->id }}"
                                   x-model="selectedCartels"
                                   class="rounded text-red-500 focus:ring-red-500">
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-4">
                                @if($cartel->artwork->image_path)
                                    <img src="{{ asset('storage/' . $cartel->artwork->image_path) }}" class="w-16 h-16 rounded-md object-cover">
                                @else
                                    <div class="w-16 h-16 rounded-md bg-gray-200 flex items-center justify-center"><i class="fa-regular fa-image text-gray-400"></i></div>
                                @endif
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $cartel->artwork->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ $cartel->artwork->artist_name }}</p>
                                    <p class="text-xs text-gray-400">{{ $cartel->artwork->technique }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            @if($cartel->status === 'généré')
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-md text-xs font-semibold">Générer</span>
                            @else
                                <span class="bg-red-50 text-red-500 px-3 py-1 rounded-md text-xs font-semibold">Non généré</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $cartel->artwork->dimensions ?? '-' }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700 italic">{{ $cartel->artwork->series ?? '-' }} , {{ $cartel->artwork->year }}</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center space-x-2">
                                <button @click="isDetailModalOpen = true; selectedCartel = {{ json_encode($cartel) }};" class="p-2 bg-purple-50 text-purple-500 rounded hover:bg-purple-100 transition"><i class="fa-solid fa-eye"></i></button>
                                <a href="{{ route('cartels.pdf', $cartel->id) }}" class="p-2 bg-yellow-50 text-yellow-500 rounded hover:bg-yellow-100 transition"><i class="fa-solid fa-download"></i></a>
                                <button @click="isEditModalOpen = true; editCartel = {{ json_encode($cartel) }};" class="p-2 bg-blue-50 text-blue-500 rounded hover:bg-blue-100 transition"><i class="fa-solid fa-pen-to-square"></i></button>
                                <form action="{{ route('cartels.destroy', $cartel->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce cartel ?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-red-50 text-red-500 rounded hover:bg-red-100 transition"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-gray-500">
                            <i class="fa-solid fa-tag text-4xl text-gray-300 mb-3"></i>
                            <p>Aucun cartel trouvé.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODALE 1 : ASSOCIER UN CARTEL -->
    <div x-show="isCreateModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="isCreateModalOpen" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="isCreateModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isCreateModalOpen" x-transition class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Associer un cartel à l'oeuvre</h3>
                        <p class="text-sm text-gray-500">Choisissez l'oeuvre appropriée pour lui attribuer un cartel.</p>
                    </div>
                    <button @click="isCreateModalOpen = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="px-6 py-6">
                    <form action="{{ route('cartels.store') }}" method="POST">
                        @csrf
                        <div class="flex items-end gap-4 mb-8">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Recherchez l'oeuvre</label>
                                <select name="artwork_id" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="">Recherche...</option>
                                    @foreach($artworksWithoutCartel as $artwork)
                                        <option value="{{ $artwork->id }}">{{ $artwork->title }} - {{ $artwork->artist_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-600 transition">Associer</button>
                        </div>
                    </form>
                    <!-- Aperçu du cartel -->
                    <div class="border border-gray-300 rounded-md p-10 text-center bg-white shadow-sm max-w-md mx-auto">
                        <h2 class="font-serif text-3xl font-bold text-gray-900 mb-3 tracking-wide">Extravagance 3</h2>
                        <p class="text-gray-800 text-lg font-medium mb-2">45,5cm X 45,5cm</p>
                        <p class="text-gray-700 text-base">Technique : mixte (acrylique sur toile, pigments naturels)</p>
                        <p class="text-gray-800 italic text-lg mt-2">L'habit fait le moine, 2026</p>
                        <p class="text-gray-900 font-medium text-lg mt-2">Charbel Coffi</p>
                        <div class="mt-8 flex flex-col items-center">
                            <p class="text-[9px] text-gray-400 uppercase tracking-widest mb-1">Les Ateliers</p>
                            <h3 class="font-serif italic text-4xl text-gray-800 pr-4" style="font-family: 'Brush Script MT', cursive;">Coffi</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white px-6 py-4 flex justify-between border-t rounded-b-lg">
                    <button disabled class="bg-gray-400 text-white px-8 py-2 rounded-md font-medium cursor-not-allowed">Imprimer</button>
                    <button disabled class="bg-gray-400 text-white px-8 py-2 rounded-md font-medium cursor-not-allowed">Télécharger</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODALE 2 : DÉTAIL DU CARTEL -->
    <div x-show="isDetailModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="isDetailModalOpen" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="isDetailModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isDetailModalOpen" x-transition class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Détail sur le cartel de l'oeuvre</h3>
                        <p class="text-gray-900 font-medium" x-text="selectedCartel.artwork ? selectedCartel.artwork.title : ''"></p>
                    </div>
                    <button @click="isDetailModalOpen = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="px-6 py-6">
                    <div class="border border-gray-300 rounded-md p-10 text-center bg-white shadow-sm max-w-md mx-auto">
                        <h2 class="font-serif text-3xl font-bold text-gray-900 mb-3 tracking-wide" x-text="selectedCartel.artwork ? selectedCartel.artwork.title : ''"></h2>
                        <p class="text-gray-800 text-lg font-medium mb-2" x-text="selectedCartel.artwork ? selectedCartel.artwork.dimensions : ''"></p>
                        <p class="text-gray-700 text-base">Technique : <span x-text="selectedCartel.artwork ? selectedCartel.artwork.technique : ''"></span></p>
                        <p class="text-gray-800 italic text-lg mt-2" x-text="selectedCartel.artwork ? selectedCartel.artwork.series + ', ' + selectedCartel.artwork.year : ''"></p>
                        <p class="text-gray-900 font-medium text-lg mt-2" x-text="selectedCartel.artwork ? selectedCartel.artwork.artist_name : ''"></p>
                        <div class="mt-8 flex flex-col items-center">
                            <p class="text-[9px] text-gray-400 uppercase tracking-widest mb-1">Les Ateliers</p>
                            <h3 class="font-serif italic text-4xl text-gray-800 pr-4" style="font-family: 'Brush Script MT', cursive;">Coffi</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white px-6 py-4 flex justify-between border-t rounded-b-lg">
                    <a :href="'/cartels/' + selectedCartel.id + '/pdf'" target="_blank" class="bg-blue-600 text-white px-6 py-2 rounded-md font-medium hover:bg-blue-700 transition">Imprimer</a>
                    <a :href="'/cartels/' + selectedCartel.id + '/pdf'" class="bg-orange-500 text-white px-6 py-2 rounded-md font-medium hover:bg-orange-600 transition">Télécharger</a>
                    <form :action="'/cartels/' + selectedCartel.id" method="POST" onsubmit="return confirm('Supprimer ce cartel ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-md font-medium hover:bg-red-600 transition">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODALE 3 : MODIFIER LE STATUT -->
    <div x-show="isEditModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="isEditModalOpen" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="isEditModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isEditModalOpen" x-transition class="relative bg-white rounded-lg shadow-xl w-full max-w-md">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Modifier le statut du cartel</h3>
                    <button @click="isEditModalOpen = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="px-6 py-6">
                    <form :action="'/cartels/' + editCartel.id" method="POST">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Statut du cartel</label>
                            <select name="status" x-model="editCartel.status" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                                <option value="non_généré">Non généré</option>
                                <option value="généré">Généré</option>
                            </select>
                        </div>
                        <div class="flex justify-end pt-6">
                            <button type="button" @click="isEditModalOpen = false" class="mr-3 px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-md">Annuler</button>
                            <button type="submit" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-600">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
