<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dem Dikk — Suivi colis')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen font-sans">

    <header class="bg-primary-900 text-white py-4 px-6 shadow">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold">Dem Dikk</h1>
                <p class="text-xs text-primary-300">Transport &amp; Messagerie</p>
            </div>
            <a href="{{ route('tracking.index') }}"
               class="text-sm text-primary-200 hover:text-white">
                Suivre un colis
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    <footer class="text-center text-xs text-gray-400 py-6">
        &copy; {{ date('Y') }} Dem Dikk — Tous droits réservés
    </footer>

</body>
</html>