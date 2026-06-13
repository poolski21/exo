<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sport+')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen text-gray-900">
    <header class="bg-black text-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div>
                <a href="{{ url('/') }}" class="text-lg font-bold">Sport+</a>
            </div>
            <nav class="space-x-4 text-sm">
                <a href="{{ url('/') }}" class="hover:text-gray-300">Accueil</a>
                <a href="{{ url('/suivi') }}" class="hover:text-gray-300">Suivi</a>
                @auth
                    <a href="{{ url('/profil') }}" class="hover:text-gray-300">Profil</a>
                @else
                    <a href="{{ url('/connexion') }}" class="hover:text-gray-300">Connexion</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-black text-white py-6 mt-8">
        <div class="max-w-7xl mx-auto px-4 text-sm text-center text-gray-300">
            © 2026 Sport+ - Tous droits réservés
        </div>
    </footer>
</body>
</html>
