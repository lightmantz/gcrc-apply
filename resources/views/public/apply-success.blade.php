<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Maombi Yamewasilishwa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded shadow text-center">
        <h1 class="text-2xl font-bold text-green-700 mb-4">Maombi yamewasilishwa!</h1>

        <p class="mb-4">Asante kwa kuwasilisha maombi ya <strong>{{ $application->child_full_name }}</strong>.</p>
        <p class="mb-2">Namba yako ya ufuatiliaji ni:</p>
        <div class="text-3xl font-mono bg-yellow-100 border-2 border-yellow-400 py-3 px-6 rounded inline-block mb-6">
            {{ $application->tracking_code }}
        </div>

        <p class="text-sm text-gray-600 mb-6">
            Hifadhi namba hii. Utatumia kufuatilia hali ya maombi yako kwenye ukurasa wa "Fuatilia Maombi".
        </p>

        <a href="{{ route('track') }}" class="bg-blue-600 text-white px-6 py-2 rounded font-semibold">
            Fuatilia Maombi
        </a>
    </div>
</body>
</html>