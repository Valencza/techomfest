@extends('wellbeing.layouts.hr')

@section('title', 'HR Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- WELCOME --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Kesejahteraan Organisasi
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Selamat datang di ruang kerja SDM Anda.
        </h1>

        <p class="text-sm text-[#89948B] mt-2">
            Pantau kesejahteraan organisasi dan partisipasi karyawan.
        </p>
    </section>


    {{-- OVERVIEW BANNER --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">
        <div class="relative z-10 max-w-xl">

            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Ringkasan Organisasi
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Mewujudkan lingkungan kerja yang lebih sehat.
            </h2>

            <p class="text-sm text-[#718078] mt-2 leading-relaxed max-w-md">
                Understand employee participation, observe organizational
                wellbeing trends, and support a healthier work environment.
            </p>

        </div>

        <div class="absolute -right-10 -bottom-20 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>
        <div class="absolute right-16 -bottom-16 w-40 h-40 rounded-full bg-white/20 hidden sm:block"></div>
    </section>


    {{-- ORGANIZATION OVERVIEW --}}
    <section class="mb-8">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Ringkasan Organisasi
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Ringkasan kegiatan kesejahteraan organisasi.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- TOTAL EMPLOYEES --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total Karyawan
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5"> {{ $totalEmployees }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Anggota organisasi terdaftar
                </p>
            </div>


            {{-- PARTICIPATION --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Partisipasi Pemeriksaan Kondisi
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <i data-lucide="chart-no-axes-column" class="w-4 h-4"></i>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalEmployees > 0 ? round(($totalCheckins / $totalEmployees) * 100) : 0 }}%
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Tingkat Partisipasi
                </p>
            </div>


            {{-- TOTAL CHECK-INS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total Pemeriksaan Kondisi
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <i data-lucide="activity" class="w-4 h-4"></i>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalCheckins }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Sesi pemeriksaan kondisi tercatat
                </p>
            </div>


            {{-- WELLBEING PROGRAMS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Program Kesejahteraan
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5"> {{ $totalPrograms }}</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Program organisasi yang tersedia
                </p>
            </div>
        </div>
    </section>

    {{-- ANALYTICS --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">
        {{-- WELLBEING TRENDS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between mb-6">

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Tren Kesejahteraan
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Tren penilaian mandiri secara gabungan
                    </p>
                </div>

                <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                    Bulanan
                </span>
            </div>

            <div class="h-[190px] overflow-y-auto px-4 py-3 bg-[#F8FAF7] rounded-xl">
                @if ($monthlyTrends->isNotEmpty())
                    <div class="space-y-5">
                        @foreach ($monthlyTrends as $trend)
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-xs font-semibold text-[#526257]">
                                        {{ \Carbon\Carbon::parse($trend->month)->translatedFormat('M Y') }}
                                    </p>

                                    <p class="text-[10px] text-[#9AA39B]">
                                        {{ $trend->total }} assessments
                                    </p>
                                </div>

                                <div class="grid grid-cols-4 gap-3 text-center">

                                    <div>
                                        <p class="text-[10px] text-[#929B93]">Suasana Hati</p>
                                        <p class="text-sm font-semibold text-[#78947B]">
                                            {{ number_format($trend->mood, 1) }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-[10px] text-[#929B93]">Stres</p>
                                        <p class="text-sm font-semibold text-[#C59B83]">
                                            {{ number_format($trend->stress, 1) }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-[10px] text-[#929B93]">Energi</p>
                                        <p class="text-sm font-semibold text-[#A4B99F]">
                                            {{ number_format($trend->energy, 1) }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-[10px] text-[#929B93]">Tidur</p>
                                        <p class="text-sm font-semibold text-[#8B8967]">
                                            {{ number_format($trend->sleep, 1) }}
                                        </p>
                                    </div>

                                </div>
                            </div>
                            @if (!$loop->last)
                                <div class="border-b border-[#E9EDE8]"></div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="h-full flex flex-col items-center justify-center text-center">
                        <div class="w-11 h-11 rounded-full bg-[#EDF3EC] flex items-center justify-center mb-3">
                            <i data-lucide="chart-no-axes-combined" class="w-5 h-5 text-[#78947B]"></i>
                        </div>

                        <p class="text-xs font-semibold text-[#526257]">
                            Data tren belum tersedia
                        </p>

                        <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[230px] leading-relaxed">
                            Organisasial trends will appear here when sufficient
                            aggregated check-in data is available.
                        </p>
                    </div>
                @endif
            </div>
        </div>


        {{-- MOOD DISTRIBUTION --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Distribusi Suasana Hati
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Data gabungan suasana hati karyawan
                    </p>
                </div>

                <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                    <i data-lucide="sun" class="w-4 h-4"></i>
                </div>
            </div>
            @php
                $moods = [
                    ['label' => 'Very good', 'color' => 'bg-[#78947B]'],
                    ['label' => 'Good', 'color' => 'bg-[#A4B99F]'],
                    ['label' => 'Okay', 'color' => 'bg-[#C5B98D]'],
                    ['label' => 'Not good', 'color' => 'bg-[#C59B83]'],
                    ['label' => 'Bad', 'color' => 'bg-[#B77F7F]'],
                ];
            @endphp

            <div class="space-y-5">
                @foreach ($moods as $mood)
                    @php
                        $count = $moodDistribution[$mood['label']] ?? 0;
                        $percentage = $moodPercentages[$mood['label']] ?? 0;
                    @endphp

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs text-[#718078]">
                                {{ $mood['label'] }}
                            </p>

                            <p class="text-[10px] text-[#A0A9A1]">
                                {{ $count }} ({{ $percentage }}%)
                            </p>
                        </div>

                        <div class="w-full h-2 rounded-full bg-[#EDF0EC] overflow-hidden">
                            <div class="h-full {{ $mood['color'] }} rounded-full transition-all duration-500"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- LOWER CONTENT --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5">
        {{-- ORGANIZATION INSIGHTS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Wawasan Organisasi
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Temuan utama dari data organisasi
                    </p>
                </div>

                <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="min-h-[160px] px-2 py-5">
                @if (count($organizationInsights) > 0)
                    <div class="space-y-4">
                        @foreach ($organizationInsights as $insight)
                            <div class="flex items-start gap-3 p-4 rounded-xl bg-[#F8FAF7]">

                                <div class="w-8 h-8 shrink-0 rounded-lg bg-[#EDF3EC] flex items-center justify-center">
                                    <i data-lucide="sparkles" class="w-4 h-4 text-[#78947B]"></i>
                                </div>

                                <div>
                                    <p class="text-xs font-semibold text-[#526257]">
                                        {{ $insight['title'] }}
                                    </p>

                                    <p class="text-[11px] text-[#929B93] mt-2 leading-relaxed">
                                        {{ $insight['description'] }}
                                    </p>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="min-h-[280px] flex flex-col items-center justify-center text-center px-4 translate-y-8">
                        <div class="w-12 h-12 rounded-2xl bg-[#F3F6F2] flex items-center justify-center mb-4">
                            <i data-lucide="chart-no-axes-combined" class="w-5 h-5 text-[#78947B]"></i>
                        </div>

                        <p class="text-xs font-semibold text-[#526257]">
                            Wawasan belum tersedia
                        </p>

                        <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[250px] leading-relaxed">
                            Organisasi-level insights will be generated
                            when sufficient aggregated data is available.
                        </p>
                    </div>
                @endif
            </div>
        </div>


        {{-- WELLBEING PROGRAMS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Program Kesejahteraan
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Inisiatif kesejahteraan organisasi
                    </p>
                </div>

                <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="min-h-[160px] px-2 py-5">
                @if ($programs->isNotEmpty())
                    <div class="space-y-4">
                        @foreach ($programs as $program)
                            <div class="p-4 rounded-xl bg-[#F8FAF7] border border-[#E9EDE8]">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-semibold text-[#263B32]">
                                            {{ $program->title }}
                                        </p>

                                        <p class="text-[11px] text-[#929B93] mt-2 leading-relaxed">
                                            {{ $program->description ?? 'Organization wellbeing initiative' }}
                                        </p>
                                    </div>
                                    <span
                                        class="text-[10px] px-2 py-1 rounded-full
                                         {{ $program->status === 'active' ? 'bg-[#EDF3EC] text-[#587A60]' : 'bg-[#F1F0E9] text-[#8B8967]' }}">
                                        {{ ucfirst($program->status) }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-4 mt-4 text-[10px] text-[#929B93]">
                                    @if ($program->start_date)
                                        <span>
                                            Start:
                                            {{ \Carbon\Carbon::parse($program->start_date)->format('d M Y') }}
                                        </span>
                                    @endif

                                    @if ($program->end_date)
                                        <span>
                                            End:
                                            {{ \Carbon\Carbon::parse($program->end_date)->format('d M Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="min-h-[160px] flex flex-col items-center justify-center text-center px-4">
                        <div class="w-12 h-12 rounded-full bg-[#F3F6F2] flex items-center justify-center mb-4">
                            <i data-lucide="plus" class="w-5 h-5 text-[#78947B]"></i>
                        </div>

                        <p class="text-xs font-semibold text-[#526257]">
                            Belum ada program
                        </p>

                        <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[250px] leading-relaxed">
                            Kesejahteraan Organisasi programs will appear here
                            once they have been created.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>


    {{-- PRIVACY NOTICE --}}
    <section class="mt-8 bg-[#F3F6F2] border border-[#E3EAE1] rounded-xl p-4 flex items-start gap-3">
        <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center text-[#587A60]">
            <i data-lucide="shield-check" class="w-4 h-4"></i>
        </div>
        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Privasi karyawan adalah hal penting
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                This dashboard displays aggregated organizational information.
                Individual self-assessments, personal notes, and facial expression
                analysis are private and are not accessible through the HR dashboard.
            </p>
        </div>
    </section>


    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row justify-between gap-2">
        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <p class="text-[10px] text-[#A0A9A1]">
            Bersama-sama mendukung lingkungan kerja yang lebih sehat.
        </p>
    </footer>
@endsection
