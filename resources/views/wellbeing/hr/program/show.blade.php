@extends('wellbeing.layouts.hr')
@section('title', 'Program Detail')
@section('page-title', 'Program Detail')
@section('content')
<div class="space-y-6">
    <a href="{{ route('wellbeing.hr.programs') }}" class="text-sm text-[#426B50]">← Kembali ke program</a>
    @if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>@endif
    <section class="rounded-2xl border border-[#E9EDE8] bg-white p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-semibold text-[#263B32]">{{ $program->title }}</h1><span class="rounded-full bg-[#EDF3EC] px-3 py-1 text-xs">{{ ucfirst($program->status) }}</span>
        </div>
        <p class="mt-3 whitespace-pre-line text-sm text-gray-600">{{ $program->description }}</p>
        <p class="mt-4 text-xs text-gray-500">{{ \Carbon\Carbon::parse($program->start_date)->format('d M Y') }} — {{ \Carbon\Carbon::parse($program->end_date)->format('d M Y') }}</p>
    </section>
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([['Pendaftar', $participantCount], ['Hadir', $attendedCount], ['Kehadiran', $attendanceRate.'%'], ['Rata-rata rating', $showEvaluationStats ? number_format((float)$averageRating, 1).'/5' : 'Belum tersedia']] as [$label,$value])
        <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5">
            <p class="text-xs text-gray-500">{{ $label }}</p>
            <p class="mt-3 text-2xl font-semibold text-[#263B32]">{{ $value }}</p>
        </div>
        @endforeach
    </section>
    <section class="rounded-2xl border border-[#E9EDE8] bg-white p-6">
        <h2 class="font-semibold text-[#263B32]">Daftar peserta dan kehadiran</h2>
        @if(session('success'))<p class="mt-2 text-sm text-green-700">{{ session('success') }}</p>@endif
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b text-xs text-gray-500">
                        <th class="py-3">Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $participant)
                    <tr class="border-b">
                        <td class="py-3">{{ $participant->user->name ?? 'Akun tidak tersedia' }}</td>
                        <td>{{ $participant->user->email ?? '-' }}</td>
                        <td>{{ ucfirst($participant->status) }}</td>
                        <td>
                            <form method="POST" action="{{ route('wellbeing.hr.programs.attendance', [$program->id, $participant->id]) }}" class="flex items-center gap-2">@csrf @method('PATCH')
                                <select name="status" class="rounded-lg border-gray-300 text-xs">
                                    <option value="registered" @selected($participant->status==='registered')>Terdaftar</option>
                                    <option value="attended" @selected($participant->status==='attended')>Hadir</option>
                                    <option value="cancelled" @selected($participant->status==='cancelled')>Batal</option>
                                </select>
                                <button class="rounded-lg bg-[#426B53] px-3 py-2 text-xs text-white">Simpan</button>
                            </form>
                        </td>
                    </tr>
                    @empty<tr>
                        <td colspan="4" class="py-5 text-center text-gray-500">Belum ada peserta.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="rounded-2xl border border-[#E9EDE8] bg-white p-6">
        <h2 class="font-semibold text-[#263B32]">Evaluasi program</h2>
        @if($showEvaluationStats)
        <p class="mt-2 text-sm text-gray-600">Rata-rata rating ditampilkan secara agregat dari {{ $evaluationCount }} respons. Identitas dan komentar individual tidak ditampilkan kepada HR.</p>
        @else
        <p class="mt-2 text-sm text-gray-600">Statistik evaluasi disembunyikan sampai terkumpul minimal 10 respons untuk menjaga privasi peserta. Respons saat ini: {{ $evaluationCount }}.</p>
        @endif
    </section>
</div>
@endsection