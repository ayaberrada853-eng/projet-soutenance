<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Yo Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded shadow text-center">
        <h1 class="text-2xl font-bold mb-6">
            Dashboard Yo Digital
        </h1>

        <a href="{{ route('register') }}"
           class="bg-green-600 text-white px-5 py-2 rounded">
            Créer un compte
        </a>
    </div>
</body>
</html>