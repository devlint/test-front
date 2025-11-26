<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - Test Recrutement')</title>
    
    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-900">📊 Dashboard Commercial</h1>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">Test de Recrutement Frontend</span>
                    <div class="flex gap-2">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded font-medium">jQuery</span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded font-medium">Alpine</span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded font-medium">Vue (Ready)</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center text-sm text-gray-600">
                <p>💡 <strong>Mission :</strong> Migrer les composants jQuery/AlpineJS vers VueJS</p>
                <p class="mt-2">Technologies utilisées : Laravel 11 + Vite + Tailwind CSS + jQuery + AlpineJS + Vue 3</p>
            </div>
        </div>
    </footer>
</body>
</html>
