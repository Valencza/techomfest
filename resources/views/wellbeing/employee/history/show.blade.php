@extends('wellbeing.layouts.employee')

@section('title', 'Check-in Details')
@section('page-title', 'Check-in Details')

@section('content')

    @php
        $assessment = $checkin->selfAssessment;
        $faceAnalysis = $checkin->faceAnalysis;

        $moodLabels = [
            1 => ['label' => 'Bad', 'emoji' => '😞', 'color' => '#A47E68', 'bg' => '#F8F0EC'],
            2 => ['label' => 'Not Good', 'emoji' => '😕', 'color' => '#A47E68', 'bg' => '#F8F0EC'],
            3 => ['label' => 'Okay', 'emoji' => '😐', 'color' => '#898568', 'bg' => '#F3F1E8'],
            4 => ['label' => 'Good', 'emoji' => '😊', 'color' => '#587A60', 'bg' => '#EDF3EC'],
            5 => ['label' => 'Very Good', 'emoji' => '😄', 'color' => '#72869A', 'bg' => '#EEF2F6'],
        ];

        $mood = $assessment && $assessment->mood_rating ? $moodLabels[$assessment->mood_rating] ?? null : null;

        $ratings = [
            'stress' => [
                'label' => 'Stress level',
                'value' => $assessment->stress_rating ?? null,
                'color' => '#A4B99F',
                'description' => 'Self-reported stress level',
            ],
            'energy' => [
                'label' => 'Energy level',
                'value' => $assessment->energy_rating ?? null,
                'color' => '#78947B',
                'description' => 'Self-reported energy level',
            ],
            'sleep' => [
                'label' => 'Sleep quality',
                'value' => $assessment->sleep_quality ?? null,
                'color' => '#B5AA83',
                'description' => 'Self-reported sleep quality',
            ],
        ];

        $isCompleted = $checkin->status === 'completed';
    @endphp


    {{-- PAGE HEADER --}}
    <section class="mb-8">

        {{-- BACK LINK --}}
        <a href="{{ route('wellbeing.employee.history') }}"
            class="group inline-flex items-center gap-2 text-xs font-medium text-[#78947B] hover:text-[#263B32] transition mb-6">

            <span
                class="w-7 h-7 rounded-lg  flex items-center justify-center transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5" />
                    <path d="m12 19-7-7 7-7" />
                </svg>
            </span>

            Kembali ke riwayat
        </a>

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">

            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#587A60]"></span>

                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#78947B]">
                        Perjalanan kesejahteraan Anda
                    </p>
                </div>

                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#263B32]">
                    Detail pemeriksaan kondisi
                </h1>

                <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
                    Tinjau sesi kesejahteraan dan refleksi pribadi Anda.
                </p>
            </div>

            {{-- SESSION STATUS --}}
            @if ($isCompleted)
                <span
                    class="inline-flex w-fit items-center gap-2 rounded-full bg-[#EDF3EC] px-3.5 py-2 text-[10px] font-semibold text-[#587A60]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                    Selesai
                </span>
            @else
                <span
                    class="inline-flex w-fit items-center gap-2 rounded-full bg-[#F8F2EE] px-3.5 py-2 text-[10px] font-semibold text-[#A47E68]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#A47E68]"></span>
                    Sedang berlangsung
                </span>
            @endif

        </div>
    </section>


    {{-- SESSION INFORMATION --}}
    <section class="bg-[#E8EFE7] border border-[#DDE7DB] rounded-2xl p-5 sm:p-7 mb-7 relative overflow-hidden">

        <div class="absolute -right-10 -top-10 w-36 h-36 rounded-full bg-white/20 pointer-events-none"></div>

        <div class="relative z-10">

            <div class="flex items-center gap-3 mb-6">
                <div class="w-9 h-9 rounded-xl bg-white/70 flex items-center justify-center text-[#587A60]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="17" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Informasi sesi
                    </h2>

                    <p class="text-[10px] text-[#718078] mt-0.5">
                        Informasi dasar mengenai sesi Anda
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                {{-- SESSION ID --}}
                <div class="bg-white/65 rounded-xl p-4">
                    <p class="text-[10px] font-medium text-[#718078]">
                        ID Sesi
                    </p>

                    <p class="text-sm font-semibold text-[#263B32] mt-2">
                        #{{ $checkin->id }}
                    </p>
                </div>

                {{-- DATE --}}
                <div class="bg-white/65 rounded-xl p-4">
                    <p class="text-[10px] font-medium text-[#718078]">
                        Tanggal
                    </p>

                    <p class="text-sm font-semibold text-[#263B32] mt-2">
                        {{ \Carbon\Carbon::parse($checkin->started_at)->format('d F Y') }}
                    </p>
                </div>

                {{-- TIME --}}
                <div class="bg-white/65 rounded-xl p-4">
                    <p class="text-[10px] font-medium text-[#718078]">
                        Waktu
                    </p>

                    <p class="text-sm font-semibold text-[#263B32] mt-2">
                        {{ \Carbon\Carbon::parse($checkin->started_at)->format('h:i A') }}
                    </p>
                </div>

            </div>
        </div>
    </section>


    {{-- DAILY MOOD --}}
    <section class="bg-white border border-[#E8EDE7] rounded-2xl p-5 sm:p-6 mb-5 hover:border-[#DDE7DB] transition">

        <div class="flex items-center gap-3 mb-6">

            <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                    <path d="M9 9h.01M15 9h.01" />
                </svg>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Suasana hati harian
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Perasaan Anda selama pemeriksaan kondisi ini
                </p>
            </div>

        </div>

        @if ($mood)
            <div class="rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center gap-5"
                style="background-color: {{ $mood['bg'] }};">

                <div class="w-16 h-16 shrink-0 rounded-2xl bg-white/70 flex items-center justify-center text-4xl shadow-sm">
                    {{ $mood['emoji'] }}
                </div>

                <div>
                    <p class="text-[10px] font-medium text-[#89948B] mb-1">
                        Suasana hati yang tercatat
                    </p>

                    <h3 class="text-xl font-semibold tracking-tight" style="color: {{ $mood['color'] }};">
                        {{ $mood['label'] }}
                    </h3>

                    <p class="text-[11px] text-[#89948B] mt-2 leading-relaxed">
                        Refleksi suasana hati pribadi Anda untuk sesi ini.
                    </p>
                </div>

                <div class="sm:ml-auto sm:self-start">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-white/70 px-3 py-1.5 text-[10px] font-medium"
                        style="color: {{ $mood['color'] }};">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        Tercatat
                    </span>
                </div>

            </div>
        @else
            <div class="rounded-xl bg-[#F7F9F6] border border-[#EDF0EC] p-5 flex items-center gap-4">
                <div class="w-10 h-10 shrink-0 rounded-xl bg-white flex items-center justify-center text-[#A0A9A1]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M9 9h.01M15 9h.01" />
                        <path d="M9 15h6" />
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#526257]">
                        Tidak ada penilaian suasana hati
                    </p>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Tidak ada penilaian suasana hati yang tercatat pada sesi ini.
                    </p>
                </div>
            </div>
        @endif

    </section>


    {{-- SELF ASSESSMENT --}}
    <section class="bg-white border border-[#E8EDE7] rounded-2xl p-5 sm:p-6 mb-5">

        <div class="flex items-center gap-3 mb-7">

            <div class="w-10 h-10 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="3" width="16" height="18" rx="2" />
                    <path d="M8 8h8M8 12h8M8 16h4" />
                </svg>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Penilaian Mandiri
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Penilaian kesejahteraan pribadi Anda
                </p>
            </div>

        </div>

        @if ($assessment)

            <div class="space-y-7">

                @foreach ($ratings as $rating)
                    <div>

                        <div class="flex items-center justify-between gap-3 mb-3">

                            <div>
                                <p class="text-xs font-semibold text-[#526257]">
                                    {{ $rating['label'] }}
                                </p>

                                <p class="text-[10px] text-[#A0A9A1] mt-1">
                                    {{ $rating['description'] }}
                                </p>
                            </div>

                            <div class="text-right shrink-0">
                                <p class="text-sm font-semibold text-[#263B32]">
                                    {{ $rating['value'] ?? '-' }}
                                    <span class="text-[10px] font-medium text-[#929B93]">/ 5</span>
                                </p>
                            </div>

                        </div>

                        {{-- RATING BAR --}}
                        <div class="w-full h-2.5 rounded-full bg-[#EDF0EC] overflow-hidden">

                            <div class="h-full rounded-full transition-all duration-500"
                                style="width: {{ $rating['value'] ? ($rating['value'] / 5) * 100 : 0 }}%; background-color: {{ $rating['color'] }};">
                            </div>

                        </div>

                        {{-- SCALE --}}
                        <div class="flex justify-between mt-2">
                            <span class="text-[9px] text-[#A0A9A1]">Rendah</span>
                            <span class="text-[9px] text-[#A0A9A1]">Sedang</span>
                            <span class="text-[9px] text-[#A0A9A1]">Tinggi</span>
                        </div>

                    </div>
                @endforeach

            </div>


            {{-- PERSONAL REFLECTION --}}
            <div class="mt-8 pt-6 border-t border-[#EDF0EC]">

                <div class="flex items-center gap-2 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="#78947B" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                    </svg>

                    <p class="text-xs font-semibold text-[#526257]">
                        Refleksi Pribadi
                    </p>
                </div>

                <div class="rounded-xl bg-[#F7F9F6] border border-[#EDF0EC] p-5">

                    <p class="text-xs leading-relaxed text-[#718078] whitespace-pre-line">
                        {{ $assessment->notes ?: 'No personal reflection provided.' }}
                    </p>

                </div>

            </div>
        @else
            <div class="rounded-xl bg-[#F7F9F6] border border-[#EDF0EC] p-5 flex items-center gap-4">

                <div class="w-10 h-10 shrink-0 rounded-xl bg-white flex items-center justify-center text-[#A0A9A1]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="4" y="3" width="16" height="18" rx="2" />
                        <path d="M8 8h8M8 12h8" />
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#526257]">
                        Tidak ada penilaian mandiri
                    </p>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Tidak ada penilaian mandiri yang tercatat pada sesi ini.
                    </p>
                </div>

            </div>

        @endif

    </section>


    {{-- FACE ANALYSIS --}}
    <section class="bg-white border border-[#E8EDE7] rounded-2xl p-5 sm:p-6 mb-5">

        <div class="flex items-center gap-3 mb-6">

            <div class="w-10 h-10 rounded-xl bg-[#EEF2F6] flex items-center justify-center text-[#72869A]">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="4" />
                    <circle cx="9" cy="10" r="1" />
                    <circle cx="15" cy="10" r="1" />
                    <path d="M8 15s1.5 2 4 2 4-2 4-2" />
                </svg>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Analisis wajah
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Analisis ekspresi wajah (opsional)
                </p>
            </div>

        </div>

        <div class="rounded-2xl bg-[#F7F9F6] border border-[#EDF0EC] p-5 sm:p-6">

            @if ($faceAnalysis)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                    <div class="flex items-start gap-3">

                        <div
                            class="w-10 h-10 shrink-0 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m9 12 2 2 4-4" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-[#263B32]">
                                Analisis tercatat
                            </p>

                            <p class="text-[11px] text-[#929B93] mt-1 leading-relaxed">
                                Metadata ekspresi wajah tersedia untuk sesi ini.
                            </p>
                        </div>

                    </div>

                    <span
                        class="inline-flex w-fit items-center gap-1.5 text-[10px] font-semibold text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1.5">

                        <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                        Tersedia
                    </span>

                </div>


                {{-- ANALYSIS DATA --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-6 pt-5 border-t border-[#E5EAE3]">

                    <div class="bg-white rounded-xl p-4">

                        <p class="text-[10px] font-medium text-[#929B93]">
                            Ekspresi terdeteksi
                        </p>

                        <p class="text-sm font-semibold text-[#263B32] mt-2">
                            {{ ucfirst(str_replace('_', ' ', $faceAnalysis->dominant_expression ?? '-')) }}
                        </p>

                    </div>

                    <div class="bg-white rounded-xl p-4">

                        <p class="text-[10px] font-medium text-[#929B93]">
                            Versi model
                        </p>

                        <p class="text-sm font-semibold text-[#263B32] mt-2">
                            {{ $faceAnalysis->model_version ?: 'Not specified' }}
                        </p>

                    </div>

                </div>
            @else
                <div class="flex items-start gap-4">

                    <div class="w-10 h-10 shrink-0 rounded-xl bg-white flex items-center justify-center text-[#A0A9A1]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="4" />
                            <path d="M9 9h.01M15 9h.01" />
                            <path d="M9 15h6" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-[#526257]">
                            Tidak ada analisis wajah
                        </p>

                        <p class="text-[11px] text-[#929B93] mt-2 leading-relaxed">
                            Analisis wajah dilewati atau tidak tersedia selama sesi ini.
                        </p>
                    </div>

                </div>
            @endif

        </div>

        {{-- DISCLAIMER --}}
        <div class="flex items-start gap-2.5 mt-5">

            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="#A0A9A1" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                class="shrink-0 mt-0.5">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 8v4M12 16h.01" />
            </svg>

            <p class="text-[10px] text-[#A0A9A1] leading-relaxed">
                Facial expression analysis is optional and does not determine
                or diagnose a person's mental health or wellbeing condition.
            </p>

        </div>

    </section>


    {{-- RECOMMENDATIONS --}}
    <section class="bg-white border border-[#E8EDE7] rounded-2xl p-5 sm:p-6 mb-8">

        <div class="flex items-center gap-3 mb-6">

            <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z" />
                    <path d="m19 16 1 2 2 1-2 1-1 2-1-2-2-1 2-1 1-2Z" />
                </svg>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Rekomendasi yang diterima
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Saran yang terkait dengan sesi ini
                </p>
            </div>

        </div>


        <div class="space-y-3">

            @forelse($checkin->recommendations as $item)
                <div
                    class="group flex items-start gap-4 p-4 sm:p-5 rounded-xl bg-[#F7F9F6] border border-[#EDF0EC] hover:border-[#DDE7DB] hover:bg-[#F4F7F3] transition duration-200">

                    {{-- RECOMMENDATION ICON --}}
                    <div
                        class="w-10 h-10 shrink-0 rounded-xl bg-white border border-[#E8EDE7] flex items-center justify-center text-[#587A60]">

                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z" />
                        </svg>

                    </div>

                    <div class="min-w-0 flex-1">

                        <p class="text-xs font-semibold text-[#263B32] leading-relaxed">
                            {{ $item->recommendation->title ?? 'Recommendation unavailable' }}
                        </p>

                        <p class="text-[11px] text-[#89948B] mt-2 leading-relaxed">
                            {{ $item->recommendation->description ?? 'No description available.' }}
                        </p>

                        @if ($item->explanation)
                            <div class="flex items-start gap-2 mt-3 pt-3 border-t border-[#E5EAE3]">

                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                    viewBox="0 0 24 24" fill="none" stroke="#78947B" stroke-width="1.7"
                                    stroke-linecap="round" stroke-linejoin="round" class="shrink-0 mt-0.5">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 11v5M12 8h.01" />
                                </svg>

                                <p class="text-[10px] text-[#78947B] leading-relaxed">
                                    {{ $item->explanation }}
                                </p>

                            </div>
                        @endif

                    </div>

                </div>

            @empty

                <div class="rounded-xl bg-[#F7F9F6] border border-[#EDF0EC] p-8 text-center">

                    <div
                        class="w-11 h-11 mx-auto rounded-xl bg-white flex items-center justify-center text-[#A0A9A1] mb-4">

                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z" />
                        </svg>

                    </div>

                    <p class="text-xs font-semibold text-[#526257]">
                        Belum ada rekomendasi
                    </p>

                    <p class="text-[11px] text-[#929B93] mt-2">
                        Tidak ada rekomendasi yang tercatat pada sesi ini.
                    </p>

                </div>
            @endforelse

        </div>

    </section>


    {{-- FOOTER --}}
    <footer
        class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row sm:items-center justify-between gap-3">

        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <a href="{{ route('wellbeing.employee.history') }}"
            class="group inline-flex items-center gap-2 text-[10px] font-semibold text-[#64866B] hover:text-[#263B32] transition">

            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>

            Kembali to my history
        </a>

    </footer>

@endsection