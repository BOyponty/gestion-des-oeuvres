@extends('layouts.auth')

@section('content')
<div class="w-full max-w-md mx-auto">
    <!-- Logo Image -->
    <div class="text-center mb-10">
        <img src="{{ asset('images/logo.png') }}" alt="Atelier Coffi" class="h-20 mx-auto object-contain">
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
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#ef4444] focus:border-transparent transition">
        </div>

        <!-- Mot de passe avec bouton œil -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
            <div class="relative">
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#ef4444] focus:border-transparent transition">

                <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 focus:outline-none"
                        tabindex="-1"
                        aria-label="Afficher ou masquer le mot de passe">
                    <!-- Œil barré (mot de passe masqué) -->
                    <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>

                    <!-- Œil ouvert (mot de passe visible) -->
                    <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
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

<!-- Script pour afficher / masquer le mot de passe -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eyeOpen');
        const eyeClosed = document.getElementById('eyeClosed');

        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', !isPassword);
            eyeClosed.classList.toggle('hidden', isPassword);
        });
    });
</script>
@endsection
