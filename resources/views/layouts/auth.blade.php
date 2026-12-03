<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier Coffi - Authentification</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f9fafb; }
        .logo-text { font-weight: 800; font-size: 1.5rem; letter-spacing: -0.05em; }
        .logo-red { color: #ef4444; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="flex w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden min-h-[600px]">
        <!-- Côté Formulaire (Gauche) -->
        <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
            <div class="text-center mb-8">
                <h1 class="logo-text">ATELIER <span class="logo-red">Coffi</span></h1>
            </div>

            <!-- Contenu injecté ici -->
            @yield('content')

        </div>

        <!-- Côté Visuel (Droite) -->
        <div class="hidden md:flex w-1/2 bg-gray-900 relative items-end p-12"
             style="background-image: url('https://www.transparenttextures.com/patterns/black-scales.png'); background-blend-mode: overlay;">
            <div class="relative z-10">
                <h2 class="text-white text-3xl font-bold leading-tight">Simplifier votre gestion<br>avec notre tableau de<br>bord.</h2>
            </div>
        </div>
    </div>

</body>
</html>
