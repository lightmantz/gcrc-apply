<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ingia — Gabriella Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-md w-full max-w-md p-8">
        <div class="text-center mb-6">
            <div class="text-2xl font-bold text-blue-700">Gabriella</div>
            <div class="text-xs text-gray-500">Children's Rehabilitation Centre</div>

            {{-- Logo --}}
            <div class="flex justify-center mt-3">
                <img src="{{ asset('images/gabbie-logo.png') }}"
                     alt="Gabriella Children's Rehabilitation Centre"
                     class="h-16 w-auto">
            </div>

            <div class="text-sm font-semibold mt-3">Ingia kwenye Dashibodi</div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Barua pepe</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="border rounded p-2 w-full">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nenosiri</label>
                <input type="password" name="password" required class="border rounded p-2 w-full">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1">
                Nikumbuke
            </label>
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold">
                Ingia
            </button>
        </form>

        <p class="text-xs text-gray-500 mt-6 text-center">
            SIRI · Maombi ya kuingia yanahitaji akaunti iliyoidhinishwa.
        </p>
    </div>
</body>
</html>