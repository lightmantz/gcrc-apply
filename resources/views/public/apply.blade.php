@extends('layouts.public')

@section('title', 'Fomu ya Maombi — Gabriella')

@section('content')
<div x-data="applicationWizard()" x-cloak class="bg-white rounded-lg shadow-md p-6 md:p-8">

    {{-- Logo --}}
    <div class="flex justify-center mb-4">
        <img src="{{ asset('images/gabbie-logo.png') }}"
             alt="Gabriella Children's Rehabilitation Centre"
             class="h-16 w-auto">
    </div>

    {{-- Header + progress --}}
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold mb-1">Fomu ya Maombi ya Kujiunga na Kupata Huduma</h1>
        <p class="text-sm text-gray-600">
            Jaza hatua zote 8. Unaweza kurudi hatua ya nyuma kubadilisha taarifa.
        </p>
    </div>

    {{-- Step indicator --}}
    <div class="mb-6">
        <div class="flex justify-between text-xs font-medium mb-2">
            <template x-for="(label, i) in stepLabels" :key="i">
                <span :class="step === i + 1 ? 'text-blue-700' : 'text-gray-400'"
                      x-text="label"></span>
            </template>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
            <div class="bg-blue-600 h-2 transition-all duration-300"
                 :style="`width: ${(step / totalSteps) * 100}%`"></div>
        </div>
    </div>

    {{-- Server-side validation errors --}}
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 p-4 rounded">
            <p class="font-semibold mb-1">Tafadhali kagua sehemu zifuatazo:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Client-side step errors --}}
    <div x-show="stepErrors.length > 0" x-cloak
         class="mb-6 bg-red-50 border border-red-200 text-red-700 p-4 rounded">
        <p class="font-semibold mb-1">Tafadhali kamilisha sehemu zifuatazo kabla ya kuendelea:</p>
        <ul class="list-disc list-inside text-sm">
            <template x-for="(err, i) in stepErrors" :key="i">
                <li x-text="err"></li>
            </template>
        </ul>
    </div>

    <form method="POST" action="{{ route('apply.store') }}" @submit="onSubmit($event)">
        @csrf

        {{-- ═══════════════════════════════════════════════════════════
             STEP 1 — Taarifa za Maombi na Huduma
             ═══════════════════════════════════════════════════════════ --}}
        <section x-show="step === 1" x-transition class="space-y-4">
            <h2 class="text-xl font-semibold mb-2">1. Taarifa za Maombi na Huduma Unazohitaji</h2>
            <p class="text-sm text-gray-600">Chagua huduma moja au zaidi.</p>

            <div class="grid md:grid-cols-3 gap-4 mt-3">
                @foreach ([
                    'SHULE MAALUM' => ['Elimu ya awali','Elimu ya msingi','Nahitaji tathmini ya elimu'],
                    'REHABILITATION' => ['Tiba ya shughuli za kila siku (OT)','Tiba ya viungo (fiziotherapia)','Tiba ya mawasiliano/lugha','Msaada wa kisaikolojia/tabia','Wiki ya tiba maalumu','Tathmini/ushauri'],
                    'MAFUNZO YA UFUNDI' => ['Uokaji','Ushonaji','Useremala','Kilimo/bustani','Sanaa na kazi za mikono','Ufugaji/kuku'],
                ] as $group => $items)
                    <div class="border rounded p-3">
                        <h3 class="font-semibold text-sm mb-2">{{ $group }}</h3>
                        @foreach ($items as $item)
                            <label class="block text-sm mb-1">
                                <input type="checkbox" name="services_requested[]" value="{{ $item }}"
                                       @checked(in_array($item, old('services_requested', [])))>
                                {{ $item }}
                            </label>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="grid md:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">Utaratibu wa huduma</label>
                    <select name="attendance_mode" class="border rounded p-2 w-full">
                        <option value="">— Chagua —</option>
                        @foreach (['Kutwa','Bweni','Miadi','Sijajua bado'] as $m)
                            <option value="{{ $m }}" @selected(old('attendance_mode') === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Muhula/mwaka unaopendekeza</label>
                    <input type="text" name="preferred_start" value="{{ old('preferred_start') }}"
                           class="border rounded p-2 w-full">
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Umejuaje kuhusu Gabriella?</label>
                <input type="text" name="referral_source" value="{{ old('referral_source') }}"
                       class="border rounded p-2 w-full">
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             STEP 2 — Taarifa za Mtoto
             ═══════════════════════════════════════════════════════════ --}}
        <section x-show="step === 2" x-transition class="space-y-4">
            <h2 class="text-xl font-semibold mb-2">2. Taarifa za Mtoto au Kijana</h2>

            <div>
                <label class="block mb-1 text-sm font-medium">Majina kamili *</label>
                <input type="text" name="child_full_name" value="{{ old('child_full_name') }}" required
                       class="border rounded p-2 w-full">
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">Jina la kupendwa</label>
                    <input type="text" name="child_preferred_name" value="{{ old('child_preferred_name') }}"
                           class="border rounded p-2 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Tarehe ya kuzaliwa *</label>
                    <input type="date" name="child_dob" value="{{ old('child_dob') }}" required
                           class="border rounded p-2 w-full">
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Jinsia *</label>
                <div class="flex gap-4">
                    @foreach (['Mvulana','Msichana'] as $g)
                        <label>
                            <input type="radio" name="child_gender" value="{{ $g }}"
                                   @checked(old('child_gender') === $g) required>
                            {{ $g }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">Cheti cha kuzaliwa</label>
                    <select name="birth_certificate_status" class="border rounded p-2 w-full">
                        <option value="">— Chagua —</option>
                        @foreach (['Anacho','Hana','Kinafanyiwa utaratibu'] as $s)
                            <option value="{{ $s }}" @selected(old('birth_certificate_status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Namba ya cheti</label>
                    <input type="text" name="birth_certificate_number" value="{{ old('birth_certificate_number') }}"
                           class="border rounded p-2 w-full">
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Kijiji/mtaa, kata, wilaya na mkoa</label>
                <textarea name="child_address" rows="2" class="border rounded p-2 w-full">{{ old('child_address') }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">Lugha inayotumika nyumbani</label>
                    <input type="text" name="home_language" value="{{ old('home_language') }}"
                           class="border rounded p-2 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Hali ya shule</label>
                    <select name="school_status" class="border rounded p-2 w-full">
                        <option value="">— Chagua —</option>
                        @foreach (['Anasoma sasa','Alisoma zamani','Hajawahi kwenda shule'] as $s)
                            <option value="{{ $s }}" @selected(old('school_status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             STEP 3 — Mzazi / Mlezi
             ═══════════════════════════════════════════════════════════ --}}
        <section x-show="step === 3" x-transition class="space-y-4">
            <h2 class="text-xl font-semibold mb-2">3. Taarifa za Mzazi/Mlezi na Mawasiliano ya Dharura</h2>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">Jina kamili *</label>
                    <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" required
                           class="border rounded p-2 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Uhusiano na mtoto</label>
                    <input type="text" name="guardian_relationship" value="{{ old('guardian_relationship') }}"
                           class="border rounded p-2 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Simu / WhatsApp *</label>
                    <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}" required
                           class="border rounded p-2 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Simu nyingine / barua pepe</label>
                    <input type="text" name="guardian_email" value="{{ old('guardian_email') }}"
                           class="border rounded p-2 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Kazi</label>
                    <input type="text" name="guardian_occupation" value="{{ old('guardian_occupation') }}"
                           class="border rounded p-2 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Lugha unayopendelea</label>
                    <input type="text" name="guardian_preferred_language" value="{{ old('guardian_preferred_language') }}"
                           class="border rounded p-2 w-full">
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Anwani ya nyumbani na kijiji</label>
                <textarea name="guardian_address" rows="2" class="border rounded p-2 w-full">{{ old('guardian_address') }}</textarea>
            </div>

            <fieldset class="border rounded p-3">
                <legend class="text-sm font-semibold px-2">Mtu wa dharura (asiwe mlezi mkuu)</legend>
                <div class="grid md:grid-cols-3 gap-3">
                    <input type="text" name="emergency_contact[name]" placeholder="Jina"
                           value="{{ old('emergency_contact.name') }}" class="border rounded p-2">
                    <input type="text" name="emergency_contact[relationship]" placeholder="Uhusiano"
                           value="{{ old('emergency_contact.relationship') }}" class="border rounded p-2">
                    <input type="text" name="emergency_contact[phone]" placeholder="Simu"
                           value="{{ old('emergency_contact.phone') }}" class="border rounded p-2">
                </div>
            </fieldset>

            <div>
                <label class="block mb-1 text-sm font-medium">Unapendelea kupokea taarifa kwa njia gani?</label>
                <select name="notification_preference" class="border rounded p-2 w-full">
                    <option value="">— Chagua —</option>
                    @foreach (['Kupigiwa simu','SMS','WhatsApp','Barua pepe','Barua ya kawaida'] as $n)
                        <option value="{{ $n }}" @selected(old('notification_preference') === $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             STEP 4 — Afya na Ukuaji
             ═══════════════════════════════════════════════════════════ --}}
        <section x-show="step === 4" x-transition class="space-y-4">
            <h2 class="text-xl font-semibold mb-2">4. Taarifa za Ukuaji, Ulemavu na Afya</h2>

            <div>
                <label class="block mb-1 text-sm font-medium">Hali / changamoto unayoifahamu</label>
                <div class="grid md:grid-cols-3 gap-2">
                    @foreach (['Usonji','Kupooza kwa ubongo','Down syndrome','Changamoto ya kujifunza/akili','Kuchelewa kukua','ADHD','Changamoto ya kusikia/kuona','Changamoto ya mawasiliano','Changamoto ya kutembea','Ualbino','Nyingine'] as $c)
                        <label class="text-sm">
                            <input type="checkbox" name="known_conditions[]" value="{{ $c }}"
                                   @checked(in_array($c, old('known_conditions', [])))>
                            {{ $c }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Hali nyingine (eleza)</label>
                <textarea name="other_conditions" rows="2" class="border rounded p-2 w-full">{{ old('other_conditions') }}</textarea>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Afya na usalama</label>
                <div class="grid md:grid-cols-3 gap-2">
                    @foreach (['Kifafa/degedege','Pumu','Kisukari','Ugonjwa wa moyo','Mzio','Tatizo la kumeza','Hulishwa kwa bomba','Huugua mara kwa mara','Tatizo la usingizi','Hakuna'] as $f)
                        <label class="text-sm">
                            <input type="checkbox" name="health_safety_flags[]" value="{{ $f }}"
                                   @checked(in_array($f, old('health_safety_flags', [])))>
                            {{ $f }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Dawa anazotumia sasa</label>
                <textarea name="current_medications" rows="2" class="border rounded p-2 w-full">{{ old('current_medications') }}</textarea>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Mzio / msaada wa dharura</label>
                <textarea name="allergies_emergency" rows="2" class="border rounded p-2 w-full">{{ old('allergies_emergency') }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">Hospitali/mtaalamu</label>
                    <input type="text" name="hospital_provider" value="{{ old('hospital_provider') }}"
                           class="border rounded p-2 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Vifaa saidizi</label>
                    <input type="text" name="assistive_devices" value="{{ old('assistive_devices') }}"
                           class="border rounded p-2 w-full">
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             STEP 5 — Mawasiliano, Kujifunza, Hisia, Tabia
             ═══════════════════════════════════════════════════════════ --}}
        <section x-show="step === 5" x-transition class="space-y-4">
            <h2 class="text-xl font-semibold mb-2">5. Mawasiliano, Kujifunza, Hisia na Tabia</h2>

            <div>
                <label class="block mb-1 text-sm font-medium">Mtoto huwasiliana vizuri zaidi kwa:</label>
                <div class="grid md:grid-cols-3 gap-2">
                    @foreach (['Kuzungumza/maneno','Ishara/kuonesha kwa kidole','Picha/ubao wa mawasiliano','Lugha ya alama','Kifaa cha mawasiliano','Njia nyingine bila maneno'] as $m)
                        <label class="text-sm">
                            <input type="checkbox" name="communication_methods[]" value="{{ $m }}"
                                   @checked(in_array($m, old('communication_methods', [])))>
                            {{ $m }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Uwezo alionao sasa</label>
                <div class="grid md:grid-cols-3 gap-2">
                    @foreach (['Hufuata agizo moja','Hufuata maagizo mawili','Huwatambua watu','Husoma maneno','Huandika jina','Huhesabu/kutumia fedha','Bado hajatathminiwa'] as $a)
                        <label class="text-sm">
                            <input type="checkbox" name="current_abilities[]" value="{{ $a }}"
                                   @checked(in_array($a, old('current_abilities', [])))>
                            {{ $a }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Mambo anayopenda / shughuli zinazomvutia</label>
                <textarea name="strengths_interests" rows="2" class="border rounded p-2 w-full">{{ old('strengths_interests') }}</textarea>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Kinachomsaidia kuwa mtulivu</label>
                <textarea name="calming_strategies" rows="2" class="border rounded p-2 w-full">{{ old('calming_strategies') }}</textarea>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Hali zinazohitaji uangalizi wa karibu</label>
                <div class="grid md:grid-cols-2 gap-2">
                    @foreach (['Hutoka eneo salama','Hujiumiza','Hupiga/huumiza wengine','Hukereka wakati wa kubadili shughuli','Shida na sauti/mwanga/mguso','Shida kudhibiti hisia','Hakuna'] as $f)
                        <label class="text-sm">
                            <input type="checkbox" name="behavior_flags[]" value="{{ $f }}"
                                   @checked(in_array($f, old('behavior_flags', [])))>
                            {{ $f }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Eleza vichocheo na kinachomsaidia</label>
                <textarea name="behavior_triggers" rows="2" class="border rounded p-2 w-full">{{ old('behavior_triggers') }}</textarea>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             STEP 6 — Uwezo wa Kujihudumia (ADL)
             ═══════════════════════════════════════════════════════════ --}}
        <section x-show="step === 6" x-transition class="space-y-4">
            <h2 class="text-xl font-semibold mb-2">6. Uwezo wa Kujihudumia na Kujitegemea</h2>
            <p class="text-sm text-gray-600">
                Viwango: 0 = anafanya mwenyewe, 1 = anahitaji kumbushwa, 2 = anahitaji kusimamiwa,
                3 = anahitaji msaada mkubwa, 4 = hawezi bila kusaidiwa, H = haihusiki.
            </p>

            @php
                $adlItems = [
                    'eating' => 'Kula / kunywa',
                    'dressing' => 'Kuvua / kuvaa nguo',
                    'toileting' => 'Kutumia choo / kujizuia',
                    'washing' => 'Kunawa / kusafisha uso na mwili',
                    'cooking' => 'Kuoga',
                    'sitting' => 'Kukaa / kuhama sehemu',
                    'walking' => 'Kutembea / kutumia kiti mwendo',
                    'communicating' => 'Kueleza mahitaji yake',
                    'playing' => 'Kucheza / kushirikiana na wenzake',
                    'schoolwork' => 'Kazi za shule / utaratibu wa kujifunza',
                    'chores' => 'Kazi za nyumbani / kujisimamia',
                    'tools' => 'Kutumia zana / kufanya kazi za vifendo',
                ];
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="text-left p-2">Shughuli</th>
                            <th class="p-2">0</th><th class="p-2">1</th><th class="p-2">2</th>
                            <th class="p-2">3</th><th class="p-2">4</th><th class="p-2">H</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($adlItems as $key => $label)
                            <tr class="border-t">
                                <td class="p-2">{{ $label }}</td>
                                @foreach (['0','1','2','3','4','H'] as $val)
                                    <td class="text-center">
                                        <input type="radio" name="adl_scores[{{ $key }}]" value="{{ $val }}"
                                            @checked(old("adl_scores.$key") === $val)>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Shughuli anazopenda kujifunza</label>
                <textarea name="adl_learning_goals" rows="2" class="border rounded p-2 w-full">{{ old('adl_learning_goals') }}</textarea>
            </div>

            <div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="needs_assistive_device" value="1"
                           @checked(old('needs_assistive_device'))>
                    Mtoto anahitaji kifaa au msaada maalumu?
                </label>
                <input type="text" name="device_needed" value="{{ old('device_needed') }}"
                       placeholder="Eleza kifaa au msaada" class="border rounded p-2 w-full mt-2">
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             STEP 7 — Maelezo ya Huduma na Malengo
             ═══════════════════════════════════════════════════════════ --}}
        <section x-show="step === 7" x-transition class="space-y-4">
            <h2 class="text-xl font-semibold mb-2">7. Maelezo ya Huduma Unayooma na Malengo ya Familia</h2>

            <fieldset class="border rounded p-3">
                <legend class="text-sm font-semibold px-2">A. Shule Maalumu ya Gabriella</legend>
                <input type="text" name="current_learning_level" value="{{ old('current_learning_level') }}"
                       placeholder="Darasa au kiwango cha kujifunza alichofikia" class="border rounded p-2 w-full mb-2">

                <div class="grid md:grid-cols-2 gap-2">
                    @foreach (['Elimu ya awali','Kusoma/kuandika','Kuhesabu','Mawasiliano','Kushirikiana na wengine','Kujihudumia darasani','Msaada wa tabia/umakini','Kujiandaa kujiunga shule nyingine'] as $area)
                        <label class="text-sm">
                            <input type="checkbox" name="school_support_areas[]" value="{{ $area }}"
                                   @checked(in_array($area, old('school_support_areas', [])))>
                            {{ $area }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="border rounded p-3">
                <legend class="text-sm font-semibold px-2">B. Huduma za Rehabilitation</legend>
                <div class="grid md:grid-cols-2 gap-2">
                    @foreach (['Kujihudumia','Kutembea/kusogeza mwili','Mawasiliano','Kula/kumeza','Msaada kwa hisi','Kucheza/kushirikiana','Vifaa saidizi','Msaada wa tabia'] as $r)
                        <label class="text-sm">
                            <input type="checkbox" name="rehab_areas[]" value="{{ $r }}"
                                   @checked(in_array($r, old('rehab_areas', [])))>
                            {{ $r }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="border rounded p-3">
                <legend class="text-sm font-semibold px-2">C. Mafunzo ya Ufundi</legend>
                <div class="grid md:grid-cols-2 gap-2">
                    @foreach (['Uokaji','Ushonaji','Useremala','Kilimo/bustani','Sanaa/kazi za mikono','Nyingine'] as $v)
                        <label class="text-sm">
                            <input type="checkbox" name="vocational_skills[]" value="{{ $v }}"
                                   @checked(in_array($v, old('vocational_skills', [])))>
                            {{ $v }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div>
                <label class="block mb-1 text-sm font-medium">Malengo 3 muhimu kwa miezi 3–6 ijayo</label>
                @for ($i = 0; $i < 3; $i++)
                    <div class="grid md:grid-cols-3 gap-2 mb-2">
                        <input type="hidden" name="family_goals[{{ $i }}][priority]" value="{{ $i + 1 }}">
                        <input type="text" name="family_goals[{{ $i }}][goal]"
                               placeholder="Lengo {{ $i + 1 }}"
                               value="{{ old("family_goals.$i.goal") }}"
                               class="border rounded p-2">
                        <input type="text" name="family_goals[{{ $i }}][why_where]"
                               placeholder="Kwa nini ni muhimu / litafanyika wapi"
                               value="{{ old("family_goals.$i.why_where") }}"
                               class="border rounded p-2 md:col-span-2">
                    </div>
                @endfor
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Je, mzazi/mlezi ataweza kushiriki tathmini na mazoezi nyumbani?</label>
                <select name="guardian_can_participate" class="border rounded p-2 w-full">
                    <option value="">— Chagua —</option>
                    @foreach (['Ndiyo','Wakati mwingine','Tunahitaji mpango mwingine wa msaada'] as $o)
                        <option value="{{ $o }}" @selected(old('guardian_can_participate') === $o)>{{ $o }}</option>
                    @endforeach
                </select>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             STEP 8 — Nyaraka na Ridhaa
             ═══════════════════════════════════════════════════════════ --}}
        <section x-show="step === 8" x-transition class="space-y-4">
            <h2 class="text-xl font-semibold mb-2">8. Nyaraka na Ridhaa</h2>

            <fieldset class="border rounded p-3">
                <legend class="text-sm font-semibold px-2">Nyaraka unazoweza kuleta</legend>
                <div class="grid md:grid-cols-2 gap-2">
                    @foreach (['Picha ya mtoto','Cheti cha kuzaliwa','Kitambulisho cha mzazi/mlezi','Ripoti ya shule','Ripoti za daktari','Ripoti ya tathmini ya ulemavu','Mpango wa dawa/mzio','Barua ya rufaa'] as $doc)
                        <label class="text-sm">
                            <input type="checkbox" name="documents_provided[]" value="{{ $doc }}"
                                   @checked(in_array($doc, old('documents_provided', [])))>
                            {{ $doc }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="bg-blue-50 border border-blue-200 rounded p-4 text-sm">
                <p class="font-semibold mb-2">Ridhaa zinazohitajika:</p>
                <label class="block mb-2">
                    <input type="checkbox" name="consent_assessment" value="1"
                           @checked(old('consent_assessment')) required>
                    Naruhusu wataalamu wa Gabriella kufanya tathmini ya awali. *
                </label>
                <label class="block mb-2">
                    <input type="checkbox" name="consent_data_processing" value="1"
                           @checked(old('consent_data_processing')) required>
                    Ninaelewa taarifa zitahifadhiwa kwa siri na kutumika kwa huduma. *
                </label>
                <label class="block mb-2">
                    <input type="checkbox" name="consent_emergency_contact" value="1"
                           @checked(old('consent_emergency_contact')) required>
                    Ninaruhusu mawasiliano ya dharura kwa watu niliowataja. *
                </label>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Ruhusa ya ziada: kushirikiana na mtaalamu wa nje</label>
                <select name="external_agency_consent" class="border rounded p-2 w-full">
                    <option value="">— Chagua —</option>
                    @foreach (['Ninaruhusu','Siruhusu','Tuongee kila inapohitajika'] as $c)
                        <option value="{{ $c }}" @selected(old('external_agency_consent') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Jina la mzazi/mlezi (kama sahihi) *</label>
                <input type="text" name="guardian_signature_name" value="{{ old('guardian_signature_name') }}" required
                       class="border rounded p-2 w-full">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Jina la kijana (kama anaridhia)</label>
                <input type="text" name="youth_signature_name" value="{{ old('youth_signature_name') }}"
                       class="border rounded p-2 w-full">
            </div>
        </section>

        {{-- Navigation buttons --}}
        <div class="flex justify-between items-center mt-8 pt-4 border-t">
            <button type="button" @click="prev()" x-show="step > 1"
                    class="px-4 py-2 bg-gray-200 rounded font-semibold">← Nyuma</button>
            <div x-show="step === 1"></div>

            <button type="button" @click="next()" x-show="step < totalSteps"
                    class="px-4 py-2 bg-blue-600 text-white rounded font-semibold ml-auto">Endelea →</button>

            <button type="submit" x-show="step === totalSteps"
                    class="px-6 py-2 bg-green-600 text-white rounded font-semibold ml-auto">
                Wasilisha Maombi
            </button>
        </div>
    </form>
</div>

<script>
function applicationWizard() {
    return {
        step: 1,
        totalSteps: 8,
        stepLabels: ['Huduma','Mtoto','Mzazi','Afya','Tabia','ADL','Malengo','Ridhaa'],
        stepErrors: [],

        rules: {
            1: [
                { field: 'services_requested', label: 'Chagua huduma moja au zaidi', type: 'checkbox-group' },
            ],
            2: [
                { field: 'child_full_name', label: 'Majina kamili ya mtoto', type: 'text' },
                { field: 'child_dob', label: 'Tarehe ya kuzaliwa', type: 'text' },
                { field: 'child_gender', label: 'Jinsia', type: 'radio' },
            ],
            3: [
                { field: 'guardian_name', label: 'Jina la mzazi/mlezi', type: 'text' },
                { field: 'guardian_phone', label: 'Simu ya mzazi/mlezi', type: 'text' },
            ],
            4: [],
            5: [],
            6: [],
            7: [],
            8: [
                { field: 'consent_assessment', label: 'Ridhaa ya tathmini', type: 'checkbox' },
                { field: 'consent_data_processing', label: 'Ridhaa ya usindikaji wa taarifa', type: 'checkbox' },
                { field: 'consent_emergency_contact', label: 'Ridhaa ya mawasiliano ya dharura', type: 'checkbox' },
                { field: 'guardian_signature_name', label: 'Jina la mzazi/mlezi (sahihi)', type: 'text' },
            ],
        },

        next() {
            const errors = this.validateStep(this.step);
            if (errors.length > 0) {
                this.stepErrors = errors;
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }
            this.stepErrors = [];
            if (this.step < this.totalSteps) {
                this.step++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        prev() {
            this.stepErrors = [];
            if (this.step > 1) {
                this.step--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        validateStep(step) {
            const errors = [];
            const rules = this.rules[step] ?? [];

            for (const rule of rules) {
                if (rule.type === 'checkbox-group') {
                    const inputs = document.querySelectorAll(`[name="${rule.field}[]"]:checked`);
                    if (inputs.length === 0) errors.push(rule.label);
                } else if (rule.type === 'radio') {
                    const inputs = document.querySelectorAll(`[name="${rule.field}"]:checked`);
                    if (inputs.length === 0) errors.push(rule.label);
                } else if (rule.type === 'checkbox') {
                    const el = document.querySelector(`[name="${rule.field}"]`);
                    if (!el || !el.checked) errors.push(rule.label);
                } else {
                    const el = document.querySelector(`[name="${rule.field}"]`);
                    if (!el || !el.value.trim()) errors.push(rule.label);
                }
            }

            // Step 6: every ADL row must have a selection
            if (step === 6) {
                const adlRows = document.querySelectorAll('input[name^="adl_scores"]');
                const names  = new Set();
                adlRows.forEach(el => names.add(el.name));
                for (const name of names) {
                    const checked = document.querySelector(`[name="${name}"]:checked`);
                    if (!checked) {
                        errors.push('Jaza viwango vyote vya shughuli za kila siku (ADL)');
                        break;
                    }
                }
            }

            return errors;
        },

        onSubmit(e) {
            for (let s = 1; s <= this.totalSteps; s++) {
                const errors = this.validateStep(s);
                if (errors.length > 0) {
                    e.preventDefault();
                    this.step = s;
                    this.stepErrors = errors;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return false;
                }
            }
        },
    };
}
</script>
@endsection