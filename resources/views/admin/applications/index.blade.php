@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Maombi</h1>
        <div class="text-sm text-gray-600">
            Jumla: <strong>{{ $stats['total'] }}</strong> |
            Imepokelewa: <strong class="text-blue-600">{{ $stats['received'] }}</strong> |
            Inasubiri: <strong class="text-yellow-600">{{ $stats['pending'] }}</strong> |
            Imekubaliwa: <strong class="text-green-600">{{ $stats['approved'] }}</strong> |
            Imekataliwa: <strong class="text-red-600">{{ $stats['rejected'] }}</strong>
        </div>
    </div>

    <form method="GET" class="flex gap-2 mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Tafuta jina, simu, namba..."
               class="border rounded p-2 w-64">
        <select name="status" class="border rounded p-2">
            <option value="">Hali zote</option>
            @foreach (['received','pending','approved','rejected'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Tafuta</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr class="text-left">
                    <th class="p-3">Namba</th>
                    <th class="p-3">Mtoto</th>
                    <th class="p-3">Mzazi</th>
                    <th class="p-3">Simu</th>
                    <th class="p-3">Tarehe</th>
                    <th class="p-3">Hali</th>
                    <th class="p-3">Vitendo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3 font-mono">{{ $app->tracking_code }}</td>
                        <td class="p-3">{{ $app->child_full_name }}</td>
                        <td class="p-3">{{ $app->guardian_name }}</td>
                        <td class="p-3">{{ $app->guardian_phone }}</td>
                        <td class="p-3">{{ $app->created_at->format('d M Y') }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs
                                @class([
                                    'bg-blue-100 text-blue-800'   => $app->status === 'received',
                                    'bg-yellow-100 text-yellow-800'=> $app->status === 'pending',
                                    'bg-green-100 text-green-800' => $app->status === 'approved',
                                    'bg-red-100 text-red-800'     => $app->status === 'rejected',
                                ])">{{ ucfirst($app->status) }}</span>
                        </td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('admin.applications.show', $app) }}"
                               class="text-blue-600 text-xs font-semibold">Tazama</a>
                            <a href="{{ route('admin.applications.pdf', $app) }}"
                               class="text-gray-700 text-xs font-semibold">PDF</a>

                            @if($app->status !== 'approved')
                                <form method="POST" action="{{ route('admin.applications.approve', $app) }}">
                                    @csrf
                                    <button class="text-green-600 text-xs font-semibold">Kubali</button>
                                </form>
                            @endif
                            @if($app->status !== 'rejected')
                                <form method="POST" action="{{ route('admin.applications.reject', $app) }}">
                                    @csrf
                                    <button class="text-red-600 text-xs font-semibold">Kataa</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.applications.destroy', $app) }}"
                                  onsubmit="return confirm('Futa maombi haya?')">
                                @csrf @method('DELETE')
                                <button class="text-gray-500 text-xs font-semibold">Futa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-gray-500">Hakuna maombi bado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $applications->links() }}</div>
</div>
@endsection