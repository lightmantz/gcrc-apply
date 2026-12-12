@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-bold">Maombi: {{ $application->tracking_code }}</h1>
            <p class="text-sm text-gray-600">
                Iliwasilishwa {{ $application->created_at->format('d M Y H:i') }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.applications.pdf', $application) }}"
               class="bg-gray-700 text-white px-4 py-2 rounded text-sm">Pakua PDF</a>
            <a href="{{ route('admin.applications.index') }}"
               class="bg-gray-200 px-4 py-2 rounded text-sm">← Rudi</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    {{-- Approve / Reject box --}}
    <div class="bg-white rounded shadow p-4 mb-6">
        <div class="flex items-center justify-between mb-3">
            <div>
                <span class="text-sm text-gray-500">Hali ya sasa:</span>
                <span class="font-semibold ml-2">{{ ucfirst($application->status) }}</span>
            </div>
            <div class="flex gap-2">
                @if($application->status !== 'approved')
                    <form method="POST" action="{{ route('admin.applications.approve', $application) }}">
                        @csrf
                        <button class="bg-green-600 text-white px-4 py-2 rounded text-sm font-semibold">Kubali</button>
                    </form>
                @endif
                @if($application->status !== 'rejected')
                    <form method="POST" action="{{ route('admin.applications.reject', $application) }}"
                          x-data="{ open: false }">
                        @csrf
                        <button type="button" @click="open = !open"
                                class="bg-red-600 text-white px-4 py-2 rounded text-sm font-semibold">Kataa</button>
                        <div x-show="open" class="mt-2">
                            <textarea name="admin_notes" rows="2" placeholder="Sababu ya kukataa..."
                                      class="border rounded p-2 w-full text-sm"></textarea>
                            <button type="submit" class="mt-1 bg-red-700 text-white px-4 py-1 rounded text-xs">Thibitisha Kukataa</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Detail sections --}}
    @foreach ([
        '1. Huduma Zilizoombwa' => [
            'services_requested' => 'Huduma', 'attendance_mode' => 'Utaratibu',
            'preferred_start' => 'Muhula', 'referral_source' => 'Umejuaje',
        ],
        '2. Taarifa za Mtoto' => [
            'child_full_name' => 'Jina kamili', 'child_preferred_name' => 'Jina la kupendwa',
            'child_dob' => 'Tarehe ya kuzaliwa', 'child_gender' => 'Jinsia',
            'birth_certificate_status' => 'Cheti', 'child_address' => 'Anwani',
            'home_language' => 'Lugha', 'school_status' => 'Shule',
        ],
        '3. Mzazi / Mlezi' => [
            'guardian_name' => 'Jina', 'guardian_relationship' => 'Uhusiano',
            'guardian_phone' => 'Simu', 'guardian_whatsapp' => 'WhatsApp',
            'guardian_email' => 'Barua pepe', 'guardian_occupation' => 'Kazi',
            'guardian_address' => 'Anwani', 'notification_preference' => 'Njia ya taarifa',
        ],
        '4. Afya' => [
            'known_conditions' => 'Hali', 'other_conditions' => 'Nyingine',
            'current_medications' => 'Dawa', 'allergies_emergency' => 'Mzio',
            'hospital_provider' => 'Hospitali', 'assistive_devices' => 'Vifaa',
        ],
        '5. Mawasiliano na Tabia' => [
            'communication_methods' => 'Njia', 'communication_notes' => 'Maelezo',
            'current_abilities' => 'Uwezo', 'strengths_interests' => 'Anayopenda',
            'calming_strategies' => 'Kumtuliza', 'behavior_flags' => 'Tahadhari',
            'behavior_triggers' => 'Vichocheo',
        ],
        '6. ADL' => [
            'adl_scores' => 'Alama', 'adl_learning_goals' => 'Malengo',
            'device_needed' => 'Kifaa',
        ],
        '7. Malengo' => [
            'current_learning_level' => 'Kiwango', 'school_support_areas' => 'Shule',
            'rehab_areas' => 'Rehab', 'vocational_skills' => 'Ufundi',
            'family_goals' => 'Malengo ya familia', 'guardian_can_participate' => 'Ushiriki',
        ],
        '8. Ridhaa' => [
            'consent_assessment' => 'Ridhaa tathmini', 'consent_data_processing' => 'Ridhaa data',
            'consent_emergency_contact' => 'Ridhaa dharura',
            'guardian_signature_name' => 'Sahihi',
        ],
    ] as $heading => $fields)
        <div class="bg-white rounded shadow p-4 mb-4">
            <h2 class="font-semibold mb-3">{{ $heading }}</h2>
            <dl class="grid md:grid-cols-2 gap-3 text-sm">
                @foreach ($fields as $key => $label)
                    <div>
                        <dt class="text-gray-500">{{ $label }}</dt>
                        <dd class="font-medium">
                            @php $value = $application->{$key}; @endphp
                            @if(is_array($value))
                                {{ implode(', ', array_filter($value, 'is_scalar')) }}
                            @elseif(is_bool($value))
                                {{ $value ? 'Ndiyo' : 'Hapana' }}
                            @else
                                {{ $value ?? '—' }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    @endforeach

    @if($application->admin_notes)
        <div class="bg-yellow-50 border border-yellow-300 p-4 rounded">
            <h2 class="font-semibold mb-2">Maelezo ya Msimamizi</h2>
            <p class="text-sm">{{ $application->admin_notes }}</p>
        </div>
    @endif
</div>
@endsection