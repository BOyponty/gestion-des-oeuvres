@extends('layouts.admin')

@section('title', 'Mon Profil')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Informations du profil</h3>
            <p class="text-sm text-gray-500">Mettez à jour vos informations personnelles et votre photo.</p>
        </div>
        <div class="p-6">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-8 mb-6">
                    <div class="flex flex-col items-center">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" class="w-24 h-24 rounded-full object-cover border-4 border-gray-100 shadow-sm">
                        @else
                            <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 border-4 border-gray-100 shadow-sm">
                                <i class="fa-solid fa-user text-3xl"></i>
                            </div>
                        @endif
                        <label class="mt-3 cursor-pointer text-sm text-red-500 hover:text-red-700 font-medium">
                            Changer la photo
                            <input type="file" name="avatar" accept="image/*" class="hidden">
                        </label>
                    </div>

                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                            <input type="text" name="name" value="{{ $user->name }}" required class="w-full px-4 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
                            <input type="email" name="email" value="{{ $user->email }}" required class="w-full px-4 py-2 border border-gray-300 rounded-md">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-600">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Modifier le mot de passe</h3>
            <p class="text-sm text-gray-500">Assurez-vous que votre nouveau mot de passe est sécurisé.</p>
        </div>
        <div class="p-6">
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4 max-w-md">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe actuel</label>
                        <input type="password" name="current_password" required class="w-full px-4 py-2 border border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border border-gray-300 rounded-md">
                    </div>
                </div>
                <div class="flex justify-end mt-6">
                    <button type="submit" class="bg-gray-900 text-white px-6 py-2 rounded-md font-medium hover:bg-gray-800">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
