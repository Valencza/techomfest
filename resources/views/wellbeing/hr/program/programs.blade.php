@extends('wellbeing.layouts.hr')
@section('title', 'Wellbeing Programs')
@section('page-title', 'Wellbeing Programs')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-[#78947B]">Workplace Initiatives</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#263B32]">Wellbeing Programs</h1>
            <p class="mt-2 text-sm text-gray-500">Buat dan kelola kegiatan wellbeing untuk anggota organisasi.</p>
        </div><a href="#create-program" class="rounded-xl bg-[#263B32] px-5 py-3 text-sm font-semibold text-white">＋ Create Program</a>
    </div>
    @if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([['Total programs',$totalPrograms],['Active programs',$activePrograms],['Upcoming programs',$upcomingPrograms],['Completed programs',$completedPrograms]] as [$label,$value])<div class="rounded-2xl border border-[#E9EDE8] bg-white p-5">
            <p class="text-xs text-gray-500">{{ $label }}</p>
            <p class="mt-3 text-2xl font-semibold text-[#263B32]">{{ $value }}</p>
        </div>@endforeach
    </div>
    <section id="create-program" class="rounded-2xl border border-[#E9EDE8] bg-white p-6">
        <h2 class="font-semibold text-[#263B32]">Create new program</h2>
        <form method="POST" action="{{ route('wellbeing.hr.programs.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">@csrf
            <div class="md:col-span-2"><label class="mb-1 block text-xs font-medium">Program title</label><input name="title" value="{{ old('title') }}" required maxlength="255" class="w-full rounded-xl border-gray-200 text-sm" placeholder="Contoh: Mindfulness Session"></div>
            <div class="md:col-span-2"><label class="mb-1 block text-xs font-medium">Description</label><textarea name="description" rows="3" required class="w-full rounded-xl border-gray-200 text-sm" placeholder="Jelaskan tujuan dan aktivitas program">{{ old('description') }}</textarea></div>
            <div><label class="mb-1 block text-xs font-medium">Start date</label><input type="date" name="start_date" value="{{ old('start_date') }}" required class="w-full rounded-xl border-gray-200 text-sm"></div>
            <div><label class="mb-1 block text-xs font-medium">End date</label><input type="date" name="end_date" value="{{ old('end_date') }}" required class="w-full rounded-xl border-gray-200 text-sm"></div>
            <div class="md:col-span-2 flex justify-end"><button class="rounded-xl bg-[#426B50] px-5 py-3 text-sm font-semibold text-white">Save Program</button></div>
        </form>
    </section>
    <section class="rounded-2xl border border-[#E9EDE8] bg-white p-6">
        <div class="mb-5">
            <h2 class="font-semibold text-[#263B32]">Program list</h2>
            <p class="mt-1 text-xs text-gray-500">Program hanya menampilkan data dari organisasi HR yang sedang login.</p>
        </div>
        <form method="GET" class="mb-5 grid gap-3 sm:grid-cols-3"><input name="search" value="{{ request('search') }}" placeholder="Search program title" class="rounded-xl border-gray-200 text-sm"><select name="status" class="rounded-xl border-gray-200 text-sm">
                <option value="">All statuses</option>@foreach(['upcoming','active','completed'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach
            </select><button class="rounded-xl bg-[#263B32] px-4 py-2 text-sm text-white">Apply filter</button></form>
        <div class="space-y-4">
            @forelse($programs as $program)
            <article class="rounded-xl border border-gray-100 p-4">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold text-[#263B32]">{{ $program->title }}</h3><span class="rounded-full bg-[#EDF3EC] px-3 py-1 text-xs text-[#52765A]">{{ ucfirst($program->status) }}</span>
                        </div>
                        <p class="mt-2 whitespace-pre-line text-sm text-gray-600">{{ $program->description }}</p>
                        <p class="mt-3 text-xs text-gray-500">{{ \Carbon\Carbon::parse($program->start_date)->format('d M Y') }} — {{ \Carbon\Carbon::parse($program->end_date)->format('d M Y') }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2"><a href="{{ route('wellbeing.hr.programs.show',$program) }}" class="rounded-lg border border-gray-200 px-3 py-2 text-xs">Detail</a><button type="button" onclick="document.getElementById('edit-program-{{ $program->id }}').classList.toggle('hidden')" class="rounded-lg border border-gray-200 px-3 py-2 text-xs">Edit</button>
                        <form method="POST" action="{{ route('wellbeing.hr.programs.destroy',$program) }}" onsubmit="return confirm('Hapus program ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-100 px-3 py-2 text-xs text-red-600">Delete</button></form>
                    </div>
                </div>
                <form id="edit-program-{{ $program->id }}" method="POST" action="{{ route('wellbeing.hr.programs.update',$program) }}" class="mt-4 hidden rounded-xl bg-gray-50 p-4">@csrf @method('PUT')<div class="grid gap-3 md:grid-cols-2"><input name="title" value="{{ $program->title }}" required class="rounded-lg border-gray-200 text-sm"><textarea name="description" rows="2" required class="rounded-lg border-gray-200 text-sm md:col-span-2">{{ $program->description }}</textarea><input type="date" name="start_date" value="{{ \Carbon\Carbon::parse($program->start_date)->format('Y-m-d') }}" required class="rounded-lg border-gray-200 text-sm"><input type="date" name="end_date" value="{{ \Carbon\Carbon::parse($program->end_date)->format('Y-m-d') }}" required class="rounded-lg border-gray-200 text-sm">
                        <div class="md:col-span-2 flex justify-end"><button class="rounded-lg bg-[#426B50] px-4 py-2 text-xs font-semibold text-white">Update Program</button></div>
                    </div>
                </form>
            </article>
            @empty<div class="rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-500">Belum ada program. Buat program pertama untuk organisasi ini.</div>@endforelse
        </div>
        <div class="mt-5">{{ $programs->links() }}</div>
    </section>
</div>
@endsection