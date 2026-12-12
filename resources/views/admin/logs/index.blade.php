@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Kumbukumbu za Shughuli</h1>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100"><tr>
                <th class="p-3 text-left">Tarehe</th>
                <th class="p-3 text-left">Mtumiaji</th>
                <th class="p-3 text-left">Shughuli</th>
                <th class="p-3 text-left">Lengo</th>
                <th class="p-3 text-left">Maelezo</th>
            </tr></thead>
            <tbody>
                @forelse($activities as $log)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3 text-xs">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3">{{ $log->causer?->name ?? 'System' }}</td>
                        <td class="p-3">{{ $log->description }}</td>
                        <td class="p-3 text-xs">{{ class_basename($log->subject_type ?? '') }} #{{ $log->subject_id }}</td>
                        <td class="p-3 text-xs">{{ json_encode($log->properties) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-gray-500">Hakuna kumbukumbu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $activities->links() }}</div>
</div>
@endsection