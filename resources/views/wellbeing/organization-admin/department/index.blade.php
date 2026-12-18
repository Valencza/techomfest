@extends('wellbeing.layouts.organization-admin')

@section('title', 'Departments')
@section('page-title', 'Departments')

@section('content')

    {{-- FLASH MESSAGE --}}
    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-100 bg-emerald-50 px-5 py-4">
            <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m5 12 4 4L19 6" />
                </svg>
            </div>
            <p class="text-xs font-medium text-emerald-800">
                {{ session('success') }}
            </p>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-red-100 bg-red-50 px-5 py-4">
            <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center">
                <svg class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4M12 16h.01" />
                </svg>
            </div>
            <p class="text-xs font-medium text-red-700">
                {{ session('error') }}
            </p>
        </div>
    @endif


    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[10px] font-semibold tracking-[0.16em] uppercase text-[#78947B] mb-3">
            Struktur Organisasi
        </p>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
            <div>
                <h1 class="text-2xl sm:text-[30px] font-semibold tracking-tight text-[#263B32]">
                    Departemen
                </h1>

                <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
                    Atur tim dan kelola struktur departemen organisasi Anda.
                </p>
            </div>

            <a href="{{ route('wellbeing.admin.departments.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white shadow-sm hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-800/15 transition">

                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>

                Tambah Departemen
            </a>
        </div>
    </section>


    {{-- INTRO BANNER --}}
    {{-- BANNER ASLI TIDAK DIUBAH --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">

        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Pengelolaan Departemen
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Bangun struktur lingkungan kerja yang tertata dengan baik.
            </h2>

            <p class="text-sm text-[#718078] mt-3 leading-relaxed max-w-xl">
                Kelola Departemen, organize team structures, and
                maintain a clear organizational directory.
            </p>
        </div>

        <div class="absolute -right-12 -bottom-24 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>

    </section>


    {{-- DEPARTMENT STATISTICS --}}
    <section class="mb-8">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-5">
            <div>
                <h2 class="text-base font-semibold text-[#263B32]">
                    Ringkasan Departemen
                </h2>

                <p class="text-xs text-[#929B93] mt-1">
                    Ringkasan struktur departemen organisasi Anda.
                </p>
            </div>

            <span class="text-[10px] text-[#929B93]">
                Ringkasan Organisasi
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

            {{-- TOTAL DEPARTMENTS --}}
            <div
                class="group bg-white border border-[#E6EBE5] rounded-2xl p-5 sm:p-6 hover:border-[#CFDCCB] hover:shadow-sm transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total Departemen
                    </p>

                    <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-emerald-800">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <path d="M8 8h8M8 12h8M8 16h4" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $totalDepartments }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-2">
                    Seluruh departemen terdaftar
                </p>
            </div>


            {{-- ACTIVE DEPARTMENTS --}}
            <div
                class="group bg-white border border-[#E6EBE5] rounded-2xl p-5 sm:p-6 hover:border-[#CFDCCB] hover:shadow-sm transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Departemen Aktif
                    </p>

                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-800">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="m8 12 2.5 2.5L16 9" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $activeDepartments }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-2">
                    Departemen yang sedang aktif
                </p>
            </div>


            {{-- TOTAL MEMBERS --}}
            <div
                class="group bg-white border border-[#E6EBE5] rounded-2xl p-5 sm:p-6 hover:border-[#CFDCCB] hover:shadow-sm transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Anggota yang Ditugaskan
                    </p>

                    <div class="w-10 h-10 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="8" r="3" />
                            <path d="M3 20v-2a6 6 0 0 1 12 0v2" />
                            <path d="M16 5.5a3 3 0 0 1 0 5.8M19 14a5 5 0 0 1 2 4v2" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $totalMembers }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-2">
                    Anggota di seluruh departemen
                </p>
            </div>

        </div>

    </section>


    {{-- DEPARTMENT DIRECTORY --}}
    <section class="bg-white border border-[#E6EBE5] rounded-2xl shadow-sm overflow-hidden">

        {{-- SECTION HEADER --}}
        <div class="px-5 sm:px-7 pt-6 pb-5 border-b border-[#EDF0EC]">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Daftar Departemen
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1.5">
                        Lihat dan kelola departemen dalam organisasi Anda.
                    </p>
                </div>

                <span
                    class="inline-flex items-center gap-2 text-[10px] font-semibold text-emerald-800 bg-emerald-50 border border-emerald-100 rounded-full px-3 py-1.5 w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-700"></span>
                    Semua Departemen
                </span>

            </div>
        </div>


        {{-- SEARCH AND FILTER --}}
        <div class="px-5 sm:px-7 py-5">
            <form method="GET" action="{{ route('wellbeing.admin.departments.index') }}"
                class="flex flex-col sm:flex-row gap-3">

                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#9AA49B]" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari department name..."
                        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] pl-11 pr-4 py-3 text-xs text-[#526257] placeholder:text-[#A0A9A1] focus:bg-white focus:border-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-800/10 transition">
                </div>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-800/15 transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('wellbeing.admin.departments.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E3EAE1] bg-white px-5 py-3 text-xs font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                        Atur Ulang
                    </a>
                @endif
            </form>
        </div>


        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left">

                <thead>
                    <tr class="bg-[#FAFBF9] border-y border-[#EDF0EC]">
                        <th class="py-4 px-6 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93]">
                            Departemen
                        </th>

                        <th class="py-4 px-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93]">
                            Kode Departemen
                        </th>

                        <th class="py-4 px-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93]">
                            Kepala Departemen
                        </th>

                        <th class="py-4 px-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93]">
                            Anggota
                        </th>

                        <th class="py-4 px-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93]">
                            Status
                        </th>

                        <th
                            class="py-4 px-6 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93] text-right">
                            Tindakan
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($departments as $department)
                        <tr class="border-b border-[#F0F3EF] last:border-b-0 hover:bg-[#FAFBF9] transition">

                            {{-- DEPARTMENT --}}
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 shrink-0 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-emerald-800">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="16" rx="2" />
                                            <path d="M8 8h8M8 12h8M8 16h4" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <div class="text-xs font-semibold text-[#35483B]">
                                            {{ $department->name }}
                                        </div>

                                        <div class="text-[10px] text-[#A0A9A1] mt-1">
                                            {{ $department->organization->name ?? '—' }}
                                        </div>
                                    </div>
                                </div>
                            </td>


                            {{-- DEPARTMENT CODE --}}
                            <td class="py-4 px-4">
                                <span
                                    class="inline-flex items-center rounded-lg border border-[#E3EAE1] bg-[#F7F9F6] px-2.5 py-1.5 text-[10px] font-medium text-[#587A60]">
                                    DEP-{{ str_pad($department->id, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>


                            {{-- HEAD OF DEPARTMENT --}}
                            <td class="py-4 px-4">
                                <span class="text-[11px] text-[#A0A9A1]">
                                    —
                                </span>
                            </td>


                            {{-- MEMBERS --}}
                            <td class="py-4 px-4">
                                <span
                                    class="inline-flex items-center justify-center min-w-8 rounded-lg bg-[#F3F6F2] px-2.5 py-1.5 text-xs font-semibold text-[#526257]">
                                    {{ $department->members_count }}
                                </span>
                            </td>


                            {{-- STATUS --}}
                            <td class="py-4 px-4">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1.5 text-[10px] font-semibold text-emerald-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-700"></span>
                                    Aktif
                                </span>
                            </td>


                            {{-- ACTION --}}
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center justify-end gap-2">

                                    <a href="{{ route('wellbeing.admin.departments.edit', $department->id) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-[#E3EAE1] bg-white px-3 py-2 text-[10px] font-semibold text-emerald-800 hover:bg-emerald-50 hover:border-emerald-200 transition">

                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                        </svg>

                                        Ubah
                                    </a>

                                    <form action="{{ route('wellbeing.admin.departments.destroy', $department->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this department?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-100 bg-white px-3 py-2 text-[10px] font-semibold text-red-600 hover:bg-red-50 hover:border-red-200 transition">

                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4h8v2M19 6l-1 14H6L5 6" />
                                                <path d="M10 11v5M14 11v5" />
                                            </svg>

                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="py-16 px-6 text-center">

                                <div
                                    class="w-14 h-14 rounded-2xl bg-[#F3F6F2] border border-[#E6EBE5] flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-[#78947B]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="16" rx="2" />
                                        <path d="M8 8h8M8 12h8M8 16h4" />
                                    </svg>
                                </div>

                                <p class="text-sm font-semibold text-[#35483B]">
                                    Departemen tidak ditemukan
                                </p>

                                <p class="text-xs text-[#9AA39B] mt-2">
                                    @if (request('search'))
                                        Tidak ada departemens match your search.
                                    @else
                                        Your registered departments will appear here.
                                    @endif
                                </p>

                                @if (!request('search'))
                                    <a href="{{ route('wellbeing.admin.departments.create') }}"
                                        class="inline-flex items-center gap-2 mt-5 rounded-xl bg-emerald-800 px-4 py-2.5 text-xs font-semibold text-white hover:bg-emerald-900 transition">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 5v14M5 12h14" />
                                        </svg>
                                        Tambahkan departemen pertama Anda
                                    </a>
                                @endif

                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>


        {{-- TABLE FOOTER / PAGINATION --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-5 sm:px-7 py-5 border-t border-[#EDF0EC] bg-[#FCFDFC]">

            <p class="text-[11px] text-[#929B93]">
                Showing
                <span class="font-semibold text-[#526257]">{{ $departments->firstItem() ?? 0 }}</span>
                to
                <span class="font-semibold text-[#526257]">{{ $departments->lastItem() ?? 0 }}</span>
                of
                <span class="font-semibold text-[#526257]">{{ $departments->total() }}</span>
                departments
            </p>

            <div class="flex items-center gap-2">

                @if ($departments->previousPageUrl())
                    <a href="{{ $departments->previousPageUrl() }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-[#E3EAE1] bg-white px-3.5 py-2.5 text-[10px] font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">

                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>

                        Sebelumnya
                    </a>
                @else
                    <button type="button" disabled
                        class="inline-flex items-center gap-2 rounded-lg border border-[#E9EDE8] bg-white px-3.5 py-2.5 text-[10px] font-semibold text-[#A0A9A1] opacity-50 cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Sebelumnya
                    </button>
                @endif

                @if ($departments->nextPageUrl())
                    <a href="{{ $departments->nextPageUrl() }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-[#E3EAE1] bg-white px-3.5 py-2.5 text-[10px] font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">

                        Berikutnya

                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </a>
                @else
                    <button type="button" disabled
                        class="inline-flex items-center gap-2 rounded-lg border border-[#E9EDE8] bg-white px-3.5 py-2.5 text-[10px] font-semibold text-[#A0A9A1] opacity-50 cursor-not-allowed">
                        Berikutnya
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                @endif

            </div>
        </div>

    </section>


    {{-- PRIVACY NOTICE --}}
    <section class="mt-8 bg-[#F7F9F6] border border-[#E3EAE1] rounded-2xl p-5 flex items-start gap-3">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-white border border-[#E6EBE5] flex items-center justify-center text-emerald-800">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
                <path d="m9 12 2 2 4-4" />
            </svg>
        </div>

        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Pengelolaan Struktur Departemen
            </p>

            <p class="text-[11px] text-[#89948B] mt-1.5 leading-relaxed max-w-2xl">
                Keep department information accurate and ensure that
                member assignments follow your organization's structure
                and access policies.
            </p>
        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row justify-between gap-2">

        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <p class="text-[10px] text-[#A0A9A1]">
            Ruang Kerja Pengelolaan Organisasi
        </p>

    </footer>

@endsection
