@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ep-root { font-family: 'Inter', sans-serif; }

    .ep-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .ep-title { font-size: 26px; font-weight: 700; color: #16143a; letter-spacing: -0.5px; }

    .ep-btn-back {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 9px 18px; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .18s;
        font-family: 'Inter', sans-serif;
    }
    .ep-btn-back:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }

    .ep-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
        margin-bottom: 16px;
    }
    .ep-card-header {
        padding: 14px 24px; background: #faf9ff;
        border-bottom: 1px solid #f0edfb;
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap; gap: 10px;
    }
    .ep-card-title {
        font-size: 13px; font-weight: 700;
        letter-spacing: .07em; text-transform: uppercase; color: #9d99c4;
    }
    .ep-card-body { padding: 20px 24px; }

    /* ── Info strip ── */
    .ep-info-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 12px;
    }
    .ep-info-item {
        display: flex; align-items: center; gap: 10px;
    }
    .ep-info-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        border-radius: 9px; background: #ede9ff;
        display: flex; align-items: center; justify-content: center;
        color: #534ab7;
    }
    .ep-info-label { font-size: 11px; color: #9d99c4; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; }
    .ep-info-value { font-size: 14px; font-weight: 600; color: #16143a; }

    /* ── Filter row ── */
    .ep-filter-row {
        display: flex; align-items: center;
        gap: 8px; flex-wrap: wrap;
    }
    .ep-filter-label {
        font-size: 12px; font-weight: 700; color: #9d99c4;
        text-transform: uppercase; letter-spacing: .06em; white-space: nowrap;
    }
    .ep-select {
        background: #faf9ff; border: 1.5px solid #e8e4f8;
        border-radius: 9px; padding: 8px 12px;
        font-size: 13px; font-family: 'Inter', sans-serif;
        color: #16143a; outline: none;
        transition: border-color .18s, box-shadow .18s;
        min-width: 140px;
    }
    .ep-select:focus { border-color: #534ab7; box-shadow: 0 0 0 3px rgba(83,74,183,.1); }
    .ep-select.d-none { display: none !important; }

    /* ── Emotion summary cards ── */
    .ep-emotion-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
        gap: 10px;
    }
    .ep-emotion-card {
        border-radius: 10px; padding: 14px 10px;
        text-align: center; border: 2px solid transparent;
    }
    .ep-emotion-name { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #9d99c4; margin-bottom: 6px; }
    .ep-emotion-count { font-size: 28px; font-weight: 800; color: #16143a; line-height: 1; }

    /* ── Toggle button ── */
    .ep-btn-toggle {
        display: inline-flex; align-items: center; gap: 6px;
        background: transparent; color: #534ab7;
        border: 1.5px solid #c4bef0; border-radius: 8px;
        padding: 6px 14px; font-size: 12px; font-weight: 600;
        cursor: pointer; font-family: 'Inter', sans-serif; transition: all .15s;
    }
    .ep-btn-toggle:hover { background: #ede9ff; border-color: #534ab7; }

    /* ── Table ── */
    .ep-table { width: 100%; border-collapse: collapse; }
    .ep-table thead tr { border-bottom: 1px solid #f0edfb; }
    .ep-table thead th {
        padding: 10px 16px; font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .ep-table tbody tr { border-bottom: 1px solid #f7f5fd; transition: background .12s; }
    .ep-table tbody tr:last-child { border-bottom: none; }
    .ep-table tbody tr:hover { background: #faf9ff; }
    .ep-table tbody td { padding: 12px 16px; font-size: 13px; color: #16143a; vertical-align: middle; }
    .ep-no { font-size: 12px; font-weight: 600; color: #ccc8e8; }

    .ep-expression-badge {
        display: inline-flex; align-items: center;
        padding: 3px 10px; border-radius: 100px;
        font-size: 12px; font-weight: 600;
        background: #ede9ff; color: #534ab7;
    }

    /* ── Pagination ── */
    .ep-pagination-wrap {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 8px; padding-top: 14px; margin-top: 4px;
        border-top: 1px solid #f0edfb;
    }
    .ep-pagination-info { font-size: 12px; color: #9d99c4; }
    .ep-pagination { display: flex; gap: 4px; list-style: none; margin: 0; padding: 0; flex-wrap: wrap; }
    .ep-pagination .page-link {
        border-radius: 7px !important; border: 1.5px solid #e2dff5 !important;
        color: #9d99c4 !important; font-size: 12px; font-weight: 500;
        padding: 5px 11px; background: #fff !important; text-decoration: none;
        display: inline-block; transition: all .15s;
    }
    .ep-pagination .page-link:hover { border-color: #534ab7 !important; color: #534ab7 !important; background: #f0edfb !important; }
    .ep-pagination .page-item.active .page-link { background: #534ab7 !important; border-color: #534ab7 !important; color: #fff !important; }
    .ep-pagination .page-item.disabled .page-link { opacity: .4; pointer-events: none; }
</style>

<div class="ep-root">

    <div class="ep-header">
        <div class="ep-title">{{ __('Log Expression') }}</div>
        <a href="{{ route('asesor.ujian.peserta.index', $data->id) }}" class="ep-btn-back">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            {{ __('back') }}
        </a>
    </div>

    {{-- Card: subnav + filter --}}
    <div class="ep-card">
        @include('page.asesor.ujian.sub_menu')

        <div class="ep-card-body">
            <div class="ep-filter-row">
                <span class="ep-filter-label">{{ __('Select Session') }}:</span>
                <select id="logTypeSelect" class="ep-select">
                    <option value="test" {{ request('type', 'test') == 'test' ? 'selected' : '' }}>{{ __('Test') }}</option>
                    <option value="reading" {{ request('type') == 'reading' ? 'selected' : '' }}>{{ __('Reading') }}</option>
                </select>
                <select id="filterAttemptSelect" class="ep-select {{ request('type') == 'reading' ? '' : 'd-none' }}">
                    <option value="pre"  {{ request('attempt') == 'pre'  ? 'selected' : '' }}>Pre-Test</option>
                    <option value="post" {{ request('attempt') == 'post' ? 'selected' : '' }}>Post-Test</option>
                </select>
                <select id="filterSession" class="ep-select">
                    <option value="">{{ __('All Sessions') }}</option>
                    @foreach ($sessions as $session)
                        <option value="{{ $session }}" {{ request('session') == $session ? 'selected' : '' }}>
                            {{ __('Session') }} {{ $session }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Card: student info strip --}}
    <div class="ep-card">
        <div class="ep-card-body">
            <div class="ep-info-strip">
                <div class="ep-info-item">
                    <div class="ep-info-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div>
                        <div class="ep-info-label">{{ __('Student') }}</div>
                        <div class="ep-info-value">{{ $peserta->nama }}</div>
                    </div>
                </div>
                <div class="ep-info-item">
                    <div class="ep-info-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    </div>
                    <div>
                        <div class="ep-info-label">{{ __('Class') }}</div>
                        <div class="ep-info-value">{{ $peserta->level }}</div>
                    </div>
                </div>
                <div class="ep-info-item">
                    <div class="ep-info-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v11m0 0H5m4 0h4m6-11v11m0 0h-4m4 0h-4"/></svg>
                    </div>
                    <div>
                        <div class="ep-info-label">{{ __('Experiment') }}</div>
                        <div class="ep-info-value">{{ $data->nama_ujian }}</div>
                    </div>
                </div>
                <div class="ep-info-item">
                    <div class="ep-info-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <div class="ep-info-label">{{ __('Sessions') }}</div>
                        <div class="ep-info-value">{{ count($sessions) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card: emotion summary --}}
    @php
        $emotionColors = [
            'disgust' => '#4CAF50', 'fear'    => '#6A1B9A',
            'happy'   => '#FFD93D', 'neutral' => '#9E9E9E',
            'angry'   => '#E53935', 'sad'     => '#1E88E5',
            'surprise'=> '#FB8C00',
        ];
        $emotionBg = [
            'disgust' => '#f0fdf4', 'fear'    => '#f5f3ff',
            'happy'   => '#fefce8', 'neutral' => '#f9fafb',
            'angry'   => '#fef2f2', 'sad'     => '#eff6ff',
            'surprise'=> '#fff7ed',
        ];
    @endphp

    <div class="ep-card">
        <div class="ep-card-header">
            <span class="ep-card-title">{{ __('Emotion Frequency Summary') }}</span>
            <button class="ep-btn-toggle" type="button" data-bs-toggle="collapse"
                data-bs-target="#emotionSummaryCollapse" aria-expanded="true">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="18 15 12 9 6 15"/></svg>
                {{ __('Show / Hide') }}
            </button>
        </div>
        <div class="collapse show" id="emotionSummaryCollapse">
            <div class="ep-card-body">
                <div class="ep-emotion-grid">
                    @foreach (['disgust','fear','happy','neutral','angry','sad','surprise'] as $emo)
                        <div class="ep-emotion-card" style="background:{{ $emotionBg[$emo] }}; border-color:{{ $emotionColors[$emo] }};">
                            <div class="ep-emotion-name">{{ ucfirst($emo) }}</div>
                            <div class="ep-emotion-count" style="color:{{ $emotionColors[$emo] }};">{{ $emotionCounts[$emo] ?? 0 }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="row mt-4 g-3">
                    <div class="col-md-6">
                        <div style="background:#faf9ff; border:1.5px solid #ebe8f8; border-radius:12px; padding:16px;">
                            <div style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#9d99c4; margin-bottom:12px;">{{ __('Emotion Distribution (Pie Chart)') }}</div>
                            <canvas id="emotionPieChart" style="max-width:280px; max-height:280px; margin:auto; display:block;"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="background:#faf9ff; border:1.5px solid #ebe8f8; border-radius:12px; padding:16px; height:100%;">
                            <div style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#9d99c4; margin-bottom:12px;">{{ __('Emotion Distribution (Bar Chart)') }}</div>
                            <div style="height:280px;">
                                <canvas id="emotionBarChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card: expression log table --}}
    <div class="ep-card">
        <div class="ep-card-header">
            <span class="ep-card-title">{{ __('Expression Log') }}</span>
            <span style="font-size:12px; color:#9d99c4;" id="tableInfo"></span>
        </div>
        <div class="table-responsive">
            <table class="ep-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">{{ __('Timestamp') }}</th>
                        <th width="10%">{{ __('Time') }}</th>
                        <th width="25%">{{ __('Argument') }}</th>
                        <th width="20%">{{ __('Expression') }}</th>
                    </tr>
                </thead>
                <tbody id="expressionTableBody">
                    <tr>
                        <td colspan="5" style="text-align:center; padding:32px; color:#9d99c4; font-size:13px;">
                            Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div style="padding:14px 24px;">
            <div class="ep-pagination-wrap">
                <div class="ep-pagination-info" id="paginationInfo"></div>
                <ul class="ep-pagination" id="paginationControls"></ul>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels      = @json($emotionLabels);
    const values      = @json($emotionValues);
    const emotionColors = @json($emotionColors);
    const bgColors    = labels.map(l => emotionColors[l.toLowerCase()]);

    document.getElementById('filterSession').addEventListener('change', function() {
        const url = new URL(window.location.href);
        this.value ? url.searchParams.set('session', this.value) : url.searchParams.delete('session');
        window.location.href = url.toString();
    });

    document.getElementById('logTypeSelect').addEventListener('change', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('type', this.value);
        window.location.href = url.toString();
    });

    new Chart(document.getElementById('emotionPieChart'), {
        type: 'pie',
        data: { labels, datasets: [{ data: values, backgroundColor: bgColors }] },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('emotionBarChart'), {
        type: 'bar',
        data: { labels, datasets: [{ label: 'Emotion Count', data: values, backgroundColor: bgColors }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // ── AJAX Pagination ──────────────────────────────────────────────────────
    const DATA_URL = "{{ route('asesor.ujian.peserta.logExpressionData', [$idUjian, $idUjianPeserta]) }}";
    let currentPage = 1;

    function loadPage(page) {
        currentPage = page;
        const params    = new URLSearchParams({ page });
        const urlParams = new URLSearchParams(window.location.search);

        let type = urlParams.get('type');
        if (type !== 'test' && type !== 'reading') type = 'test';
        params.set('type', type);

        const session = urlParams.get('session');
        if (session) params.set('session', session);

        const attemptSelect = document.getElementById('filterAttemptSelect');
        const attempt = attemptSelect.value;

        if (type === 'reading') {
            attemptSelect.disabled = false;
            if (attempt) params.set('attempt', attempt);
        } else {
            attemptSelect.disabled = true;
            attemptSelect.value = '';
        }

        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('type', type);
        if (session) newUrl.searchParams.set('session', session);
        if (type === 'reading' && attempt) newUrl.searchParams.set('attempt', attempt);
        else newUrl.searchParams.delete('attempt');
        window.history.replaceState({}, '', newUrl.toString());

        document.getElementById('expressionTableBody').innerHTML = `
            <tr><td colspan="5" style="text-align:center; padding:32px; color:#9d99c4; font-size:13px;">Loading...</td></tr>`;

        fetch(`${DATA_URL}?${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(res => { renderTable(res); renderPagination(res); })
            .catch(() => {
                document.getElementById('expressionTableBody').innerHTML =
                    '<tr><td colspan="5" style="text-align:center; color:#dc2626; padding:24px;">Failed to load data.</td></tr>';
            });
    }

    function renderTable({ data, current_page, per_page, total }) {
        const tbody = document.getElementById('expressionTableBody');
        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:32px; color:#9d99c4;">No expression logs available</td></tr>';
            document.getElementById('paginationInfo').textContent = '';
            return;
        }
        tbody.innerHTML = data.map(row => `
            <tr>
                <td><span class="ep-no">${row.no}</span></td>
                <td style="font-size:12px; color:#534ab7;">${row.timestamp}</td>
                <td style="font-size:12px;">${row.time}</td>
                <td style="font-size:13px;">${row.argumen ?? '—'}</td>
                <td><span class="ep-expression-badge">${row.expression}</span></td>
            </tr>
        `).join('');

        const from = (current_page - 1) * per_page + 1;
        const to   = Math.min(current_page * per_page, total);
        document.getElementById('paginationInfo').textContent = `Showing ${from}–${to} of ${total} records`;
    }

    function renderPagination({ current_page, last_page }) {
        const ul = document.getElementById('paginationControls');
        if (last_page <= 1) { ul.innerHTML = ''; return; }

        let html = `<li class="page-item ${current_page === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${current_page - 1}">‹</a></li>`;

        pageRange(current_page, last_page).forEach(p => {
            if (p === '...') {
                html += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
            } else {
                html += `<li class="page-item ${p === current_page ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${p}">${p}</a></li>`;
            }
        });

        html += `<li class="page-item ${current_page === last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${current_page + 1}">›</a></li>`;
        ul.innerHTML = html;

        ul.querySelectorAll('a[data-page]').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                const p = parseInt(a.dataset.page);
                if (p >= 1 && p <= last_page) loadPage(p);
            });
        });
    }

    function pageRange(current, last) {
        const pages  = new Set([1, last, current, current - 1, current + 1].filter(p => p >= 1 && p <= last));
        const sorted = [...pages].sort((a, b) => a - b);
        const result = [];
        sorted.forEach((p, i) => {
            if (i > 0 && p - sorted[i - 1] > 1) result.push('...');
            result.push(p);
        });
        return result;
    }

    document.getElementById('filterAttemptSelect').addEventListener('change', function() {
        const url = new URL(window.location.href);
        this.value ? url.searchParams.set('attempt', this.value) : url.searchParams.delete('attempt');
        window.location.href = url.toString();
    });

    loadPage(1);
</script>
<script src="{{ asset('assets/js/get_translation.js') }}"></script>
@endpush