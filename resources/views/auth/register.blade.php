@extends('layouts.auth')

@section('content')
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Créez votre compte</h2>
        <p class="text-gray-500 text-sm mt-1">Rejoignez-nous en quelques instants.</p>
    </div>

    <!-- LA CORRECTION EST ICI : action="{{ route('register.post') }}" -->
    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
            <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
            <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
            <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500" required>
            <p class="text-xs text-gray-500 mt-1">8 caractères minimum.</p>
        </div>

        <div class="mt-4">
            <label class="flex items-start text-sm text-gray-600">
                <input type="checkbox" name="cgu" class="mr-2 mt-1 rounded text-red-500 focus:ring-red-500" required>
                <span>J'accepte les conditions d'utilisation<br>et la politique de confidentialité.</span>
            </label>
        </div>

        <button type="submit" class="w-full bg-[#ef4444] text-white py-2.5 rounded-md font-medium hover:bg-red-600 transition duration-200 mt-4">
            Créer mon compte
        </button>

        <p class="text-center text-sm text-gray-600 mt-4">
            Déjà un compte ? <a href="{{ route('login') }}" class="font-bold underline hover:text-gray-900">Se connecter</a>
        </p>
    </form>
@endsection
