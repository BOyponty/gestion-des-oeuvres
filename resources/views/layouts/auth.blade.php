<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier Coffi - Authentification</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f9fafb; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="flex w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden min-h-[650px]">

        <!-- Côté Formulaire (Gauche) -->
        <div class="w-full md:w-1/2 p-10 md:p-16 flex flex-col justify-center">
            @yield('content')
        </div>

        <!-- Côté Visuel (Droite) -->
        <div class="hidden md:flex w-1/2 bg-[#1f1f1f] relative flex-col justify-end p-12 overflow-hidden">

            <!-- Image du motif géométrique (Réduite pour éviter le zoom excessif) -->
            <div class="absolute top-0 left-0 w-full h-[50%]">
                <img src="{{ asset('images/losange.png') }}"
                     alt="Motif Atelier Coffi"
                     class="w-full h-full object-cover opacity-90">

                <!-- Dégradé pour fondre l'image dans le fond noir -->
                <div class="absolute bottom-0 left-0 w-full h-32"
                     style="background: linear-gradient(to bottom, transparent, #1f1f1f);"></div>
            </div>

            <!-- Texte en bas sur fond noir uni -->
            <div class="relative z-10 mt-auto">
                <h2 class="text-white text-4xl font-bold leading-tight">Simplifier votre gestion<br>avec notre tableau de<br>bord.</h2>
            </div>
        </div>
    </div>

</body>
</html>
