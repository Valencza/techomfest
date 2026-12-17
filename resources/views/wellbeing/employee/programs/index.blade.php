@extends('wellbeing.layouts.employee')
@section('title', 'Wellbeing Programs')
@section('page-title', 'Wellbeing Programs')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-semibold text-[#263B32]">Wellbeing Programs</h1>
        <p class="mt-1 text-sm text-gray-500">Temukan kegiatan wellbeing yang diselenggarakan organisasimu.</p>
    </div>
    @if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>@endif
    <form method="GET" class="flex flex-wrap gap-3 rounded-xl bg-white border p-4">
        <input name="search" value="{{ request('search') }}" placeholder="Cari program..." class="rounded-lg border-gray-300 text-sm">
        <select name="status" class="rounded-lg border-gray-300 text-sm">
            <option value="">Semua status</option>@foreach(['upcoming'=>'Akan datang','active'=>'Berlangsung','completed'=>'Selesai'] as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach
        </select>
        <button class="rounded-lg bg-[#426B53] px-4 py-2 text-sm text-white">Terapkan</button>
    </form>
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($programs as $program)
        <article class="rounded-2xl border border-[#E9EDE8] bg-white p-5">
            <div class="flex items-center justify-between gap-2"><span class="rounded-full bg-[#EDF3EC] px-3 py-1 text-xs">{{ ucfirst($program->status) }}</span>@if($program->participants->isNotEmpty())<span class="text-xs text-green-700">Terdaftar</span>@endif</div>
            <h2 class="mt-4 text-lg font-semibold text-[#263B32]">{{ $program->title }}</h2>
            <p class="mt-2 line-clamp-3 text-sm text-gray-600">{{ $program->description }}</p>
            <p class="mt-4 text-xs text-gray-500">{{ $program->start_date->format('d M Y') }} – {{ $program->end_date->format('d M Y') }}</p>
            <a href="{{ route('wellbeing.employee.programs.show', $program->id) }}" class="mt-5 inline-flex rounded-lg bg-[#426B53] px-4 py-2 text-sm text-white">Lihat detail</a>
        </article>
        @empty<div class="col-span-full rounded-xl border bg-white p-8 text-center text-sm text-gray-500">Belum ada program yang tersedia.</div>@endforelse
    </div>
    {{ $programs->links() }}
</div>
@endsection