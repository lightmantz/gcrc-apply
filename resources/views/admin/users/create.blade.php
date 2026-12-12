@extends('layouts.app')

@section('content')
<div class="p-6 max-w-2xl">
    <h1 class="text-2xl font-bold mb-4">Ongeza Mtumiaji</h1>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white rounded shadow p-6 space-y-3">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Jina</label>
            <input type="text" name="name" value="{{ old('name') }}" class="border rounded p-2 w-full" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Barua pepe</label>
            <input type="email" name="email" value="{{ old('email') }}" class="border rounded p-2 w-full" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nenosiri</label>
            <input type="password" name="password" class="border rounded p-2 w-full" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Rudia nenosiri</label>
            <input type="password" name="password_confirmation" class="border rounded p-2 w-full" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nafasi</label>
            <select name="role" class="border rounded p-2 w-full" required>
                <option value="">— Chagua —</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" @selected(old('role') === $role->name)>{{ $role->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Hifadhi</button>
    </form>
</div>
@endsection