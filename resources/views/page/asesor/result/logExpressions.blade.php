@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('assets/css/result/style_log_expression.css') }}" rel="stylesheet">
<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __('Log Expression') }}</div>
    </div>
    <div class="ll-card">
        <div class="ll-card-body">
            <div class="ll-toolbar">
                <div class="ll-toolbar-top">
                    <button class="ll-btn-export" id="btnExport">
                        <span id="exportText" style="display:flex; align-items:center; gap:7px;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            {{ __('Export Excel') }}
                        </span>
                        <span id="exportLoading" style="display:none; align-items:center; gap:7px;">
                            <span class="ll-spinner-sm"></span>
                            {{ __('Processing...') }}
                        </span>
                    </button>

                    <div class="ll-filters">
                        <div style="min-width:160px;">
                            <select id="classFilter" class="ll-select">
                                <option value="">{{ __('All Class') }}</option>
                                @foreach ($classes as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width:200px; max-width:260px;">
                            <select id="uidFilter" class="ll-select" multiple data-placeholder="{{ __('Exam') }}">
                                @foreach ($ujians as $id => $nama)
                                <option value="{{ $id }}">{{ $nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width:110px;">
                            <select id="typeFilter" class="ll-select">
                                <option value="test" {{ request('type')=='test' ? 'selected' : '' }}>
                                    {{ __('Test') }}
                                </option>
                                <option value="reading" {{ request('type')=='reading' ? 'selected' : '' }}>
                                    {{ __('Reading') }}
                                </option>
                            </select>
                        </div>
                        <div style="min-width:120px;">
                            <select id="sessionFilter" class="ll-select">
                                <option value="">{{ __('Session') }}</option>
                                @foreach ($sessions as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="attemptWrap" style="min-width:100px; display:none;">
                            <select id="attemptFilter" class="ll-select" style="display:none;">
                                <option value="">{{ __('Attempt') }}</option>
                                <option value="pre">Pre</option>
                                <option value="post">Post</option>
                            </select>
                        </div>
                        <div class="ll-search-group">
                            <input type="search" id="searchInput" class="ll-input-search" placeholder="{{ __('Search student...') }}">
                            <button id="btnSearch">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div id="examTags" class="ll-exam-tags" style="display:none;"></div>
            </div>

            <div id="loadingState" class="ll-loading" style="display:none;">
                <div class="ll-spinner"></div>
                <p class="ll-loading-text">{{ __('Loading data...') }}</p>
            </div>

            <div id="exportAlert" class="ll-alert-danger" style="display:none;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span id="exportAlertText"></span>
            </div>

            @if (!empty(session('notif')))
            <div class="ll-alert-success">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0;">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                {!! session('notif') !!}
            </div>
            @endif

            <div id="mainContent" style="display:none;">

                <div class="ll-tabs-wrap">
                    <button class="ll-tab-arrow" id="tabPrev">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                            <polyline points="15 18 9 12 15 6" />
                        </svg>
                    </button>
                    <div id="tabsScroll" class="ll-tabs-scroll">
                        <ul class="ll-tabs" id="classTabs"></ul>
                    </div>
                    <button class="ll-tab-arrow" id="tabNext">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </button>
                </div>

                <div class="ll-stats-grid" id="statsCards">
                    <div class="ll-stat-card">
                        <div class="ll-stat-icon purple">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <div>
                            <div class="ll-stat-label">{{ __('Total Siswa') }}</div>
                            <div>
                                <span class="ll-stat-value" id="statSiswa">0</span> <span class="ll-stat-unit">{{__('siswa') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="ll-stat-card">
                        <div class="ll-stat-icon teal">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                                <polyline points="9 16 11 18 15 14" />
                            </svg>
                        </div>
                        <div>
                            <div class="ll-stat-label">{{ __('Total Session') }}</div>
                            <div><span class="ll-stat-value" id="statSesi">0</span> <span class="ll-stat-unit">{{
                                    __('Session') }}</span></div>
                        </div>
                    </div>
                    <div class="ll-stat-card">
                        <div class="ll-stat-icon amber" id="emoAvatarWrap">
                            <span id="emoIcon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="8" y1="15" x2="16" y2="15" />
                                    <line x1="9" y1="9" x2="9.01" y2="9" />
                                    <line x1="15" y1="9" x2="15.01" y2="9" />
                                </svg>
                            </span>
                        </div>
                        <div>
                            <div class="ll-stat-label">{{ __('Dominan Emosi') }}</div>
                            <div style="text-transform:capitalize;"><span class="ll-stat-value" id="statEmo">-</span>
                                <span class="ll-stat-unit" id="statEmoPct"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ll-table-toolbar">
                    <div class="ll-table-title" id="tableTitle">{{ __('Data Siswa') }}</div>
                    <div class="ll-perpage">
                        <span>{{ __('Show') }}</span>
                        <select id="perPageSelect" class="ll-select">
                            <option value="10">10</option>
                            <option value="25" selected>25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span>{{ __('entries') }}</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="ll-table" id="mainTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>{{ __('nama') }}</th>
                                <th>{{ __('Exam') }}</th>
                                <th>{{ __('Session') }}</th>
                                <th id="argumentHeader">{{ $argumentLabel }}</th>
                                <th>{{ __('Angry') }}</th>
                                <th>{{ __('Disgust') }}</th>
                                <th>{{ __('Fear') }}</th>
                                <th>{{ __('Happy') }}</th>
                                <th>{{ __('Neutral') }}</th>
                                <th>{{ __('Sad') }}</th>
                                <th>{{ __('Surprise') }}</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody"></tbody>
                    </table>
                </div>

                <div class="ll-pagination-wrap">
                    <div class="ll-pagination-info" id="showingInfo"></div>
                    <ul class="ll-pagination" id="paginationEl"></ul>
                </div>
            </div>

            <div id="emptyState" class="ll-alert-info" style="display:none;">
                {{ __('No data available for the selected filters.') }}
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    const FETCH_URL = '{{ route('asesor.result.logExpression') }}';
    const EXPORT_URL = '{{ route('asesor.result.exportLogExpression') }}';
    const CSRF = '{{ csrf_token() }}';
    const CLASSES = @json($classes);
    const ARGUMENT_LABEL = @json($argumentLabel);
</script>
<script>
    $(function() {
        const MAX_ROWS = 2;
        const $sel = $('#uidFilter');

        if (!$sel.data('select2')) {
            $sel.select2({
                placeholder: $sel.data('placeholder') || 'Exam'
                , closeOnSelect: false
                , width: '100%'
            });
        }

        ['#typeFilter', '#sessionFilter', '#attemptFilter'].forEach(function(id) {
            const $s = $(id);
            if (!$s.length || $s.data('select2')) return;
            $s.select2({
                minimumResultsForSearch: Infinity, // tanpa kotak search
                width: '100%'
            });
        });

        const attemptEl = document.getElementById('attemptFilter');
        if (attemptEl) {
            const syncAttempt = function() {
                $('#attemptWrap').toggle(attemptEl.style.display !== 'none');
            };
            new MutationObserver(syncAttempt).observe(attemptEl, {
                attributes: true
                , attributeFilter: ['style']
            });
            syncAttempt();
        }

        function getSelected() {
            return ($sel.val() || []).map(function(v) {
                const text = $sel.find('option').filter(function() {
                    return this.value === String(v);
                }).text().trim();
                return {
                    id: String(v)
                    , text: text
                };
            });
        }

        function makeChip(d) {
            const $c = $('<span class="ll-chip"></span>').attr('data-id', d.id);
            $c.append($('<span></span>').text(d.text));
            $c.append($('<button type="button" aria-label="remove">×</button>'));
            return $c;
        }

        function renderExamTags() {
            const data = getSelected();
            const $wrap = $('#examTags').empty();

            // teks counter di dalam select
            $sel.parent().find('.select2-selection__rendered')
                .attr('data-count', data.length ? data.length + ' dipilih' : '');

            if (!data.length) {
                $wrap.hide();
                return;
            }
            $wrap.css('display', 'flex');

            data.forEach(d => $wrap.append(makeChip(d)));

            const $more = $(
                '<div class="ll-more-wrap"><button type="button" class="ll-more-btn"></button>' +
                '<div class="ll-more-menu"></div></div>'
            ).appendTo($wrap).hide();

            // cari batas baris ke-MAX_ROWS
            const $chips = $wrap.children('.ll-chip');
            const tops = [...new Set($chips.get().map(c => c.offsetTop))].sort((a, b) => a - b);
            if (tops.length <= MAX_ROWS) return;

            const limitTop = tops[MAX_ROWS - 1];
            $chips.each(function() {
                if (this.offsetTop > limitTop) $(this).hide();
            });

            // pastikan tombol "+N more" muat di baris terakhir
            $more.show();
            let $visible = $wrap.children('.ll-chip:visible');
            while ($more[0].offsetTop > limitTop && $visible.length > 1) {
                $visible.last().hide();
                $visible = $wrap.children('.ll-chip:visible');
            }

            const $hidden = $wrap.children('.ll-chip:hidden');
            $more.find('.ll-more-btn').text('+' + $hidden.length + ' more ▾');
            $hidden.each(function() {
                $more.find('.ll-more-menu').append($(this).clone().show());
            });
        }

        // hapus chip (di bar maupun di dropdown)
        $('#examTags').on('click', '.ll-chip button', function(e) {
            e.stopPropagation();
            const id = String($(this).closest('.ll-chip').data('id'));
            $sel.val(($sel.val() || []).filter(v => v !== id)).trigger('change');
        });

        // buka/tutup dropdown "+N more"
        $('#examTags').on('click', '.ll-more-btn', function(e) {
            e.stopPropagation();
            const $wrap = $(this).closest('.ll-more-wrap');
            const willOpen = !$wrap.hasClass('open');
            $wrap.toggleClass('open', willOpen);

            if (willOpen) {
                // reset ke left:0 dulu, lalu cek apakah keluar dari area tag
                $wrap.removeClass('align-right');
                const menuRight = $wrap.find('.ll-more-menu')[0].getBoundingClientRect().right;
                const limitRight = document.getElementById('examTags').getBoundingClientRect().right;
                if (menuRight > limitRight) {
                    $wrap.addClass('align-right');
                }
            }
        });
        $(document).on('click', () => $('.ll-more-wrap').removeClass('open'));

        // render ulang tiap pilihan berubah (setTimeout supaya jalan setelah select2 selesai update)
        $sel.on('change select2:select select2:unselect select2:clear', function() {
            setTimeout(renderExamTags, 0);
        });
        $(window).on('resize', renderExamTags);
        $(window).on('load', renderExamTags);
        renderExamTags();
    });

</script>
<script src="{{ asset('assets/js/face/result/log-expression.js') }}"></script>
@endpush
