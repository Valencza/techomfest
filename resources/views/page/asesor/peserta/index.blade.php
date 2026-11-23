@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .sl-root { font-family: 'Inter', sans-serif; }
        .sl-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
        .sl-title { font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px; }
        .sl-header-actions { display:flex; gap:8px; flex-wrap:wrap; }
        .sl-btn-add { display:inline-flex; align-items:center; gap:7px; background:#534ab7; color:#fff; border:none; border-radius:10px; padding:10px 20px; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:background .2s; white-space:nowrap; }
        .sl-btn-add:hover { background:#3f36a0; color:#fff; }
        .sl-btn-upload { display:inline-flex; align-items:center; gap:7px; background:#fff; color:#534ab7; border:1.5px solid #c4bef0; border-radius:10px; padding:9px 20px; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:all .2s; white-space:nowrap; }
        .sl-btn-upload:hover { background:#ede9ff; border-color:#534ab7; color:#3f36a0; }
        .sl-card { background:#fff; border:1px solid #ebe8f8; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(83,74,183,.07); margin-bottom:24px; }
        .sl-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; padding:14px 22px; border-bottom:1px solid #f0edfb; background:#faf9ff; }
        .sl-count-badge { display:inline-flex; align-items:center; gap:6px; background:#ede9ff; border-radius:100px; padding:6px 14px; font-size:13px; font-weight:600; color:#534ab7; }
        .sl-count-badge strong { font-size:14px; font-weight:800; }
        .sl-search { display:flex; align-items:center; border:1.5px solid #e2dff5; border-radius:9px; overflow:hidden; background:#fff; transition:border-color .18s,box-shadow .18s; }
        .sl-search:focus-within { border-color:#534ab7; box-shadow:0 0 0 3px rgba(83,74,183,.1); }
        .sl-search input { border:none; outline:none; background:transparent; padding:9px 14px; font-size:14px; font-family:'Inter',sans-serif; color:#16143a; width:220px; }
        .sl-search input::placeholder { color:#c0bce0; }
        .sl-search button { border:none; background:transparent; padding:9px 12px; cursor:pointer; color:#a8a4cc; display:flex; align-items:center; border-left:1px solid #e2dff5; transition:all .15s; }
        .sl-search button:hover { background:#f0edfb; color:#534ab7; }
        .sl-notif { margin:12px 22px 0; padding:11px 14px; border-radius:9px; font-size:14px; font-weight:500; display:flex; align-items:center; gap:8px; }
        .sl-notif-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
        .sl-notif-danger { background:#fef2f2; border:1px solid #fca5a5; color:#dc2626; }
        .sl-class-header { display:flex; align-items:center; gap:10px; padding:12px 22px 8px; font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#534ab7; background:#faf9ff; border-top:1px solid #f0edfb; }
        .sl-class-header:first-of-type { border-top:none; }
        .sl-class-pill { display:inline-flex; align-items:center; gap:5px; background:#ede9ff; border-radius:100px; padding:3px 12px; font-size:12px; font-weight:700; color:#534ab7; letter-spacing:.05em; }
        .sl-table { width:100%; border-collapse:collapse; }
        .sl-table thead tr { border-bottom:1px solid #f0edfb; }
        .sl-table thead th { padding:9px 22px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#9d99c4; background:#faf9ff; white-space:nowrap; }
        .sl-table tbody tr { border-bottom:1px solid #f7f5fd; transition:background .12s; }
        .sl-table tbody tr:last-child { border-bottom:none; }
        .sl-table tbody tr:hover { background:#faf9ff; }
        .sl-table tbody td { padding:7px 22px; font-size:14px; color:#16143a; vertical-align:middle; }
        .sl-no { font-size:13px; font-weight:600; color:#ccc8e8; }
        .sl-student-name { font-weight:600; font-size:14px; color:#16143a; }
        .sl-nim { font-size:14px; color:#9d99c4; font-weight:500; }
        .sl-email { font-size:14px; color:#6b68a8; }
        .sl-actions { display:flex; gap:7px; align-items:center; }
        .sl-btn-edit, .sl-btn-del { display:inline-flex; align-items:center; gap:5px; padding:5px 13px; border-radius:7px; font-size:13px; font-weight:600; text-decoration:none; transition:all .15s; white-space:nowrap; cursor:pointer; border:1.5px solid transparent; }
        .sl-btn-edit { border-color:#22c55e; color:#16a34a; background:#f0fdf4; }
        .sl-btn-edit:hover { background:#16a34a; color:#fff; border-color:#16a34a; }
        .sl-btn-del { border-color:#fca5a5; color:#dc2626; background:#fef2f2; }
        .sl-btn-del:hover { background:#dc2626; color:#fff; border-color:#dc2626; }
        .sl-footer { display:flex; align-items:center; justify-content:space-between; padding:12px 22px; border-top:1px solid #f0edfb; background:#faf9ff; flex-wrap:wrap; gap:8px; }
        .sl-footer-info { font-size:13px; color:#9d99c4; }
        .sl-footer .pagination { margin:0; gap:4px; display:flex; flex-wrap:wrap; }
        .sl-footer .page-link { border-radius:7px !important; border:1.5px solid #e2dff5 !important; color:#9d99c4 !important; font-size:13px; font-weight:500; padding:5px 12px; background:#fff !important; }
        .sl-footer .page-link:hover { border-color:#534ab7 !important; color:#534ab7 !important; background:#f0edfb !important; }
        .sl-footer .page-item.active .page-link { background:#534ab7 !important; border-color:#534ab7 !important; color:#fff !important; }
        .sl-footer .page-item.disabled .page-link { opacity:.4; }
        .sl-empty { padding:52px 24px; text-align:center; }
        .sl-empty-title { font-size:15px; font-weight:700; color:#16143a; margin-bottom:5px; }
        .sl-empty-sub { font-size:14px; color:#9d99c4; }
        /* Modal */
        .sl-modal .modal-content { border-radius:16px; border:1px solid #ebe8f8; box-shadow:0 8px 32px rgba(83,74,183,.12); font-family:'Inter',sans-serif; }
        .sl-modal .modal-header { background:#faf9ff; border-bottom:1px solid #f0edfb; border-radius:16px 16px 0 0; padding:16px 22px; }
        .sl-modal .modal-title { font-size:16px; font-weight:700; color:#16143a; }
        .sl-modal .modal-body { padding:22px; }
        .sl-modal .modal-footer { background:#faf9ff; border-top:1px solid #f0edfb; padding:14px 22px; border-radius:0 0 16px 16px; }
        .sl-modal .form-label { font-size:13px; font-weight:600; color:#534ab7; margin-bottom:6px; }
        .sl-modal .form-control { border:1.5px solid #e2dff5; border-radius:9px; font-size:14px; font-family:'Inter',sans-serif; color:#16143a; padding:9px 14px; transition:border-color .18s,box-shadow .18s; }
        .sl-modal .form-control:focus { border-color:#534ab7; box-shadow:0 0 0 3px rgba(83,74,183,.1); }
        .sl-modal .btn-secondary { background:#fff; border:1.5px solid #e2dff5; color:#9d99c4; border-radius:9px; font-size:14px; font-weight:600; padding:9px 18px; font-family:'Inter',sans-serif; }
        .sl-modal .btn-secondary:hover { background:#f0edfb; border-color:#c4bef0; color:#534ab7; }
        .sl-modal .btn-primary { background:#534ab7; border:none; color:#fff; border-radius:9px; font-size:14px; font-weight:600; padding:9px 18px; font-family:'Inter',sans-serif; }
        .sl-modal .btn-primary:hover { background:#3f36a0; }
    </style>

    <div class="sl-root">

        <div class="sl-header">
            <div class="sl-title">{{ __('list user siswa') }}</div>
            <div class="sl-header-actions">
                <button type="button" class="sl-btn-upload" data-bs-toggle="modal" data-bs-target="#uploadModal">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/>
                        <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/>
                    </svg>
                    {{ __('upload file') }}
                </button>
                <a href="{{ route('asesor.peserta.add') }}" class="sl-btn-add">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    {{ __('add user') }}
                </a>
            </div>
        </div>

        <div class="sl-card">

            <div class="sl-toolbar">
                <div class="sl-count-badge">
                    <strong>{{ $datas->count() }}</strong>&nbsp;{{ __('list user siswa') }}
                </div>
                <form action="" method="get" style="display:flex">
                    <div class="sl-search">
                        <input type="search" name="q" placeholder="{{ __('keyword') }}" value="{{ request('q') }}">
                        <button type="submit">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            @if (!empty(session('notif')))
                <div class="sl-notif sl-notif-success" style="margin:12px 22px 0;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    {!! session('notif') !!}
                </div>
            @elseif ($errors->any())
                <div class="sl-notif sl-notif-danger" style="margin:12px 22px 0;flex-direction:column;align-items:flex-start;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @elseif ($errors->has('file'))
                <div class="sl-notif sl-notif-danger" style="margin:12px 22px 0;">{{ $errors->first('file') }}</div>
            @elseif (!empty(session('error')))
                <div class="sl-notif sl-notif-danger" style="margin:12px 22px 0;">{{ session('error') }}</div>
            @endif

            @php $classes = $datas->pluck('level')->unique(); @endphp

            @forelse ($classes as $class)
                <div class="sl-class-header">
                    <span class="sl-class-pill">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        {{ __('kelas') }} {{ $class }}
                    </span>
                    <span style="font-size:12px;color:#c4bef0;font-weight:500;text-transform:none;letter-spacing:0;">
                        {{ $datas->where('level', $class)->count() }} {{ __('siswa') }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="sl-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>{{ __('nama') }}</th>
                                <th width="18%">{{ __('nim') }}</th>
                                <th width="22%">Email</th>
                                <th width="20%" style="text-align:right">{{ __('action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($datas->where('level', $class) as $item)
                                <tr>
                                    <td><span class="sl-no">{{ $no }}</span></td>
                                    <td><span class="sl-student-name">{{ $item->nama }}</span></td>
                                    <td><span class="sl-nim">{{ $item->nomor_induk }}</span></td>
                                    <td><span class="sl-email">{{ $item->email }}</span></td>
                                    <td>
                                        <div class="sl-actions" style="justify-content:flex-end">
                                            <a href="{{ URL::to('asesor/peserta/edit/' . $item->id) }}" class="sl-btn-edit">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                </svg>
                                                {{ __('edit') }}
                                            </a>
                                            <a href="{{ URL::to('asesor/peserta/remove/' . $item->id) }}" class="sl-btn-del"
                                                onclick="return confirm('{{ __('yakin') }}..?');">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                    <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
                                                </svg>
                                                {{ __('delete') }}
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @php $no++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @empty
                <div class="sl-empty">
                    <div class="sl-empty-title">No students found</div>
                    <div class="sl-empty-sub">Try a different keyword or add a new student.</div>
                </div>
            @endforelse

            <div class="sl-footer">
                <div class="sl-footer-info">{{ $datas->count() }} students</div>
                @if (method_exists($datas, 'links'))
                    {{ $datas->withQueryString()->links('pagination::bootstrap-4') }}
                @endif
            </div>

        </div>
    </div>

    {{-- Upload Modal — fungsi tidak diubah --}}
    <div class="modal fade sl-modal" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#534ab7" stroke-width="2.5" stroke-linecap="round" style="margin-right:7px;vertical-align:-2px">
                            <polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/>
                            <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/>
                        </svg>
                        {{ __("upload file") }} XLS
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('asesor.peserta.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="file" class="form-label">{{ __("choose xls file") }}</label>
                            <input type="file" class="form-control" name="file" id="file" required accept=".xls,.xlsx">
                        </div>
                        <div class="mb-1">
                            <a href="{{ asset('files/user.xlsx') }}" class="btn-outline-primary"
                                style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;border:1.5px solid #c4bef0;color:#534ab7;background:#fff;font-size:13px;font-weight:600;text-decoration:none;"
                                download>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                {{ __("download file") }} XLS
                            </a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-secondary" data-bs-dismiss="modal">{{ __("close") }}</button>
                        <button type="submit" class="btn-primary">{{ __('upload') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection