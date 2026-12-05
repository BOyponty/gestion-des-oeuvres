@extends('layouts.auth')

@section('content')
<div class="w-full max-w-md mx-auto">

    <!-- Logo (Ajouté pour correspondre à la maquette) -->
    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold tracking-tight">
            ATELIER <span class="text-[#ef4444]">Coffi</span>
        </h1>
    </div>

    <!-- Titre -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Créez votre compte</h2>
        <p class="text-gray-500 text-sm">Rejoignez-nous en quelques instants.</p>
    </div>

    <!-- Formulaire -->
    <form action="{{ route('register.post') }}" method="POST" class="space-y-5">
        @csrf

        <!-- Nom complet -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
            <input type="text" name="name" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#ef4444] focus:border-transparent transition">
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
            <input type="email" name="email" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#ef4444] focus:border-transparent transition">
        </div>

        <!-- Mot de passe -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#ef4444] focus:border-transparent transition">
            <p class="text-xs text-gray-500 mt-1">8 caractères minimum.</p>
        </div>

        <!-- CGU -->
        <div class="flex items-start mt-2">
            <input type="checkbox" name="cgu" id="cgu" required
                   class="mt-1 mr-3 rounded border-gray-300 text-[#ef4444] focus:ring-[#ef4444]">
            <label for="cgu" class="text-sm text-gray-600 leading-tight">
                J'accepte les conditions d'utilisation<br>et la politique de confidentialité.
            </label>
        </div>

        <!-- Message d'erreur -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-md text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Bouton -->
        <button type="submit" class="w-full bg-[#ef4444] text-white py-3 rounded-md font-semibold hover:bg-red-600 transition duration-200 mt-4">
            Créer mon compte
        </button>

        <!-- Lien connexion -->
        <p class="text-center text-sm text-gray-500 mt-6">
            Déjà un compte ? <a href="{{ route('login') }}" class="font-bold text-gray-800 hover:text-[#ef4444] underline transition">Se connecter</a>
        </p>
    </form>
</div>
@endsection
