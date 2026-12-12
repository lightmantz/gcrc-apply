<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Fuatilia Maombi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Fuatilia Hali ya Maombi</h1>

        <form method="POST" action="{{ route('track.status') }}" class="mb-6">
            @csrf
            <label class="block mb-2 font-semibold">Namba ya ufuatiliaji:</label>
            <div class="flex gap-2">
                <input type="text" name="tracking_code" value="{{ old('tracking_code') }}"
                       placeholder="GCRC-XXXXX" class="border rounded p-2 w-full font-mono">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-semibold">
                    Tafuta
                </button>
            </div>
            @error('tracking_code')
                <p class="text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </form>

        @isset($application)
            <div class="border-t pt-6">
                <h2 class="text-lg font-semibold mb-2">Matokeo:</h2>
                <p><strong>Mtoto:</strong> {{ $application->child_full_name }}</p>
                <p><strong>Namba:</strong> {{ $application->tracking_code }}</p>

                @php
                    $labels = [
                        'received' => ['text' => 'Imepokelewa', 'class' => 'bg-blue-100 text-blue-800'],
                        'pending'  => ['text' => 'Inasubiri tathmini', 'class' => 'bg-yellow-100 text-yellow-800'],
                        'approved' => ['text' => 'Imekubaliwa', 'class' => 'bg-green-100 text-green-800'],
                        'rejected' => ['text' => 'Imekataliwa', 'class' => 'bg-red-100 text-red-800'],
                    ][$application->status];
                @endphp

                <p class="mt-3">
                    <strong>Hali:</strong>
                    <span class="px-3 py-1 rounded {{ $labels['class'] }}">{{ $labels['text'] }}</span>
                </p>
                <p class="mt-3 text-sm text-gray-600">
                    Tarehe ya kuwasilisha: {{ $application->created_at->format('d M Y, H:i') }}
                </p>
            </div>
        @endisset
    </div>
</body>
</html>