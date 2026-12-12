<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; text-align: center; margin: 0 0 4px; }
        h2 { font-size: 12px; background: #e5e7eb; padding: 4px 6px; margin: 14px 0 6px; }
        .meta { text-align: center; font-size: 10px; color: #555; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        td { padding: 3px 4px; border: 1px solid #d1d5db; vertical-align: top; }
        .label { background: #f3f4f6; width: 30%; font-weight: bold; }
        .section-table td { border: none; }
    </style>
</head>
<body>
    <h1>FOMU YA MAOMBI — GABRIELLA CHILDREN'S REHABILITATION CENTRE</h1>
    <div class="meta">
        Namba: <strong>{{ $application->tracking_code }}</strong> ·
        Hali: <strong>{{ ucfirst($application->status) }}</strong> ·
        Tarehe: {{ $application->created_at->format('d/m/Y H:i') }}
    </div>

    <h2>1. Huduma Zilizoombwa</h2>
    <table>
        <tr><td class="label">Huduma</td><td>{{ implode(', ', $application->services_requested ?? []) }}</td></tr>
        <tr><td class="label">Utaratibu</td><td>{{ $application->attendance_mode ?? '—' }}</td></tr>
        <tr><td class="label">Muhula</td><td>{{ $application->preferred_start ?? '—' }}</td></tr>
        <tr><td class="label">Umejuaje</td><td>{{ $application->referral_source ?? '—' }}</td></tr>
    </table>

    <h2>2. Taarifa za Mtoto</h2>
    <table>
        <tr><td class="label">Jina kamili</td><td>{{ $application->child_full_name }}</td></tr>
        <tr><td class="label">Jina la kupendwa</td><td>{{ $application->child_preferred_name ?? '—' }}</td></tr>
        <tr><td class="label">Tarehe ya kuzaliwa</td><td>{{ optional($application->child_dob)->format('d/m/Y') ?? '—' }}</td></tr>
        <tr><td class="label">Jinsia</td><td>{{ $application->child_gender ?? '—' }}</td></tr>
        <tr><td class="label">Cheti cha kuzaliwa</td><td>{{ $application->birth_certificate_status ?? '—' }} ({{ $application->birth_certificate_number ?? '—' }})</td></tr>
        <tr><td class="label">Anwani</td><td>{{ $application->child_address ?? '—' }}</td></tr>
        <tr><td class="label">Lugha</td><td>{{ $application->home_language ?? '—' }}</td></tr>
        <tr><td class="label">Shule</td><td>{{ $application->school_status ?? '—' }}</td></tr>
    </table>

    <h2>3. Mzazi / Mlezi</h2>
    <table>
        <tr><td class="label">Jina</td><td>{{ $application->guardian_name }}</td></tr>
        <tr><td class="label">Uhusiano</td><td>{{ $application->guardian_relationship ?? '—' }}</td></tr>
        <tr><td class="label">Simu</td><td>{{ $application->guardian_phone }}</td></tr>
        <tr><td class="label">WhatsApp</td><td>{{ $application->guardian_whatsapp ?? '—' }}</td></tr>
        <tr><td class="label">Barua pepe</td><td>{{ $application->guardian_email ?? '—' }}</td></tr>
        <tr><td class="label">Anwani</td><td>{{ $application->guardian_address ?? '—' }}</td></tr>
        <tr><td class="label">Njia ya taarifa</td><td>{{ $application->notification_preference ?? '—' }}</td></tr>
    </table>

    <h2>4. Afya</h2>
    <table>
        <tr><td class="label">Hali zinazojulikana</td><td>{{ implode(', ', $application->known_conditions ?? []) }}</td></tr>
        <tr><td class="label">Tahadhari za usalama</td><td>{{ implode(', ', $application->health_safety_flags ?? []) }}</td></tr>
        <tr><td class="label">Dawa</td><td>{{ $application->current_medications ?? '—' }}</td></tr>
        <tr><td class="label">Mzio</td><td>{{ $application->allergies_emergency ?? '—' }}</td></tr>
        <tr><td class="label">Hospitali</td><td>{{ $application->hospital_provider ?? '—' }}</td></tr>
    </table>

    <h2>5. Mawasiliano na Tabia</h2>
    <table>
        <tr><td class="label">Njia</td><td>{{ implode(', ', $application->communication_methods ?? []) }}</td></tr>
        <tr><td class="label">Uwezo</td><td>{{ implode(', ', $application->current_abilities ?? []) }}</td></tr>
        <tr><td class="label">Anayopenda</td><td>{{ $application->strengths_interests ?? '—' }}</td></tr>
        <tr><td class="label">Kumtuliza</td><td>{{ $application->calming_strategies ?? '—' }}</td></tr>
        <tr><td class="label">Tahadhari</td><td>{{ implode(', ', $application->behavior_flags ?? []) }}</td></tr>
    </table>

    <h2>6. ADL</h2>
    <table>
        @foreach ($application->adl_scores ?? [] as $key => $val)
            <tr><td class="label">{{ $key }}</td><td>{{ $val }}</td></tr>
        @endforeach
        <tr><td class="label">Malengo</td><td>{{ $application->adl_learning_goals ?? '—' }}</td></tr>
        <tr><td class="label">Kifaa</td><td>{{ $application->device_needed ?? '—' }}</td></tr>
    </table>

    <h2>7. Malengo ya Familia</h2>
    <table>
        @foreach ($application->family_goals ?? [] as $g)
            <tr>
                <td class="label">Kipaumbele {{ $g['priority'] ?? '—' }}</td>
                <td><strong>{{ $g['goal'] ?? '—' }}</strong><br>{{ $g['why_where'] ?? '' }}</td>
            </tr>
        @endforeach
    </table>

    <h2>8. Ridhaa</h2>
    <table>
        <tr><td class="label">Tathmini</td><td>{{ $application->consent_assessment ? 'Ndiyo' : 'Hapana' }}</td></tr>
        <tr><td class="label">Usindikaji wa taarifa</td><td>{{ $application->consent_data_processing ? 'Ndiyo' : 'Hapana' }}</td></tr>
        <tr><td class="label">Mawasiliano ya dharura</td><td>{{ $application->consent_emergency_contact ? 'Ndiyo' : 'Hapana' }}</td></tr>
        <tr><td class="label">Sahihi ya mzazi</td><td>{{ $application->guardian_signature_name ?? '—' }}</td></tr>
        <tr><td class="label">Sahihi ya kijana</td><td>{{ $application->youth_signature_name ?? '—' }}</td></tr>
    </table>

    <p style="margin-top:20px; font-size:10px; color:#666; text-align:center;">
        SIRI · Gabriella Children's Rehabilitation Centre · {{ now()->format('d/m/Y') }}
    </p>
</body>
</html>