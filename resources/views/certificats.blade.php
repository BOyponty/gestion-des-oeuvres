@extends('layouts.admin')

@section('title', 'Gestion des certificats')

@section('content')
<div x-data="{
        isCreateModalOpen: {{ $errors->any() ? 'true' : 'false' }},
        isDetailModalOpen: false,
        isEditModalOpen: false,
        selectedCertificate: {},
        editCertificate: {},
        selectedCertificates: [],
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
        <form action="{{ route('certificats') }}" method="GET" class="w-full md:w-auto flex-1">
            <div class="flex w-full">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un auteur ou une oeuvre..." class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500">
                <button type="submit" class="bg-[#ef4444] text-white px-6 py-2 rounded-r-md font-medium hover:bg-red-600 transition">Rechercher</button>
            </div>
        </form>

        <button @click="isCreateModalOpen = true" class="bg-gray-900 text-white px-5 py-2.5 rounded-md font-medium hover:bg-gray-800 transition flex items-center space-x-2 w-full md:w-auto justify-center">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Créer un certificat</span>
        </button>
    </div>

    <!-- En-tête de la liste -->
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Total des certificats ({{ $totalCertificates }})</h3>
        <div class="flex space-x-3">
            <!-- Téléchargement groupé -->
            <form action="{{ route('certificats.downloadSelection') }}" method="POST">
                @csrf
                <template x-for="id in selectedCertificates" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="submit" :disabled="selectedCertificates.length === 0"
                        class="bg-green-500 text-white px-4 py-2 rounded-md font-medium hover:bg-green-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Télécharger la sélection (<span x-text="selectedCertificates.length"></span>)
                </button>
            </form>

            <!-- GÉNÉRATION GROUPÉE (Mis à jour) -->
            <form action="{{ route('certificats.generateSelection') }}" method="POST">
                @csrf
                <template x-for="id in selectedCertificates" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="submit" :disabled="selectedCertificates.length === 0"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md font-medium hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Générer la sélection
                </button>
            </form>
        </div>
    </div>

    <!-- Tableau des certificats -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-500 text-sm border-b border-gray-200">
                    <th class="py-4 px-6 w-12">
                        <input type="checkbox"
                               x-model="selectAll"
                               @change="selectAll ? selectedCertificates = {{ $certificates->pluck('id') }} : selectedCertificates = []"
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
                @forelse($certificates as $certificate)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-4 px-6">
                            <input type="checkbox"
                                   value="{{ $certificate->id }}"
                                   x-model="selectedCertificates"
                                   class="rounded text-red-500 focus:ring-red-500">
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-4">
                                @if($certificate->artwork->image_path)
                                    <img src="{{ asset('storage/' . $certificate->artwork->image_path) }}" class="w-16 h-16 rounded-md object-cover">
                                @else
                                    <div class="w-16 h-16 rounded-md bg-gray-200 flex items-center justify-center"><i class="fa-regular fa-image text-gray-400"></i></div>
                                @endif
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $certificate->artwork->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ $certificate->artwork->artist_name }}</p>
                                    <p class="text-xs text-gray-400">{{ $certificate->artwork->technique }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            @if($certificate->status === 'généré')
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-md text-xs font-semibold">Générer</span>
                            @else
                                <span class="bg-red-50 text-red-500 px-3 py-1 rounded-md text-xs font-semibold">Non généré</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-700">{{ $certificate->artwork->dimensions ?? '-' }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700 italic">{{ $certificate->artwork->series ?? '-' }} , {{ $certificate->artwork->year }}</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center space-x-2">
                                <button @click="isDetailModalOpen = true; selectedCertificate = {{ json_encode($certificate) }};" class="p-2 bg-purple-50 text-purple-500 rounded hover:bg-purple-100 transition"><i class="fa-solid fa-eye"></i></button>
                                <a href="{{ route('certificats.pdf', $certificate->id) }}" class="p-2 bg-yellow-50 text-yellow-500 rounded hover:bg-yellow-100 transition"><i class="fa-solid fa-download"></i></a>
                                <button @click="isEditModalOpen = true; editCertificate = {{ json_encode($certificate) }};" class="p-2 bg-blue-50 text-blue-500 rounded hover:bg-blue-100 transition"><i class="fa-solid fa-pen-to-square"></i></button>
                                <form action="{{ route('certificats.destroy', $certificate->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce certificat ?');" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 bg-red-50 text-red-500 rounded hover:bg-red-100 transition"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-gray-500">
                            <i class="fa-solid fa-certificate text-4xl text-gray-300 mb-3"></i>
                            <p>Aucun certificat trouvé.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODALE 1 : ASSOCIER UN CERTIFICAT -->
    <div x-show="isCreateModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="isCreateModalOpen" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="isCreateModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isCreateModalOpen" x-transition class="relative bg-white rounded-lg shadow-xl w-full max-w-3xl">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Associer un certificat à l'oeuvre</h3>
                        <p class="text-sm text-gray-500">Choisissez l'oeuvre appropriée pour lui attribuer un certificat.</p>
                    </div>
                    <button @click="isCreateModalOpen = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="px-6 py-6 bg-gray-50">
                    <form action="{{ route('certificats.store') }}" method="POST">
                        @csrf
                        <div class="flex items-end gap-4 mb-8">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Recherchez l'oeuvre</label>
                                <select name="artwork_id" required class="w-full px-4 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="">Recherche...</option>
                                    @foreach($artworksWithoutCertificate as $artwork)
                                        <option value="{{ $artwork->id }}">{{ $artwork->title }} - {{ $artwork->artist_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-600 transition">Associer</button>
                        </div>
                    </form>
                    <!-- Aperçu statique -->
                    <div class="mx-auto max-w-xl bg-[#F8F8F4] border-[6px] border-double border-[#C5A059] p-8 text-center shadow-lg opacity-70">
                        <h1 class="text-4xl font-serif text-[#333] tracking-widest mb-1">CERTIFICATE</h1>
                        <h2 class="text-2xl text-[#C5A059] mb-2" style="font-family: 'Brush Script MT', cursive;">of Authenticity</h2>
                        <p class="text-[9px] font-bold tracking-widest text-gray-600 uppercase mb-4">Of Original Artwork</p>
                        <p class="text-center text-sm text-gray-500 italic mt-10">L'aperçu complet s'affichera après l'association.</p>
                    </div>
                </div>
                <div class="bg-white px-6 py-4 flex justify-between border-t rounded-b-lg">
                    <button disabled class="bg-gray-400 text-white px-8 py-2 rounded-md font-medium cursor-not-allowed">Imprimer</button>
                    <button disabled class="bg-gray-400 text-white px-8 py-2 rounded-md font-medium cursor-not-allowed">Télécharger</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODALE 2 : DÉTAIL DU CERTIFICAT -->
    <div x-show="isDetailModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="isDetailModalOpen" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="isDetailModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isDetailModalOpen" x-transition class="relative bg-white rounded-lg shadow-xl w-full max-w-3xl">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Détail sur le certificat</h3>
                        <p class="text-gray-900 font-medium" x-text="selectedCertificate.artwork ? selectedCertificate.artwork.title : ''"></p>
                    </div>
                    <button @click="isDetailModalOpen = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="px-6 py-6 bg-gray-50">
                    <div class="mx-auto max-w-2xl bg-[#F8F8F4] border-[4px] border-double border-[#C5A059] p-8 shadow-md relative">
                        <div class="text-center mb-6">
                            <h1 class="text-5xl font-serif text-[#2d3748] tracking-widest leading-tight">CERTIFICATE</h1>
                            <h2 class="text-4xl text-[#C5A059] -mt-2 mb-2" style="font-family: 'Brush Script MT', cursive;">of Authenticity</h2>
                            <p class="text-[10px] font-bold tracking-[0.2em] text-gray-800 uppercase">Of Original Artwork</p>
                        </div>
                        <p class="text-[10px] text-center text-gray-600 italic mb-8 px-10 leading-relaxed">This certificate confirms that the artwork identified in this document is a genuine and unique creation. It bears the artist's hand-signed signature. The artist retains complete control over the copyright and reproduction rights of the piece.</p>
                        <div class="flex items-start gap-6 px-4 mb-10">
                            <div class="w-40 flex-shrink-0">
                                <div class="aspect-square bg-gray-300 border border-gray-400 flex items-center justify-center overflow-hidden">
                                    <img :src="selectedCertificate.artwork && selectedCertificate.artwork.image_path ? '/storage/' + selectedCertificate.artwork.image_path : 'https://via.placeholder.com/300'" class="w-full h-full object-cover">
                                </div>
                            </div>
                            <div class="flex-1 space-y-3 mt-1">
                                <div class="flex items-end"><span class="w-36 text-[9px] font-bold text-gray-500 uppercase tracking-wider">Title of Artwork</span><span class="flex-1 border-b border-gray-400 pb-0.5 text-xs font-bold text-gray-900" x-text="selectedCertificate.artwork ? selectedCertificate.artwork.title : ''"></span></div>
                                <div class="flex items-end"><span class="w-36 text-[9px] font-bold text-gray-500 uppercase tracking-wider">Artist Name</span><span class="flex-1 border-b border-gray-400 pb-0.5 text-xs font-bold text-gray-900" x-text="selectedCertificate.artwork ? selectedCertificate.artwork.artist_name : ''"></span></div>
                                <div class="flex items-end"><span class="w-36 text-[9px] font-bold text-gray-500 uppercase tracking-wider">Year of Completion</span><span class="flex-1 border-b border-gray-400 pb-0.5 text-xs font-bold text-gray-900" x-text="selectedCertificate.artwork ? selectedCertificate.artwork.year : ''"></span></div>
                                <div class="flex items-end"><span class="w-36 text-[9px] font-bold text-gray-500 uppercase tracking-wider">Dimensions</span><span class="flex-1 border-b border-gray-400 pb-0.5 text-xs font-bold text-gray-900" x-text="selectedCertificate.artwork ? selectedCertificate.artwork.dimensions : ''"></span></div>
                                <div class="flex items-end"><span class="w-36 text-[9px] font-bold text-gray-500 uppercase tracking-wider">Medium / Material</span><span class="flex-1 border-b border-gray-400 pb-0.5 text-xs font-bold text-gray-900" x-text="selectedCertificate.artwork ? selectedCertificate.artwork.technique : ''"></span></div>
                            </div>
                        </div>
                        <div class="flex justify-between px-12 mt-6">
                            <div class="text-center w-40"><p class="text-3xl text-gray-800 pb-1" style="font-family: 'Brush Script MT', cursive;">Signature</p><div class="border-t border-gray-400 pt-1"><p class="text-[8px] text-gray-500 uppercase tracking-widest">Artist's Signature</p></div></div>
                            <div class="text-center w-40 flex flex-col justify-end"><p class="text-sm text-gray-800 italic pb-1">Date</p><div class="border-t border-gray-400 pt-1"><p class="text-[8px] text-gray-500 uppercase tracking-widest">Date of generation</p></div></div>
                        </div>
                    </div>
                </div>
                <div class="bg-white px-6 py-4 flex justify-between border-t rounded-b-lg">
                    <a :href="'/certificats/' + selectedCertificate.id + '/pdf'" target="_blank" class="bg-blue-600 text-white px-6 py-2 rounded-md font-medium hover:bg-blue-700 transition">Imprimer</a>
                    <a :href="'/certificats/' + selectedCertificate.id + '/pdf'" class="bg-orange-500 text-white px-6 py-2 rounded-md font-medium hover:bg-orange-600 transition">Télécharger</a>
                    <form :action="'/certificats/' + selectedCertificate.id" method="POST" onsubmit="return confirm('Supprimer ce certificat ?');">
                        @csrf @method('DELETE')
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
                    <h3 class="text-lg font-bold text-gray-900">Modifier le statut du certificat</h3>
                    <button @click="isEditModalOpen = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="px-6 py-6">
                    <form :action="'/certificats/' + editCertificate.id" method="POST">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Statut du certificat</label>
                            <select name="status" x-model="editCertificate.status" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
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
