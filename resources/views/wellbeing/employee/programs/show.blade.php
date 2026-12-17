@extends('wellbeing.layouts.employee')
@section('title', 'Detail Program')
@section('page-title', 'Detail Program')
@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    <a href="{{ route('wellbeing.employee.programs') }}" class="text-sm text-[#426B53]">← Kembali ke program</a>
    @if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <section class="rounded-2xl border bg-white p-6"><span class="rounded-full bg-[#EDF3EC] px-3 py-1 text-xs">{{ ucfirst($program->status) }}</span>
        <h1 class="mt-4 text-2xl font-semibold">{{ $program->title }}</h1>
        <p class="mt-3 whitespace-pre-line text-sm text-gray-600">{{ $program->description }}</p>
        <p class="mt-4 text-xs text-gray-500">{{ $program->start_date->format('d M Y') }} – {{ $program->end_date->format('d M Y') }}</p>
        @if(!$participation && in_array($program->status, ['upcoming','active']))<form method="POST" action="{{ route('wellbeing.employee.programs.register', $program->id) }}" class="mt-6">@csrf<button class="rounded-lg bg-[#426B53] px-5 py-3 text-sm text-white">Daftar program</button></form>
        @elseif($participation)<div class="mt-6 rounded-xl bg-gray-50 p-4 text-sm">Status keikutsertaan: <strong>{{ ucfirst($participation->status) }}</strong></div>@if($participation->status==='registered' && $program->start_date->isFuture())<form method="POST" action="{{ route('wellbeing.employee.programs.cancel', $program->id) }}" class="mt-3">@csrf @method('DELETE')<button class="text-sm text-red-600">Batalkan pendaftaran</button></form>@endif
        @endif
    </section>
    @if($participation && $participation->status==='attended')
    <section class="rounded-2xl border bg-white p-6">
        <h2 class="font-semibold">Evaluasi program</h2>@if($evaluation)<p class="mt-2 text-sm text-green-700">Evaluasi kamu sudah dikirim. Kamu dapat memperbaruinya di bawah.</p>@endif
        <form method="POST" action="{{ route('wellbeing.employee.programs.evaluate', $program->id) }}" class="mt-4 space-y-4">@csrf
            <label class="block text-sm">Rating (1–5)<select name="rating" required class="mt-1 block w-full rounded-lg border-gray-300">@for($i=5;$i>=1;$i--)<option value="{{ $i }}" @selected(old('rating', $evaluation->rating ?? '')==$i)>{{ $i }} — {{ $i===5?'Sangat baik':($i===1?'Kurang baik':'') }}</option>@endfor</select></label>
            <label class="block text-sm">Masukan (opsional)<textarea name="feedback" rows="4" maxlength="2000" class="mt-1 block w-full rounded-lg border-gray-300">{{ old('feedback', $evaluation->feedback ?? '') }}</textarea></label>
            <button class="rounded-lg bg-[#426B53] px-5 py-3 text-sm text-white">Kirim evaluasi</button>
        </form>
    </section>
    @endif
</div>
@endsection