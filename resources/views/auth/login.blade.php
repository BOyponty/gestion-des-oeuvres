@extends('layouts.auth')

@section('content')
<div class="w-full max-w-md mx-auto">
    <!-- Logo -->
    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold tracking-tight">
            ATELIER <span class="text-[#ef4444]">Coffi</span>
        </h1>
    </div>

    <!-- Titre -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Heureux de vous revoir</h2>
        <p class="text-gray-500 text-sm mt-1">Veuillez saisir vos identifiants.</p>
    </div>

    <!-- Formulaire -->
    <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
        @csrf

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
        </div>

        <!-- Options -->
        <div class="flex items-center justify-between mt-2">
            <label class="flex items-center text-sm text-gray-600 cursor-pointer">
                <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300 text-[#ef4444] focus:ring-[#ef4444]">
                Se souvenir de moi
            </label>
            <a href="#" class="text-sm text-gray-400 hover:text-[#ef4444] transition underline">Mot de passe oublié ?</a>
        </div>

        <!-- Message d'erreur -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-md text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Bouton -->
        <button type="submit" class="w-full bg-[#ef4444] text-white py-3 rounded-md font-semibold hover:bg-red-600 transition duration-200 mt-4">
            Se connecter
        </button>

        <!-- Lien inscription -->
        <p class="text-center text-sm text-gray-500 mt-6">
            Pas de compte ? <a href="{{ route('register') }}" class="font-bold text-gray-800 hover:text-[#ef4444] underline transition">S'inscrire</a>
        </p>
    </form>
</div>
@endsection
