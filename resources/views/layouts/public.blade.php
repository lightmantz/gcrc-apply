<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gabriella — Maombi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <header class="bg-white border-b shadow-sm">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <div>
                <div class="text-lg font-bold text-blue-700">Gabriella</div>
                <div class="text-xs text-gray-500">Children's Rehabilitation Centre</div>
            </div>
            <a href="{{ route('track') }}" class="text-sm text-blue-600 hover:underline">Fuatilia Maombi</a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto p-4 md:p-6">
        @yield('content')
    </main>

    <footer class="text-center text-xs text-gray-500 py-6">
        SIRI • Fomu ya Maombi ya Kujiunga na Huduma za Gabriella
    </footer>
</body>
</html>