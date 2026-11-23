@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ll-root {
            font-family: 'Inter', sans-serif;
        }

        .ll-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .ll-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .ll-alert-success {
            display: flex;
            align-items: center;
            gap: 9px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 13px;
            font-weight: 500;
            color: #15803d;
            margin-bottom: 20px;
        }

        .ll-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .ll-toolbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 14px 22px;
            border-bottom: 1px solid #f0edfb;
            background: #faf9ff;
        }

        .ll-search {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
        }

        .ll-search:focus-within {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .ll-search input {
            border: none;
            outline: none;
            background: transparent;
            padding: 9px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            width: 220px;
        }

        .ll-search input::placeholder {
            color: #c0bce0;
        }

        .ll-search button {
            border: none;
            background: transparent;
            padding: 9px 12px;
            cursor: pointer;
            color: #a8a4cc;
            display: flex;
            align-items: center;
            border-left: 1px solid #e2dff5;
            transition: all .15s;
        }

        .ll-search button:hover {
            background: #f0edfb;
            color: #534ab7;
        }

        .ll-table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-responsive {
            overflow-x: auto;
            overflow-y: visible;
            -webkit-overflow-scrolling: touch;
        }

        .ll-table {
            min-width: 640px;
        }

        .ll-table thead tr {
            border-bottom: 1px solid #f0edfb;
        }

        .ll-table thead th {
            padding: 9px 22px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            background: #faf9ff;
            white-space: nowrap;
        }

        .ll-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .ll-table tbody tr:last-child {
            border-bottom: none;
        }

        .ll-table tbody tr:hover {
            background: #faf9ff;
        }

        .ll-table tbody td {
            padding: 7px 22px;
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        .ll-no {
            font-size: 13px;
            font-weight: 600;
            color: #ccc8e8;
        }

        .ll-exam-name {
            font-weight: 600;
            font-size: 14px;
            color: #16143a;
        }

        /* Status badges */
        .ll-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 100px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .ll-status-todo {
            background: #f3f4f6;
            color: #6b7280;
        }

        .ll-status-doing {
            background: #fef9c3;
            color: #a16207;
        }

        .ll-status-done {
            background: #dcfce7;
            color: #15803d;
        }

        /* Action buttons */
        .ll-actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }

        .ll-btn-reading {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            border: 1.5px solid #534ab7;
            color: #534ab7;
            background: #f3f0ff;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
            text-decoration: none;
        }

        .ll-btn-reading:hover {
            background: #534ab7;
            color: #fff;
        }

        .ll-btn-start {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            border: 1.5px solid #22c55e;
            color: #16a34a;
            background: #f0fdf4;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
            text-decoration: none;
        }

        .ll-btn-start:hover {
            background: #16a34a;
            color: #fff;
            border-color: #16a34a;
        }

        /* Dropdown */
        .ll-dropdown {
            position: relative;
            display: inline-block;
        }

        .ll-dropdown-menu {
            position: absolute;
            left: 0;
            z-index: 9999;
            background: #fff;
            border: 1px solid #e8e4f8;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(83, 74, 183, .12);
            padding: 6px;
            min-width: 180px;
            display: none;
            top: calc(100% + 6px);
            bottom: auto;
        }

        .ll-dropdown.drop-up .ll-dropdown-menu {
            top: auto;
            bottom: calc(100% + 6px);
        }

        .ll-dropdown.open .ll-dropdown-menu {
            display: block;
        }

        .ll-dropdown-item {
            display: block;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            text-decoration: none;
            transition: background .12s;
            cursor: pointer;
        }

        .ll-dropdown-item:hover {
            background: #f3f0ff;
            color: #534ab7;
        }
    </style>

    <div class="ll-root">
        <div class="ll-header">
            <div class="ll-title">{{ __('list test') }}</div>
        </div>

        @if (session('success'))
            <div class="ll-alert-success">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {!! session('notif') !!}

        <div class="ll-card">
            <div class="ll-toolbar">
                <form action="" method="get" style="display:flex">
                    <div class="ll-search">
                        <input type="search" name="q" placeholder="{{ __('keyword') }}" value="{{ request('q') }}">
                        <button type="submit">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="ll-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="42%">{{ __('nama') }}</th>
                            <th width="18%">Status</th>
                            <th>{{ __('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        @foreach ($datas as $groupedItem)
                            @foreach ($groupedItem as $index => $item)
                                <tr>
                                    @if ($index == 0)
                                        <td rowspan="{{ count($groupedItem) }}">
                                            <span class="ll-no">{{ $no }}</span>
                                        </td>
                                        <td rowspan="{{ count($groupedItem) }}">
                                            <span class="ll-exam-name">{{ $item->nama_ujian }}</span>
                                        </td>
                                    @endif
                                    <td>
                                        @if ($item->status == 0 && $item->last_activity == null)
                                            <span class="ll-status ll-status-todo">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor">
                                                    <circle cx="4" cy="4" r="4" />
                                                </svg>
                                                {{ __('belum dikerjakan') }}
                                            </span>
                                        @elseif ($item->status == 1)
                                            <span class="ll-status ll-status-doing">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor">
                                                    <circle cx="4" cy="4" r="4" />
                                                </svg>
                                                {{ __('sedang dikerjakan') }}
                                            </span>
                                        @elseif ($item->status == 0 && $item->last_activity != null)
                                            <span class="ll-status ll-status-done">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor">
                                                    <circle cx="4" cy="4" r="4" />
                                                </svg>
                                                {{ __('pernah dikerjakan') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="ll-actions">
                                            @if (!empty($item->bacaan_ids))
                                                <div class="ll-dropdown">
                                                    <button class="ll-btn-reading" type="button">
                                                        <svg width="12" height="12" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2.5"
                                                            stroke-linecap="round">
                                                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                                            <path
                                                                d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                                                        </svg>
                                                        Reading Material
                                                        <svg width="10" height="10" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2.5"
                                                            stroke-linecap="round">
                                                            <polyline points="6 9 12 15 18 9" />
                                                        </svg>
                                                    </button>
                                                    <div class="ll-dropdown-menu">
                                                        @php
                                                            $bacaanIds = explode(',', $item->bacaan_ids);
                                                            $materialIds = explode(',', $item->material_ids ?? '');
                                                            $materialNames = explode(',', $item->material_names ?? '');
                                                        @endphp
                                                        @foreach ($bacaanIds as $index => $bacaanId)
                                                            @php $materialId = $materialIds[$index] ?? null; @endphp
                                                            <a href="javascript:void(0)"
                                                                class="ll-dropdown-item pilihReading"
                                                                data-url="{{ route('peserta.reading.reading', ['id' => $bacaanId, 'ujian_id' => $item->ujian_id, 'ujian_peserta_id' => $item->ujian_peserta_id]) }}"
                                                                data-material="{{ $materialId }}">
                                                                {{ $materialNames[$index] ?? 'Material' }}
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                            @if ($item->status != 2 && $item->type_ujian == 'scratch')
                                                <a href="{{ URL::to('peserta/ujian/ikuti/' . $item->ujian_peserta_id) }}"
                                                    class="ll-btn-start" target="_blank">Scratch I</a>
                                            @endif
                                            @if ($item->status != 2 && $item->type_ujian == 'scratch1')
                                                <a href="{{ URL::to('peserta/ujian/scratch/' . $item->ujian_peserta_id) }}"
                                                    class="ll-btn-start" target="_blank">Scratch II</a>
                                            @endif
                                            @if ($item->status != 2 && $item->type_ujian == 'viat_map')
                                                <button
                                                    onclick="showViatMapConfirmation('{{ URL::to('peserta/ujian/viatmap/' . $item->ujian_peserta_id) }}')"
                                                    class="ll-btn-start">Viat Map</button>
                                            @endif
                                            @if ($item->status != 2 && $item->type_ujian == 'battle_exam')
                                                <button
                                                    onclick="showViatMapConfirmation('{{ URL::to('peserta/ujian/battle-exam/' . $item->ujian_peserta_id) }}')"
                                                    class="ll-btn-start">Battle Exam</button>
                                            @endif
                                            @if ($item->status != 2 && $item->type_ujian == 'scratch3')
                                                <a href="{{ URL::to('peserta/ujian/summary/' . $item->ujian_peserta_id) }}"
                                                    class="ll-btn-start" target="_blank">Summarization</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <?php $no++; ?>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/get_translation.js') }}"></script>
    <script>
        let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";
        initialize(getLocalization);

        // Tutup dropdown saat klik di luar
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.ll-dropdown')) {
                document.querySelectorAll('.ll-dropdown.open').forEach(d => d.classList.remove('open'));
            }
        });

        // Smart dropdown toggle: otomatis deteksi ruang bawah vs atas
        document.querySelectorAll('.ll-dropdown > button').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const dropdown = this.closest('.ll-dropdown');
                const isOpen = dropdown.classList.contains('open');

                // Tutup semua dropdown yang terbuka dulu
                document.querySelectorAll('.ll-dropdown.open').forEach(d => d.classList.remove('open'));

                if (!isOpen) {
                    const rect = dropdown.getBoundingClientRect();
                    const menuHeight = 160; // perkiraan tinggi menu dropdown
                    const spaceBelow = window.innerHeight - rect.bottom;
                    const spaceAbove = rect.top;

                    if (spaceBelow < menuHeight && spaceAbove > spaceBelow) {
                        dropdown.classList.add('drop-up');
                    } else {
                        dropdown.classList.remove('drop-up');
                    }
                    dropdown.classList.add('open');
                }
            });
        });

        function showViatMapConfirmation(url) {
            Swal.fire({
                title: `${window.translations["viat map confirm"]}`,
                html: `
                <form id="viatMapForm" action="${url}" method="get" target="_blank">
                    <div class="checkbox-container">
                        <label><input type="checkbox" name="confident" id="confident"> ${window.translations['confident']} </label>
                        <label><input type="checkbox" name="feedback" id="feedback"> Feedback</label>
                        <label><input type="checkbox" name="connection" id="connection"> ${window.translations['connection']} </label>
                        <label><input type="checkbox" name="analysis" id="analysis"> Analysis</label>
                    </div>
                </form>
            `,
                showCancelButton: true,
                confirmButtonText: `${window.translations["submit"]}`,
                cancelButtonText: `${window.translations["cancel"]}`,
                didOpen: () => {},
                preConfirm: () => {
                    const form = document.getElementById('viatMapForm');
                    const confident = form.querySelector('input[name="confident"]').checked;
                    const feedback = form.querySelector('input[name="feedback"]').checked;
                    const connection = form.querySelector('input[name="connection"]').checked;
                    const analysis = form.querySelector('input[name="analysis"]').checked;
                    localStorage.setItem('viatMapConfident', confident);
                    localStorage.setItem('viatMapFeedback', feedback);
                    localStorage.setItem('viatMapConnection', connection);
                    localStorage.setItem('viatMapAnalysis', analysis);
                    form.submit();
                }
            });
        }

        document.querySelectorAll('.pilihReading').forEach(el => {
            el.addEventListener('click', function() {
                const url = this.dataset.url;
                const material = this.dataset.material;
                Swal.fire({
                    title: 'Select Reading Mode',
                    html: `
                    <div style="display:flex; gap:10px; text-align:left;">
                        <label style="padding:10px; border:1px solid #ddd; border-radius:8px; cursor:pointer;">
                            <input type="radio" name="mode" value="pre" style="margin-right:8px;">
                            <strong>Pre-Test</strong><br>
                        </label>
                        <label style="padding:10px; border:1px solid #ddd; border-radius:8px; cursor:pointer;">
                            <input type="radio" name="mode" value="post" style="margin-right:8px;">
                            <strong>Post-Test</strong><br>
                        </label>
                    </div>
                `,
                    showCancelButton: true,
                    confirmButtonText: 'Start',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                    preConfirm: () => {
                        const selected = document.querySelector('input[name="mode"]:checked');
                        if (!selected) {
                            Swal.showValidationMessage('Please select a mode');
                            return false;
                        }
                        return selected.value;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const mode = result.value;
                        let finalUrl = url;
                        let params = [];
                        if (material) params.push(`material=${material}`);
                        if (mode) params.push(`mode=${mode}`);
                        if (params.length > 0) finalUrl += '?' + params.join('&');
                        window.location.href = finalUrl;
                    }
                });
            });
        });
    </script>
    <link rel="stylesheet" href="{{ asset('assets/css/peserta/ujian/index_css.css') }}">
@endsection
