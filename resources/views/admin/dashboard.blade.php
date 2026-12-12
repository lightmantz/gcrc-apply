@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Dashibodi</h1>

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-gray-500">Jumla ya maombi</div>
            <div class="text-3xl font-bold text-gray-800">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-gray-500">Leo</div>
            <div class="text-3xl font-bold text-blue-600">{{ $stats['today'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-gray-500">Yamekubaliwa</div>
            <div class="text-3xl font-bold text-green-600">{{ $stats['approved'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-gray-500">Yamekataliwa</div>
            <div class="text-3xl font-bold text-red-600">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-white rounded-lg shadow p-4">
            <h2 class="font-semibold mb-3">Maombi kwa siku 14 zilizopita</h2>
            <div id="applicationsChart"></div>
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    new ApexCharts(document.querySelector("#applicationsChart"), {
                        chart: { type: 'bar', height: 280, toolbar: { show: false } },
                        series: [{ name: 'Maombi', data: @json($chartData) }],
                        xaxis: { categories: @json($chartLabels) },
                        colors: ['#3b82f6'],
                        dataLabels: { enabled: false }
                    }).render();
                });
            </script>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="font-semibold mb-3">Shughuli za hivi karibuni</h2>
            <ul class="space-y-2 text-sm">
                @forelse($recentActivities as $log)
                    <li class="border-b pb-2">
                        <div class="font-medium">{{ $log->description }}</div>
                        <div class="text-xs text-gray-500">
                            {{ $log->causer?->name ?? 'System' }} · {{ $log->created_at->diffForHumans() }}
                        </div>
                    </li>
                @empty
                    <li class="text-gray-500">Hakuna shughuli bado.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow mt-6 p-4">
        <h2 class="font-semibold mb-3">Maombi ya hivi karibuni</h2>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left border-b">
                    <th class="p-2">Namba</th>
                    <th class="p-2">Mtoto</th>
                    <th class="p-2">Mzazi</th>
                    <th class="p-2">Hali</th>
                    <th class="p-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent as $app)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2 font-mono">{{ $app->tracking_code }}</td>
                        <td class="p-2">{{ $app->child_full_name }}</td>
                        <td class="p-2">{{ $app->guardian_name }}</td>
                        <td class="p-2">
                            <span class="px-2 py-1 rounded text-xs
                                @class([
                                    'bg-blue-100 text-blue-800'   => $app->status === 'received',
                                    'bg-yellow-100 text-yellow-800'=> $app->status === 'pending',
                                    'bg-green-100 text-green-800' => $app->status === 'approved',
                                    'bg-red-100 text-red-800'     => $app->status === 'rejected',
                                ])">{{ ucfirst($app->status) }}</span>
                        </td>
                        <td class="p-2"><a href="{{ route('admin.applications.show', $app) }}" class="text-blue-600">Tazama</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection