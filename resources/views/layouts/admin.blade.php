<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier Coffi - Back-office</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f9fafb; }
        .sidebar-link { display: flex; align-items: center; padding: 0.75rem 1rem; color: #4b5563; border-radius: 0.5rem; margin-bottom: 0.5rem; transition: all 0.2s; }
        .sidebar-link:hover { background-color: #f3f4f6; }
        .sidebar-link.active { background-color: #fee2e2; color: #ef4444; font-weight: 500; }
        .sidebar-link i { width: 1.5rem; text-align: center; margin-right: 0.75rem; font-size: 1.1rem; }
        .logout-link { display: flex; align-items: center; padding: 0.75rem 1rem; color: #6b7280; border-radius: 0.5rem; transition: all 0.2s; font-size: 0.95rem; }
        .logout-link:hover { background-color: #fef2f2; color: #ef4444; }
        .logout-link i { width: 1.5rem; text-align: center; margin-right: 0.75rem; font-size: 1.1rem; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col h-full">
        <!-- Logo -->
        <div class="h-24 flex items-center justify-center px-6 border-b border-gray-100">
            <img src="{{ asset('images/logo.png') }}" alt="Atelier Coffi" class="w-full h-auto max-h-16 object-contain">
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 overflow-y-auto">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 px-2">Menu</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-border-all"></i> Tableau de bord</a>
            <a href="{{ route('galerie') }}" class="sidebar-link {{ request()->routeIs('galerie') ? 'active' : '' }}"><i class="fa-regular fa-image"></i> Gestion galerie</a>
            <a href="{{ route('cartels') }}" class="sidebar-link {{ request()->routeIs('cartels') ? 'active' : '' }}"><i class="fa-solid fa-tag"></i> Gestion cartels</a>
            <a href="{{ route('certificats') }}" class="sidebar-link {{ request()->routeIs('certificats') ? 'active' : '' }}"><i class="fa-solid fa-certificate"></i> Gestion certificats</a>
        </nav>

        <!-- Déconnexion -->
        <div class="border-t border-gray-100 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-link w-full text-left">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">@yield('title')</h2>
                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::now()->locale('fr')->isoFormat('DD MMMM YYYY') }}</p>
            </div>

            <!-- Profil utilisateur connecté -->
            <div class="flex items-center">
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 hover:bg-gray-50 p-2 rounded-lg transition">
                    <div class="text-right">
                        {{-- Affichage du nom de l'utilisateur connecté --}}
                        <p class="text-sm font-semibold text-gray-800">
                            {{ Auth::user()->name ?? 'Administrateur' }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ (Auth::user()->role ?? 'admin') === 'admin' ? 'Administrateur' : 'Utilisateur' }}
                        </p>
                    </div>

                    @if(Auth::user() && Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profil" class="w-10 h-10 rounded-lg object-cover border border-gray-200">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center text-gray-500">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    @endif
                </a>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8 bg-gray-50">
            @yield('content')
        </main>
    </div>
</body>
</html>
