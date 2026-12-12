@extends('layouts.app')

@section('content')
<div class="p-6 max-w-3xl">
    <h1 class="text-2xl font-bold mb-4">Mipangilio ya Kituo</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="bg-white rounded shadow p-6 space-y-3">
        @csrf @method('PUT')
        @foreach([
            'center_name'    => 'Jina la kituo',
            'center_email'   => 'Barua pepe',
            'center_phone'   => 'Simu',
            'center_address' => 'Anwani',
            'center_website' => 'Tovuti',
        ] as $key => $label)
            <div>
                <label class="block text-sm font-medium mb-1">{{ $label }}</label>
                <input type="text" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}"
                       class="border rounded p-2 w-full">
            </div>
        @endforeach
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Hifadhi</button>
    </form>
</div>
@endsection