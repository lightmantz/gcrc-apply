@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Watumiaji</h1>
        <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Ongeza Mtumiaji</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100"><tr>
                <th class="p-3 text-left">Jina</th>
                <th class="p-3 text-left">Barua pepe</th>
                <th class="p-3 text-left">Nafasi</th>
                <th class="p-3 text-left">Vitendo</th>
            </tr></thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3">{{ $user->name }}</td>
                        <td class="p-3">{{ $user->email }}</td>
                        <td class="p-3">{{ $user->roles->pluck('name')->implode(', ') ?: '—' }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 text-xs font-semibold">Hariri</a>
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                      onsubmit="return confirm('Futa mtumiaji huyu?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 text-xs font-semibold">Futa</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</div>
@endsection