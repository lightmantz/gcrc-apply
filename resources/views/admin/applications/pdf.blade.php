<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="utf-8">
    <title>Fomu ya Maombi — {{ $application->tracking_code }}</title>
    <style>
        @page {
            margin: 115px 40px 70px 40px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #1f2937;
            line-height: 1.35;
        }

        /* Running header */
        header {
            position: fixed;
            top: -100px;
            left: 0;
            right: 0;
            height: 100px;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 8px;
        }
        header table { width: 100%; border-collapse: collapse; }
        header td { vertical-align: middle; border: none; padding: 0; }

        .brand-logo-img {
            height: 58px;
            width: auto;
        }
        .brand-logo {
            font-size: 15px;
            font-weight: bold;
            color: #1e3a8a;
            line-height: 1.1;
        }
        .brand-sub {
            font-size: 9px;
            color: #374151;
        }
        .org-title {
            text-align: right;
            font-size: 13px;
            font-weight: bold;
            color: #1e3a8a;
        }
        .org-meta {
            text-align: right;
            font-size: 8px;
            color: #4b5563;
            margin-top: 2px;
        }

        /* Running footer */
        footer {
            position: fixed;
            bottom: -45px;
            left: 0;
            right: 0;
            height: 35px;
            border-top: 1px solid #d1d5db;
            padding-top: 4px;
            font-size: 8px;
            color: #6b7280;
            text-align: center;
        }
        footer .page:after {
            content: counter(page);
        }

        h2.section {
            font-size: 11px;
            font-weight: bold;
            color: #111827;
            margin: 12px 0 6px 0;
            padding-bottom: 2px;
            border-bottom: 1px solid #9ca3af;
            text-transform: uppercase;
        }
        h3.sub {
            font-size: 10px;
            font-weight: bold;
            margin: 8px 0 4px 0;
            color: #111827;
        }
        .doc-title {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            margin: 6px 0 4px 0;
        }
        .intro {
            font-size: 9px;
            margin-bottom: 6px;
        }
        .note {
            font-size: 8.5px;
            color: #374151;
            margin: 4px 0 6px 0;
        }
        .safety-box {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 5px 7px;
            font-size: 8px;
            margin: 6px 0;
        }
        .scale-box {
            background: #ede9fe;
            border: 1px solid #c4b5fd;
            padding: 5px 7px;
            font-size: 8.5px;
            color: #4c1d95;
            margin: 6px 0;
        }

        table.fields {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        table.fields td {
            border: 1px solid #9ca3af;
            padding: 4px 6px;
            vertical-align: top;
            font-size: 9px;
        }
        table.fields td.label {
            background: #f3f4f6;
            width: 34%;
            font-weight: bold;
            color: #111827;
        }
        table.fields td.value {
            background: #ffffff;
        }

        table.conditions {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0 8px 0;
        }
        table.conditions td {
            border: 1px solid #9ca3af;
            padding: 4px 6px;
            font-size: 9px;
        }
        table.conditions th {
            background: #2563eb;
            color: #ffffff;
            border: 1px solid #1e40af;
            padding: 4px;
            font-size: 9px;
            text-align: left;
        }
        table.conditions td.opt { text-align: center; width: 28px; }
        table.conditions td.notes { width: 30%; }

        ul.checklist {
            list-style: none;
            margin: 4px 0 8px 0;
            padding: 0;
        }
        ul.checklist li {
            margin-bottom: 2px;
            font-size: 9px;
        }
        .two-col { width: 100%; }
        .two-col td { width: 50%; border: none; padding: 1px 4px 1px 0; vertical-align: top; }

        .page-break {
            page-break-after: always;
        }
        .no-break {
            page-break-inside: avoid;
        }
        .bold { font-weight: bold; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>

{{-- ══════════════════════════════════════════════════════════════
     RUNNING HEADER (appears on every page)
     ══════════════════════════════════════════════════════════════ --}}
@php
    $logoPath = public_path('images/gabbie-logo.png');
    $hasLogo  = file_exists($logoPath);
@endphp

<header>
    <table>
        <tr>
            <td style="width: 32%;">
                @if($hasLogo)
                    <img src="{{ $logoPath }}" class="brand-logo-img" alt="Gabriella">
                @else
                    <div class="brand-logo">Gabriella</div>
                    <div class="brand-sub">Rehab Centre</div>
                @endif
            </td>
            <td style="width: 68%;">
                <div class="org-title">GABRIELLA CHILDREN'S REHABILITATION CENTRE</div>
                <div class="org-meta">
                    Mnadani, Hai District • Kilimanjaro, Tanzania | +255 754 201030<br>
                    info@gabriellacentre.or.tz | gabriellacentre.or.tz
                </div>
            </td>
        </tr>
    </table>
</header>

<footer>
    SIRI • Fomu ya Maombi ya Kujiunga na Huduma za Gabriella | Ukurasa <span class="page"></span>
</footer>

{{-- ══════════════════════════════════════════════════════════════
     PAGE 1 — Title, Intro, Section 1, Section 2
     ══════════════════════════════════════════════════════════════ --}}

<div class="doc-title">FOMU YA MAOMBI YA KUJIUNGA NA KUPATA HUDUMA</div>

<p class="intro">
    Mzazi au mlezi: jaza sehemu zinazomhusu mtoto wako. Weka tiki (✓) kwenye jibu linalofaa.
    Kama swali halihusiki, andika “Haihusiki”. Unaweza kuomba msaada wa kujaza fomu hii.
</p>
<p class="intro">
    <strong>MUHIMU</strong> Gabriella ni Kituo kinachotoa huduma za urekebishaji, elimu maalumu na mafunzo ya ufundi.
    Kujaza fomu hakumaanishi mtoto amepata nafasi moja kwa moja. Kila mtoto atatathminiwa ili kujua huduma,
    usalama na nafasi zinazopatikana.
</p>

<h2 class="section">1 TAARIFA ZA MAOMBI NA HUDUMA UNAZOHITAJI</h2>
<p class="note">Weka tiki kwenye huduma moja au zaidi. Kituo kitathibitisha huduma inayofaa baada ya tathmini.</p>

@php
    $services = $application->services_requested ?? [];
    $has = fn ($item) => in_array($item, $services) ? '☑' : '☐';

    $attendance = $application->attendance_mode ?? '';
    $att = fn ($opt) => $attendance === $opt ? '☑' : '☐';
@endphp

<table class="two-col">
    <tr>
        <td>
            <strong>SHULE MAALUM YA GABRIELLA</strong><br>
            {{ $has('Elimu ya awali') }} Elimu ya awali &nbsp;
            {{ $has('Elimu ya msingi') }} Elimu ya msingi<br>
            {{ $has('Nahitaji tathmini ya elimu') }} Nahitaji tathmini ya elimu
        </td>
        <td>
            <strong>MAFUNZO YA UFUNDI NA UJUZI (NAWEZA)</strong><br>
            {{ $has('Uokaji') }} Uokaji &nbsp;
            {{ $has('Ushonaji') }} Ushonaji &nbsp;
            {{ $has('Useremala') }} Useremala<br>
            {{ $has('Kilimo/bustani') }} Kilimo/bustani &nbsp;
            {{ $has('Sanaa na kazi za mikono') }} Sanaa/kazi za mikono<br>
            {{ $has('Ufugaji/kuku') }} Ufugaji/kuku
        </td>
    </tr>
</table>

<p style="margin-top:6px;">
    <strong>HUDUMA ZA REHABILITATION (UREKEBISHAJI)</strong><br>
    {{ $has('Tiba ya shughuli za kila siku (OT)') }} Tiba ya shughuli za kila siku (OT) &nbsp;
    {{ $has('Tiba ya viungo (fiziotherapia)') }} Tiba ya viungo (fiziotherapia)<br>
    {{ $has('Tiba ya mawasiliano/lugha') }} Tiba ya mawasiliano/lugha &nbsp;
    {{ $has('Msaada wa kisaikolojia/tabia') }} Msaada wa kisaikolojia/tabia<br>
    {{ $has('Wiki ya tiba maalumu') }} Wiki ya tiba maalumu &nbsp;
    {{ $has('Tathmini/ushauri') }} Tathmini/ushauri
</p>

<p style="margin-top:6px;">
    <strong>Ungependa mtoto ahudhurie kwa utaratibu gani?</strong>
    (Itategemea tathmini, nafasi na idhini ya Kituo.)<br>
    {{ $att('Kutwa') }} Kutwa &nbsp;
    {{ $att('Bweni') }} Ninaomba bweni &nbsp;
    {{ $att('Miadi') }} Miadi/huduma ya muda mfupi &nbsp;
    {{ $att('Sijajua bado') }} Sijajua bado
</p>

<table class="fields">
    <tr>
        <td class="label">Muhula/mwaka unaopendekeza aanze</td>
        <td class="value">{{ $application->preferred_start ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Umejuaje kuhusu Gabriella?</td>
        <td class="value">{{ $application->referral_source ?: '—' }}</td>
    </tr>
</table>

<h2 class="section">2 TAARIFA ZA MTOTO AU KIJANA</h2>

<table class="fields">
    <tr>
        <td class="label">Majina kamili kama yalivyo kwenye nyaraka</td>
        <td class="value">{{ $application->child_full_name }}</td>
    </tr>
    <tr>
        <td class="label">Jina analopenda kuitwa</td>
        <td class="value">{{ $application->child_preferred_name ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Tarehe ya kuzaliwa (siku/mwezi/mwaka) / Umri</td>
        <td class="value">
            {{ optional($application->child_dob)->format('d/m/Y') ?? '—' }}
            @if($application->child_dob)
                &nbsp;·&nbsp; Umri: {{ optional($application->child_dob)->age }} miaka
            @endif
        </td>
    </tr>
    <tr>
        <td class="label">Jinsia</td>
        <td class="value">
            {{ $application->child_gender === 'Mvulana' ? '☑' : '☐' }} Mvulana &nbsp;
            {{ $application->child_gender === 'Msichana' ? '☑' : '☐' }} Msichana
        </td>
    </tr>
    <tr>
        <td class="label">Cheti cha kuzaliwa</td>
        <td class="value">
            {{ $application->birth_certificate_status === 'Anacho' ? '☑' : '☐' }} Anacho &nbsp;
            {{ $application->birth_certificate_status === 'Hana' ? '☑' : '☐' }} Hana &nbsp;
            {{ $application->birth_certificate_status === 'Kinafanyiwa utaratibu' ? '☑' : '☐' }} Kinafanyiwa utaratibu
            &nbsp; Namba: {{ $application->birth_certificate_number ?: '—' }}
        </td>
    </tr>
    <tr>
        <td class="label">Kijiji/mtaa, kata, wilaya na mkoa</td>
        <td class="value">{{ $application->child_address ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Lugha inayotumika zaidi nyumbani</td>
        <td class="value">{{ $application->home_language ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Shule na darasa alilosoma mwisho</td>
        <td class="value">
            {{ $application->last_school_class ?: '—' }}
            <span class="muted">({{ $application->school_status ?: 'Hali ya shule haijatajwa' }})</span>
        </td>
    </tr>
</table>

<div class="page-break"></div>

{{-- ══════════════════════════════════════════════════════════════
     PAGE 2 — Section 3: Guardian + Emergency Contact
     ══════════════════════════════════════════════════════════════ --}}

@php
    $emergency = $application->emergency_contact ?? [];
    $second    = $application->second_guardian ?? [];
    $pickup    = $application->authorized_pickup ?? [];
@endphp

<h2 class="section">3 TAARIFA ZA MZAZI/MLEZI NA MAWASILIANO YA DHARURA</h2>

<table class="fields">
    <tr>
        <td class="label" style="width:34%;">Majina kamili na uhusiano na mtoto</td>
        <td class="value">{{ $application->guardian_name }} — {{ $application->guardian_relationship ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Simu / WhatsApp</td>
        <td class="value">
            {{ $application->guardian_phone }}
            @if($application->guardian_whatsapp)
                &nbsp;/&nbsp; {{ $application->guardian_whatsapp }}
            @endif
        </td>
    </tr>
    <tr>
        <td class="label">Simu nyingine / barua pepe</td>
        <td class="value">{{ $application->guardian_email ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Kazi</td>
        <td class="value">{{ $application->guardian_occupation ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Anwani ya nyumbani na kijiji</td>
        <td class="value">{{ $application->guardian_address ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Lugha unayopendelea kuwasiliana</td>
        <td class="value">{{ $application->guardian_preferred_language ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Kitambulisho / uthibitisho wa ulezi</td>
        <td class="value">
            Aina: {{ $application->guardian_id_type ?: '—' }} &nbsp;
            Namba: {{ $application->guardian_id_number ?: '—' }}
        </td>
    </tr>
    <tr>
        <td class="label">Hali ya afya ya mzazi/mlezi</td>
        <td class="value">
            {{ $application->guardian_health_impact ?: 'Hakuna taarifa' }}
        </td>
    </tr>
</table>

<h3 class="sub">Mzazi wa pili / mlezi mwingine</h3>
<table class="fields">
    <tr>
        <td class="label">Jina na uhusiano na mtoto</td>
        <td class="value">
            {{ ($second['name'] ?? '—') }} — {{ ($second['relationship'] ?? '—') }}
        </td>
    </tr>
    <tr>
        <td class="label">Simu / WhatsApp</td>
        <td class="value">{{ $second['phone'] ?? '—' }}</td>
    </tr>
    <tr>
        <td class="label">Anaishi na mtoto?</td>
        <td class="value">
            {{ ($second['lives_with_child'] ?? '') === 'Ndiyo' ? '☑' : '☐' }} Ndiyo &nbsp;
            {{ ($second['lives_with_child'] ?? '') === 'Hapana' ? '☑' : '☐' }} Hapana
            @if(($second['lives_with_child'] ?? '') === 'Hapana' && !empty($second['location']))
                — Yuko: {{ $second['location'] }}
            @endif
        </td>
    </tr>
</table>

<h3 class="sub">Mtu wa kuwasiliana naye wakati wa dharura (asiwe mlezi mkuu)</h3>
<table class="fields">
    <tr>
        <td class="label">Jina na uhusiano na mtoto</td>
        <td class="value">
            {{ ($emergency['name'] ?? '—') }} — {{ ($emergency['relationship'] ?? '—') }}
        </td>
    </tr>
    <tr>
        <td class="label">Namba ya simu na namba nyingine</td>
        <td class="value">
            {{ ($emergency['phone'] ?? '—') }}
            @if(!empty($emergency['phone_alt']))
                &nbsp;/&nbsp; {{ $emergency['phone_alt'] }}
            @endif
        </td>
    </tr>
</table>

<h3 class="sub">Mtu anayeruhusiwa kumchukua mtoto/kijana kutoka Kituoni</h3>
<table class="fields">
    <tr>
        <td class="label">Mtu wa kwanza / uhusiano / simu</td>
        <td class="value">
            {{ ($pickup['person_1_name'] ?? '—') }} /
            {{ ($pickup['person_1_relationship'] ?? '—') }} /
            {{ ($pickup['person_1_phone'] ?? '—') }}
        </td>
    </tr>
    <tr>
        <td class="label">Mtu wa pili / uhusiano / simu</td>
        <td class="value">
            {{ ($pickup['person_2_name'] ?? '—') }} /
            {{ ($pickup['person_2_relationship'] ?? '—') }} /
            {{ ($pickup['person_2_phone'] ?? '—') }}
        </td>
    </tr>
</table>

<h3 class="sub">Unapendelea kupokea taarifa kutoka Kituoni kwa njia gani?</h3>
<p>
    @foreach(['Kupigiwa simu','SMS','WhatsApp','Barua pepe','Barua ya kawaida'] as $n)
        {{ $application->notification_preference === $n ? '☑' : '☐' }} {{ $n }} &nbsp;
    @endforeach
</p>

<h3 class="sub">Taarifa za familia na msaada unaohitajika</h3>
<table class="fields">
    <tr>
        <td class="label">Mpangilio wa familia</td>
        <td class="value">
            @php $fs = $application->family_situation ?? []; @endphp
            {{ in_array('Anaishi na mzazi/wazazi', $fs) ? '☑' : '☐' }} Anaishi na mzazi/wazazi &nbsp;
            {{ in_array('Anaishi na ndugu/mlezi', $fs) ? '☑' : '☐' }} Anaishi na ndugu/mlezi &nbsp;
            {{ in_array('Mpangilio mwingine', $fs) ? '☑' : '☐' }} Mpangilio mwingine
        </td>
    </tr>
    <tr>
        <td class="label">Changamoto au mahitaji mengine ya malezi, usafiri au msaada</td>
        <td class="value">{{ $application->family_support_needs ?: '—' }}</td>
    </tr>
</table>

<div class="safety-box">
    <strong>USIRI WA TAARIFA</strong> Taarifa za familia zinakusanywa ili kupanga huduma za mtoto.
    Wafanyakazi walioidhinishwa pekee ndio watakaozitumia kwa kazi husika.
</div>

<div class="page-break"></div>

{{-- ══════════════════════════════════════════════════════════════
     PAGE 3 — Section 4: Growth, Disability & Health
     ══════════════════════════════════════════════════════════════ --}}

@php
    $conditions = $application->known_conditions ?? [];
    $flags      = $application->health_safety_flags ?? [];
    $condHas = fn ($c) => in_array($c, $conditions) ? '☑' : '☐';
    $flagHas = fn ($f) => in_array($f, $flags) ? '☑' : '☐';
@endphp

<h2 class="section">4 TAARIFA ZA UKUAJI, ULEMAVU NA AFYA</h2>
<p class="note">
    Andika taarifa unazozijua. Si lazima uwe na utambuzi rasmi wa ugonjwa au ripoti ya daktari ili kuomba huduma.
</p>

<h3 class="sub">Hali au changamoto ya mtoto unayoifahamu</h3>
<ul class="checklist">
    <li>{{ $condHas('Usonji') }} Usonji (autism) &nbsp;&nbsp; {{ $condHas('Kupooza kwa ubongo') }} Kupooza kwa ubongo (cerebral palsy) &nbsp;&nbsp; {{ $condHas('Down syndrome') }} Down syndrome</li>
    <li>{{ $condHas('Changamoto ya kujifunza/akili') }} Changamoto ya kujifunza/akili &nbsp;&nbsp; {{ $condHas('Kuchelewa kukua') }} Kuchelewa kukua &nbsp;&nbsp; {{ $condHas('ADHD') }} Changamoto ya umakini (ADHD)</li>
    <li>{{ $condHas('Changamoto ya kusikia/kuona') }} Changamoto ya kusikia/kuona &nbsp;&nbsp; {{ $condHas('Changamoto ya mawasiliano') }} Changamoto ya mawasiliano</li>
    <li>{{ $condHas('Changamoto ya kutembea') }} Changamoto ya kutembea/kuratibu mwili &nbsp;&nbsp; {{ $condHas('Ualbino') }} Ualbino / ulemavu wa ngozi &nbsp;&nbsp; {{ $condHas('Nyingine') }} Nyingine au bado haijajulikana</li>
</ul>

<table class="fields">
    <tr>
        <td class="label">Hali au changamoto nyingine (ikiwa unaifahamu)</td>
        <td class="value">{{ $application->other_conditions ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Umri ulipoanza kuona changamoto</td>
        <td class="value">{{ $application->condition_onset_age ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Amewahi kupata tathmini au tiba wapi?</td>
        <td class="value">{{ $application->previous_assessments ?: '—' }}</td>
    </tr>
</table>

<h3 class="sub">Afya na usalama wa mtoto</h3>
<ul class="checklist">
    <li>{{ $flagHas('Kifafa/degedege') }} Kifafa/degedege &nbsp; {{ $flagHas('Pumu') }} Pumu/kupumua kwa shida &nbsp; {{ $flagHas('Kisukari') }} Kisukari &nbsp; {{ $flagHas('Ugonjwa wa moyo') }} Ugonjwa wa moyo</li>
    <li>{{ $flagHas('Mzio') }} Mzio (alegies) wa chakula/dawa &nbsp; {{ $flagHas('Tatizo la kumeza') }} Tatizo la kumeza/kukabwa &nbsp; {{ $flagHas('Hulishwa kwa bomba') }} Hulishwa kwa bomba &nbsp; {{ $flagHas('Huugua mara kwa mara') }} Huugua mara kwa mara</li>
    <li>{{ $flagHas('Tatizo la kusikia/kuona') }} Tatizo la kusikia/kuona &nbsp; {{ $flagHas('Ugumu wa kutembea') }} Ugumu wa kutembea/kuhamishwa &nbsp; {{ $flagHas('Tatizo la usingizi') }} Tatizo la usingizi</li>
    <li>{{ $flagHas('Magonjwa ya tumbo') }} Magonjwa ya tumbo / mfumo wa mmeng'enyo &nbsp; {{ $flagHas('Hali nyingine ya afya') }} Hali nyingine ya afya &nbsp; {{ $flagHas('Hakuna') }} Hakuna ninayojua</li>
</ul>

<table class="fields">
    <tr>
        <td class="label">Hali nyingine ya afya (eleza)</td>
        <td class="value">{{ $application->other_health_condition ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Dawa anazotumia sasa, kiasi na muda</td>
        <td class="value">{{ $application->current_medications ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Mzio alionao na msaada wa dharura</td>
        <td class="value">{{ $application->allergies_emergency ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Hospitali/zahanati na mtaalamu</td>
        <td class="value">{{ $application->hospital_provider ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Vifaa saidizi anavyotumia</td>
        <td class="value">{{ $application->assistive_devices ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Tahadhari muhimu za afya</td>
        <td class="value">{{ $application->health_precautions ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Mpango wa huduma ya afya ulioandikwa</td>
        <td class="value">
            {{ $application->has_health_plan ? '☑ Ndiyo, nina nakala' : '☐ Ndiyo, nina nakala' }} &nbsp;
            {{ $application->has_health_plan === false ? '☑ Hapana' : '☐ Hapana' }}
        </td>
    </tr>
    <tr>
        <td class="label">Anafuatiliwa hospitalini mara kwa mara?</td>
        <td class="value">
            {{ $application->regular_hospital_followup ? '☑ Ndiyo' : '☐ Ndiyo' }} &nbsp;
            {{ $application->regular_hospital_followup === false ? '☑ Hapana' : '☐ Hapana' }}
        </td>
    </tr>
    <tr>
        <td class="label">Kliniki / hospitali</td>
        <td class="value">{{ $application->clinic_name ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Huhudhuria kila</td>
        <td class="value">{{ $application->clinic_frequency ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Miadi inayofuata</td>
        <td class="value">{{ optional($application->next_appointment)->format('d/m/Y') ?? '—' }}</td>
    </tr>
</table>

<div class="safety-box">
    <strong>TAHADHARI YA AFYA</strong> Gabriella hutoa urekebishaji na elimu; si hospitali.
    Mzazi/mlezi anaweza kuhitajika kumpeleka mtoto kwenye kliniki maalumu anazopaswa kuhudhuria na kutoa
    taarifa za ufuatiliaji. Dawa Kituoni zinahitaji mpango maalumu ulioidhinishwa.
</div>

<div class="page-break"></div>

{{-- ══════════════════════════════════════════════════════════════
     PAGE 4 — Section 5: Communication, Learning, Emotions, Behaviour
     ══════════════════════════════════════════════════════════════ --}}

@php
    $comm   = $application->communication_methods ?? [];
    $abil   = $application->current_abilities ?? [];
    $beh    = $application->behavior_flags ?? [];
    $cHas = fn ($x) => in_array($x, $comm) ? '☑' : '☐';
    $aHas = fn ($x) => in_array($x, $abil) ? '☑' : '☐';
    $bHas = fn ($x) => in_array($x, $beh) ? '☑' : '☐';
@endphp

<h2 class="section">5 MAWASILIANO, KUJIFUNZA, HISIA NA TABIA</h2>

<h3 class="sub">Mawasiliano na kujifunza</h3>
<p><strong>Mtoto huwasiliana vizuri zaidi kwa njia gani?</strong></p>
<ul class="checklist">
    <li>{{ $cHas('Kuzungumza/maneno') }} Kuzungumza/maneno &nbsp; {{ $cHas('Ishara/kuonesha kwa kidole') }} Ishara/kuonesha kwa kidole &nbsp; {{ $cHas('Picha/ubao wa mawasiliano') }} Picha/ubao wa mawasiliano</li>
    <li>{{ $cHas('Lugha ya alama') }} Lugha ya alama &nbsp; {{ $cHas('Kifaa cha mawasiliano') }} Kifaa cha mawasiliano &nbsp; {{ $cHas('Njia nyingine bila maneno') }} Njia nyingine bila maneno</li>
</ul>

<table class="fields">
    <tr>
        <td class="label">Lugha ya nyumbani na msaada anaotumia kuwasiliana</td>
        <td class="value">{{ $application->communication_notes ?: '—' }}</td>
    </tr>
</table>

<p><strong>Uwezo ambao mtoto anao sasa:</strong></p>
<ul class="checklist">
    <li>{{ $aHas('Hufuata agizo moja') }} Hufuata agizo moja &nbsp; {{ $aHas('Hufuata maagizo mawili') }} Hufuata maagizo mawili &nbsp; {{ $aHas('Huwatambua watu') }} Huwatambua watu anaowafahamu</li>
    <li>{{ $aHas('Husoma maneno') }} Husoma maneno &nbsp; {{ $aHas('Huandika jina') }} Huandika jina &nbsp; {{ $aHas('Huhesabu/kutumia fedha') }} Huhesabu/kutumia fedha &nbsp; {{ $aHas('Bado hajatathminiwa') }} Bado hajatathminiwa</li>
</ul>

<table class="fields">
    <tr>
        <td class="label">Mambo anayoweza kufanya vizuri, anayopenda, michezo na shughuli zinazomvutia</td>
        <td class="value">{{ $application->strengths_interests ?: '—' }}</td>
    </tr>
</table>

<h3 class="sub">Kushiriki, hisia na tabia</h3>
<table class="fields">
    <tr>
        <td class="label">Ni nini humsaidia mtoto kuwa mtulivu, salama na kushiriki pamoja na wengine?</td>
        <td class="value">{{ $application->calming_strategies ?: '—' }}</td>
    </tr>
</table>

<p><strong>Hali zinazohitaji uangalizi wa karibu au mpango maalumu:</strong></p>
<ul class="checklist">
    <li>{{ $bHas('Hutoka eneo salama') }} Hutoka/huondoka eneo salama &nbsp; {{ $bHas('Hujiumiza') }} Hujiumiza &nbsp; {{ $bHas('Hupiga/huumiza wengine') }} Hupiga/huumiza wengine</li>
    <li>{{ $bHas('Hukereka wakati wa kubadili shughuli') }} Hukereka wakati wa kubadili shughuli &nbsp; {{ $bHas('Shida na sauti/mwanga/mguso') }} Hupata shida na sauti/mwanga/mguso</li>
    <li>{{ $bHas('Shida kudhibiti hisia') }} Hupata shida kudhibiti hisia au mihemko &nbsp; {{ $bHas('Hakuna') }} Hakuna</li>
</ul>

<table class="fields">
    <tr>
        <td class="label">Eleza ni nini huchochea hali hiyo, mtoto huoneshaje huzuni au kukereka, na nini humsaidia</td>
        <td class="value">{{ $application->behavior_triggers ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Je, kuna tathmini au ufuatiliaji wa tabia/saikolojia unaoendelea?</td>
        <td class="value">
            {{ $application->has_behavior_assessment ? '☑ Ndiyo, nina taarifa' : '☐ Ndiyo, nina taarifa' }} &nbsp;
            {{ $application->has_behavior_assessment === false ? '☑ Hapana' : '☐ Hapana' }}
        </td>
    </tr>
    <tr>
        <td class="label">Mtoto anasemaje au anaoneshaje mambo anayoyataka na anayoyapenda?</td>
        <td class="value">{{ $application->child_expression ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Maoni au matakwa ya mtoto</td>
        <td class="value">{{ $application->child_wishes ?: '—' }}</td>
    </tr>
</table>

<div class="page-break"></div>

{{-- ══════════════════════════════════════════════════════════════
     PAGE 5 — Section 6: ADL
     ══════════════════════════════════════════════════════════════ --}}

@php
    $adlItems = [
        'eating'        => 'Kula / kunywa',
        'dressing'      => 'Kuvaa / kuvua nguo',
        'toileting'     => 'Kutumia choo / kujizuia',
        'washing'       => 'Kunawa / kusafisha uso na mwili',
        'cooking'       => 'Kuoga',
        'sitting'       => 'Kukaa / kuhama sehemu',
        'walking'       => 'Kutembea / kutumia kiti mwendo',
        'communicating' => 'Kueleza mahitaji yake',
        'playing'       => 'Kucheza / kushirikiana na wenzake',
        'schoolwork'    => 'Kazi za shule / utaratibu wa kujifunza',
        'chores'        => 'Kazi za nyumbani / kujisimamia',
        'tools'         => 'Kutumia zana / kufanya kazi za vifendo',
    ];
    $scores = $application->adl_scores ?? [];
    $notes  = $application->adl_notes ?? [];
@endphp

<h2 class="section">6 UWEZO WA KUJIHUDUMIA NA KUJITEGEMEA</h2>
<p class="note">Mzazi/mlezi akadirie msaada anaohitaji mtoto kwa sasa. Timu ya Gabriella itathibitisha kwa tathmini.</p>

<div class="scale-box">
    <strong>VIWANGO VYA MSAADA</strong>
    0 = anafanya mwenyewe; 1 = anahitaji kukumbushwa/kuoneshwa; 2 = anahitaji kusimamiwa au kusaidiwa kidogo;
    3 = anahitaji msaada mkubwa; 4 = hawezi bila kusaidiwa kabisa; H = haihusiki kwa sasa. Weka tiki moja kwa kila shughuli.
</div>

<table class="conditions">
    <thead>
        <tr>
            <th style="width:42%;">Shughuli ya kila siku</th>
            <th style="width:30%;">Kiwango cha msaada sasa</th>
            <th class="notes">Maelezo / vifaa anavyohitaji</th>
        </tr>
    </thead>
    <tbody>
        @foreach($adlItems as $key => $label)
            @php $val = $scores[$key] ?? null; @endphp
            <tr>
                <td>{{ $label }}</td>
                <td>
                    @foreach(['0','1','2','3','4','H'] as $opt)
                        {{ $val === $opt ? '☑' : '☐' }} {{ $opt }} &nbsp;
                    @endforeach
                </td>
                <td class="notes">{{ $notes[$key] ?? '—' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="fields">
    <tr>
        <td class="label">Shughuli zipi za kila siku ambazo mtoto huzifanya mwenyewe au angetaka kujifunza?</td>
        <td class="value">{{ $application->adl_learning_goals ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Je, mtoto anahitaji kifaa, namna maalumu ya kukaa, msaada wa kuwasiliana au kutembea?</td>
        <td class="value">
            {{ $application->needs_assistive_device ? '☑ Ndiyo' : '☐ Ndiyo' }} &nbsp;
            {{ $application->needs_assistive_device === false ? '☑ Hapana' : '☐ Hapana' }}
            @if($application->device_needed)
                <br><strong>Kifaa au msaada unaohitajika:</strong> {{ $application->device_needed }}
            @endif
        </td>
    </tr>
</table>

<div class="page-break"></div>

{{-- ══════════════════════════════════════════════════════════════
     PAGE 6 — Section 7: Service Description & Family Goals
     ══════════════════════════════════════════════════════════════ --}}

@php
    $schoolSupport = $application->school_support_areas ?? [];
    $rehabAreas    = $application->rehab_areas ?? [];
    $vocSkills     = $application->vocational_skills ?? [];
    $vocSupport    = $application->vocational_support_needs ?? [];
    $goals         = $application->family_goals ?? [];
@endphp

<h2 class="section">7 MAELEZO YA HUDUMA UNAYOOMBA NA MALENGO YA FAMILIA</h2>

<h3 class="sub">A. Shule Maalumu ya Gabriella — jaza ikiwa unaomba nafasi ya shule</h3>
<table class="fields">
    <tr>
        <td class="label">Darasa au kiwango cha kujifunza alichofikia</td>
        <td class="value">{{ $application->current_learning_level ?: '—' }}</td>
    </tr>
</table>
<ul class="checklist">
    <li>
        @foreach(['Elimu ya awali','Kusoma/kuandika','Kuhesabu','Mawasiliano','Kushirikiana na wengine','Kujihudumia darasani','Msaada wa tabia/umakini','Kujiandaa kujiunga shule nyingine'] as $s)
            {{ in_array($s, $schoolSupport) ? '☑' : '☐' }} {{ $s }} &nbsp;
        @endforeach
    </li>
</ul>
<table class="fields">
    <tr>
        <td class="label">Ni njia gani za kumfundisha au kumsaidia zilizowahi kumfaa?</td>
        <td class="value">{{ $application->effective_teaching_methods ?: '—' }}</td>
    </tr>
</table>

<h3 class="sub">B. Huduma za Rehabilitation — jaza ikiwa unaomba tiba</h3>
<ul class="checklist">
    <li>
        @foreach(['Kujihudumia','Kutembea/kusogeza mwili','Mawasiliano','Kula/kumeza','Msaada kwa hisi','Kucheza/kushirikiana','Vifaa saidizi','Msaada wa tabia'] as $r)
            {{ in_array($r, $rehabAreas) ? '☑' : '☐' }} {{ $r }} &nbsp;
        @endforeach
    </li>
</ul>
<table class="fields">
    <tr>
        <td class="label">Ratiba ya tiba unayopendelea au changamoto ya kufika Kituoni</td>
        <td class="value">{{ $application->rehab_schedule_constraints ?: '—' }}</td>
    </tr>
</table>

<h3 class="sub">C. Mafunzo ya Ufundi na Ujuzi (Naweza) — jaza ikiwa unaomba mafunzo ya ufundi</h3>
<ul class="checklist">
    <li>
        @foreach(['Uokaji','Ushonaji','Useremala','Kilimo/bustani','Sanaa/kazi za mikono','Nyingine'] as $v)
            {{ in_array($v, $vocSkills) ? '☑' : '☐' }} {{ $v }} &nbsp;
        @endforeach
    </li>
</ul>
<table class="fields">
    <tr>
        <td class="label">Kazi au ujuzi ambao kijana amewahi kujifunza</td>
        <td class="value">{{ $application->vocational_learned ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Ujuzi au kazi ambayo kijana angependa kujifunza</td>
        <td class="value">{{ $application->vocational_desired ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Msaada unaohitajika</td>
        <td class="value">
            {{ in_array('Anahitaji uangalizi wa karibu', $vocSupport) ? '☑' : '☐' }} Uangalizi wa karibu &nbsp;
            {{ in_array('Anahitaji vifaa vilivyorekebishwa', $vocSupport) ? '☑' : '☐' }} Vifaa vilivyorekebishwa &nbsp;
            {{ in_array('Anahitaji msaada wa usafiri', $vocSupport) ? '☑' : '☐' }} Msaada wa usafiri
        </td>
    </tr>
</table>

<h3 class="sub">Malengo ya mtoto/kijana na mzazi/mlezi</h3>
<table class="conditions">
    <thead>
        <tr>
            <th style="width:15%;">Kipaumbele</th>
            <th style="width:42%;">Lengo la mtoto/kijana na familia</th>
            <th>Kwa nini ni muhimu / litafanyika wapi</th>
        </tr>
    </thead>
    <tbody>
        @for($i = 0; $i < 3; $i++)
            @php $g = $goals[$i] ?? []; @endphp
            <tr>
                <td style="text-align:center;">{{ $i + 1 }}</td>
                <td>{{ $g['goal'] ?? '—' }}</td>
                <td>{{ $g['why_where'] ?? '—' }}</td>
            </tr>
        @endfor
    </tbody>
</table>

<table class="fields">
    <tr>
        <td class="label">Je, mzazi/mlezi ataweza kushiriki tathmini, mafunzo na kufanya mazoezi nyumbani?</td>
        <td class="value">
            @foreach(['Ndiyo','Wakati mwingine','Tunahitaji mpango mwingine wa msaada'] as $o)
                {{ $application->guardian_can_participate === $o ? '☑' : '☐' }} {{ $o }} &nbsp;
            @endforeach
        </td>
    </tr>
    <tr>
        <td class="label">Nani atamsaidia mtoto kufanya mazoezi yaliyokubaliwa nyumbani?</td>
        <td class="value">{{ $application->home_practice_helper ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Kuna changamoto ya malazi, ufikaji, usafiri au gharama unayotaka kuijadili?</td>
        <td class="value">{{ $application->challenges_to_discuss ?: '—' }}</td>
    </tr>
</table>

<div class="page-break"></div>

{{-- ══════════════════════════════════════════════════════════════
     PAGE 7 — Section 8: Terms, Section 9: Documents, Section 10: Consent
     ══════════════════════════════════════════════════════════════ --}}

<h2 class="section">8 MASHARTI NA UTARATIBU WA KUJIUNGA</h2>
<p class="note">
    Tafadhali soma kwa makini. Haya ni masharti ya msingi yaliyopendekezwa; Kituo kitatoa masharti rasmi ya kujiunga na malipo.
</p>
<ol style="font-size:8.5px; padding-left:16px; margin:4px 0 10px 0;">
    <li><strong>01 Aina ya huduma.</strong> Gabriella hutoa huduma za urekebishaji, elimu maalumu, mafunzo ya ufundi na msaada kwa familia. Huduma hupangwa kulingana na mahitaji ya kila mtoto; matokeo fulani hayawezi kuahidiwa.</li>
    <li><strong>02 Tathmini kabla ya kujiunga.</strong> Timu ya wataalamu itapitia maombi na inaweza kufanya tathmini, kuzungumza na mlezi au kuomba taarifa za awali. Baada ya hapo itapendekeza huduma na msaada unaofaa.</li>
    <li><strong>03 Haki na usawa.</strong> Unaweza kuwasilisha maombi hata kama mtoto hana utambuzi rasmi au ripoti ya mtaalamu. Kila mtoto ataangaliwa kulingana na mahitaji yake; ulemavu pekee si sababu ya kukataliwa.</li>
    <li><strong>04 Ushirikiano wa mzazi/mlezi.</strong> Mzazi atatoa taarifa muhimu, atashiriki vikao vya tathmini anapoweza, atakubaliana na timu kuhusu malengo na atasaidia shughuli za nyumbani. Kituo kitasaidia kupanga njia mbadala pale inapohitajika.</li>
    <li><strong>05 Afya na ulinzi wa mtoto.</strong> Mzazi/mlezi atoe taarifa sahihi kuhusu afya, dawa, mzio, kulishwa, kutembea na usalama. Taarifa zibadilishwe hali inapobadilika, na mpango wa kumlinda mtoto ukubaliwe pamoja.</li>
    <li><strong>06 Bweni na usafiri.</strong> Nafasi ya bweni, usafiri na msaada wa ziada hutegemea tathmini, utaratibu maalumu na uthibitisho wa Kituo. Kuomba huduma hizi hakumaanishi kuwa nafasi imepatikana.</li>
    <li><strong>07 Ada na michango.</strong> Ada, gharama za bweni, usafiri, vifaa na utaratibu wa malipo vitaelezwa kwa maandishi na kujadiliwa na Idara ya Fedha/Ustawi wa Jamii kabla ya kujiunga.</li>
    <li><strong>08 Mahudhurio na mawasiliano.</strong> Familia ifuate taratibu za kuleta na kuchukua mtoto, kutoa taarifa ya ugonjwa na kuwasiliana na Kituo. Kituo kitatoa taarifa za likizo, dharura na mabadiliko ya programu kwa njia rasmi.</li>
    <li><strong>09 Heshima na usalama.</strong> Kituo kitamlinda kila mtoto bila ubaguzi na kufuata taratibu za ulinzi wa mtoto. Kila mzazi/mlezi anatakiwa kufuata na kuzingatia sheria na taratibu za ulinzi wa mtoto, akiwa Kituoni na pia nyumbani. Familia zinaweza kutoa malalamiko bila kuogopa kuadhibiwa.</li>
    <li><strong>10 Rufaa na mapitio.</strong> Endapo mtoto anahitaji huduma ambayo Kituo hakiwezi kutoa, timu itajadili na familia njia nyingine za msaada, rufaa au tathmini ya baadaye.</li>
    <li><strong>11 Baada ya kuchaguliwa.</strong> Endapo mtoto atakubaliwa kujiunga, mzazi/mlezi atapewa fomu rasmi ya kujiunga, masharti ya huduma na maelezo ya ada pamoja na utaratibu wa malipo. Fomu hii ya maombi si uthibitisho wa nafasi.</li>
</ol>

<h2 class="section">9 NYARAKA NA TAARIFA ZA KULETA</h2>
<p class="note">
    Leta nyaraka ulizonazo. Kukosa nyaraka zisizo za lazima hakuzuii moja kwa moja mtoto kufanyiwa tathmini ya awali.
    Uliza timu ya udahili ikiwa unahitaji msaada.
</p>

@php
    $docs = $application->documents_provided ?? [];
    $dHas = fn ($d) => in_array($d, $docs) ? '☑' : '☐';
@endphp

<ul class="checklist">
    <li>{{ $dHas('Picha ya mtoto') }} Picha ya mtoto (ikiwa ipo) &nbsp;&nbsp; {{ $dHas('Cheti cha kuzaliwa') }} Cheti cha kuzaliwa/uthibitisho wa umri (ikiwa upo)</li>
    <li>{{ $dHas('Kitambulisho cha mzazi/mlezi') }} Kitambulisho cha mzazi/mlezi (ikiwa kipo) &nbsp;&nbsp; {{ $dHas('Uthibitisho wa ulezi') }} Uthibitisho wa ulezi (ikiwa unahitajika)</li>
    <li>{{ $dHas('Ripoti ya shule') }} Ripoti ya shule/mpango wa kujifunza (ikiwa upo)</li>
    <li>{{ $dHas('Ripoti za daktari') }} Ripoti za daktari au tiba (ikiwa zipo) &nbsp;&nbsp; {{ $dHas('Ripoti ya tathmini ya ulemavu') }} Ripoti ya tathmini ya ulemavu (ikiwa ipo)</li>
    <li>{{ $dHas('Mpango wa dawa/mzio') }} Mpango wa dawa/mzio/kifafa (ikiwa unahitajika) &nbsp;&nbsp; {{ $dHas('Taarifa za vifaa saidizi') }} Taarifa za vifaa saidizi alivyotumia</li>
    <li>{{ $dHas('Barua ya rufaa') }} Barua ya rufaa (ikiwa ipo) &nbsp;&nbsp; {{ $dHas('Majina ya wanaoruhusiwa kumchukua mtoto') }} Majina ya wanaoruhusiwa kumchukua mtoto/uthibitisho wa ulezi inapohitajika</li>
</ul>

<div class="safety-box">
    <strong>TAARIFA MUHIMU ZA USALAMA</strong> Kabla ya huduma kuanza, tunahitaji mtu wa uhakika wa mawasiliano,
    taarifa muhimu za afya na usalama, na ridhaa/idhini inayofaa. Kituo kinaweza kuomba nyaraka za ziada baada ya tathmini.
</div>

<h2 class="section">10 RIDHAA, FARAGHA NA UTHIBITISHO WA TAARIFA</h2>

<h3 class="sub">Ridhaa zinazohitajika kwa huduma</h3>
<ul class="checklist">
    <li>{{ $application->consent_assessment ? '☑' : '☐' }} Ninaruhusu wataalamu wa Gabriella kufanya tathmini ya awali ya elimu, uwezo wa kujihudumia, urekebishaji na/au ujuzi wa ufundi; kunieleza matokeo; na kupendekeza mpango wa kumsaidia mtoto.</li>
    <li>{{ $application->consent_data_processing ? '☑' : '☐' }} Ninaelewa kuwa taarifa muhimu za mtoto na afya yake zitakusanywa, kuhifadhiwa kwa siri na kutumika kwa tathmini, huduma, usalama, ufuatiliaji na utunzaji halali wa kumbukumbu.</li>
    <li>{{ $application->consent_emergency_contact ? '☑' : '☐' }} Ninaruhusu Kituo kuwasiliana na watu wa dharura niliowaandika. Ikiwa mtoto anahitaji huduma ya haraka hospitalini na sipatikani, Kituo kinaweza kupanga rufaa/usafiri wa dharura huku kikiendelea kunitafuta.</li>
</ul>

<table class="fields">
    <tr>
        <td class="label">Ruhusa ya ziada: kushirikiana na mtaalamu wa afya, elimu au ustawi wa jamii wa nje</td>
        <td class="value">
            @foreach(['Ninaruhusu','Siruhusu','Tuongee kila inapohitajika'] as $c)
                {{ $application->external_agency_consent === $c ? '☑' : '☐' }} {{ $c }} &nbsp;
            @endforeach
            @if($application->external_agency_name)
                <br><strong>Jina la mtaalamu/taasisi:</strong> {{ $application->external_agency_name }}
            @endif
        </td>
    </tr>
    <tr>
        <td class="label">Matumizi ya picha/video/simulizi kwenye matangazo</td>
        <td class="value">
            {{ $application->media_contact_preference === 'Ndiyo' ? '☑' : '☐' }} Ndiyo, mnaweza kuniuliza &nbsp;
            {{ $application->media_contact_preference === 'Hapana' ? '☑' : '☐' }} Hapana, msiwasiliane nami kuhusu matumizi ya picha
        </td>
    </tr>
</table>

<h3 class="sub">Tamko la mzazi/mlezi au mwombaji</h3>
<p style="font-size:8.5px;">
    Mimi mzazi/mlezi ninathibitisha kuwa nimejaza fomu hii kwa kadiri ya ufahamu wangu, taarifa nilizotoa ni sahihi,
    na mawasiliano niliyoweka yanapatikana. Nitaijulisha Gabriella kuhusu mabadiliko ya afya, mahitaji ya mtoto au
    namba za dharura. Ninaelewa kuwa fomu hii ni ya maombi tu, na nafasi itathibitishwa baada ya tathmini na
    makubaliano ya maandishi.
</p>

<table class="fields">
    <tr>
        <td class="label">Jina la mzazi/mlezi au mwombaji (sahihi)</td>
        <td class="value">{{ $application->guardian_signature_name ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Sahihi/ridhaa ya kijana (inapofaa)</td>
        <td class="value">{{ $application->youth_signature_name ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Namba ya ufuatiliaji</td>
        <td class="value"><strong>{{ $application->tracking_code }}</strong> &nbsp;·&nbsp; Hali: {{ ucfirst($application->status) }}</td>
    </tr>
    <tr>
        <td class="label">Tarehe ya kuwasilisha</td>
        <td class="value">{{ $application->created_at->format('d/m/Y H:i') }}</td>
    </tr>
</table>

</body>
</html>