// ============================================================
// Student Monitoring – Viat Map
// Shown after each correct answer when "analysis" is checked.
//
// Stat badge shows X:Y where:
//   X = this student's own attempt count on that option
//   Y = class-average attempt count on that option
//      (same ujian / kelas / session)
//
// Depends on get_translation.js (initialize / fetchTranslation)
// which is already loaded by view_soal_layout.
// ============================================================

// ----------------------------------------
// Bootstrap: render once translations arrive
// ----------------------------------------

document.addEventListener('translationsLoaded', function () {
    renderMonitoring();
    showNavigator();
    updateQuestionTitle();
});

// ----------------------------------------
// Render the 3-column monitoring layout
// ----------------------------------------

function renderMonitoring() {
    var formatType = monitoringData.format_type || 'default';
    var html = '';

    if (formatType === 'ideal') {
        html = renderIdealMonitoring();
    } else if (formatType === 'normal') {
        html = renderNormalMonitoring();
    } else {
        html = renderDefaultMonitoring();
    }

    // Prevent layout flash
    document.getElementById('contentMonitoring').style.visibility = 'hidden';
    document.getElementById('contentMonitoring').innerHTML = html;

    // Bind reading material button
    var btn = document.getElementById('showReadingMaterial');
    if (btn) {
        btn.addEventListener('click', function () {
            showReadingMaterial(decodeURIComponent(this.getAttribute('data-reading')));
        });
    }

    // Bind stat tooltips
    bindStatTooltips();

    // Adjust heights + line widths, then reveal
    setTimeout(function () {
        adjustLayout();
        setTimeout(function () {
            adjustLayout();
            document.getElementById('contentMonitoring').style.visibility = 'visible';
        }, 30);
    }, 50);

    // Re-calculate on resize
    window.addEventListener('resize', adjustLayout);
}

function getLegendHtml() {
    var legendMine = window.translations['my attempts'] || 'My Attempts';
    var legendAvg = window.translations['student average'] || 'Student Average';
    var legendHint = window.translations['hover stat for details'] || 'Hover pada stat X:Y untuk membandingkan percobaanmu dengan rata-rata siswa.';

    return '<div class="monitoring-legend-wrap">' +
        '<div class="monitoring-legend">' +
            '<span><span class="legend-dot legend-dot-mine"></span>' + legendMine + ' (X)</span>' +
            '<span><span class="legend-dot legend-dot-avg"></span>' + legendAvg + ' (Y)</span>' +
        '</div>' +
        '<div class="monitoring-legend-hint">' + legendHint + '</div>' +
    '</div>';
}

function getReadingBtnHtml() {
    if (!monitoringData.bacaan) return '';
    return '<button id="showReadingMaterial" class="btn monitoring-reading-btn" ' +
        'data-reading="' + encodeURIComponent(monitoringData.bacaan) + '">' +
        (window.translations['show reading material'] || 'Tampilkan Bahan Bacaan') +
        '</button>';
}

function toIntCount(value) {
    var n = parseInt(value, 10);
    return isNaN(n) ? 0 : n;
}

function getMyAttemptItemClass(myCount) {
    return toIntCount(myCount) > 0 ? ' item-selected-by-me' : '';
}

function getMyAttemptBadgeClass(myCount) {
    return toIntCount(myCount) > 0 ? ' stat-label-my-attempt' : '';
}

function getStatDataAttrs(myCount, avgCount, isKey) {
    var my = toIntCount(myCount);
    var avg = toIntCount(avgCount);
    var hasMyAttempt = my > 0 ? '1' : '0';
    var key = isKey ? '1' : '0';

    return 'data-my-count="' + my + '" data-avg-count="' + avg + '" data-is-key="' + key + '" data-has-my-attempt="' + hasMyAttempt + '"';
}

function isHighlightedForColumn(option, columnType) {
    if (!option) return false;
    if (parseInt(option.is_correct) !== 1) return false;
    return String(option.sourceType || '').toLowerCase() === String(columnType || '').toLowerCase();
}

function renderIdealMonitoring() {
    var options = monitoringData.ideal_options || [];
    var rowCount = options.length;

    var warrantRows = '';
    var claimRows = '';
    var groundRows = '';

    for (var i = 0; i < rowCount; i++) {
        var opt = options[i];

        // Helper to generate a badge
        var genTitle = function (myC, avgC) {
            return (window.translations['my attempts'] || 'Percobaan saya') + ': ' + myC + ' | ' + (window.translations['student average'] || 'Rata-rata siswa') + ': ' + avgC;
        };

        var warrantMy = toIntCount(opt.warrant_my_count);
        var claimMy = toIntCount(opt.claim_my_count);
        var groundMy = toIntCount(opt.ground_my_count);

        var warrantKunci = isHighlightedForColumn(opt, 'warrant');
        var claimKunci = isHighlightedForColumn(opt, 'claim');
        var groundKunci = isHighlightedForColumn(opt, 'ground');

        var warrantItemClass = 'monitoring-item warrant-item' + (warrantKunci ? ' item-kunci' : '') + getMyAttemptItemClass(warrantMy);
        var claimItemClass = 'monitoring-item claim-item' + (claimKunci ? ' item-kunci' : '') + getMyAttemptItemClass(claimMy);
        var groundItemClass = 'monitoring-item ground-item' + (groundKunci ? ' item-kunci' : '') + getMyAttemptItemClass(groundMy);

        var warrantBadgeClass = 'monitoring-stat-label warrant-stat-label' + (warrantKunci ? ' stat-label-kunci' : '') + getMyAttemptBadgeClass(warrantMy);
        var claimBadgeClass = 'monitoring-stat-label claim-stat-label' + (claimKunci ? ' stat-label-kunci' : '') + getMyAttemptBadgeClass(claimMy);
        var groundBadgeClass = 'monitoring-stat-label ground-stat-label' + (groundKunci ? ' stat-label-kunci' : '') + getMyAttemptBadgeClass(groundMy);

        // Warrant col
        warrantRows +=
            '<div class="' + warrantItemClass + '">' +
                '<label class="monitoring-label">' + opt.text + '</label>' +
                '<span class="' + warrantBadgeClass + '" ' + getStatDataAttrs(warrantMy, opt.warrant_avg_count, warrantKunci) + ' title="' + genTitle(warrantMy, opt.warrant_avg_count) + '" style="left: auto; right: 10px;">' +
                    opt.warrant_my_count + ':' + opt.warrant_avg_count +
                '</span>' +
            '</div>';

        // Claim col
        claimRows +=
            '<div class="' + claimItemClass + '">' +
                '<label class="monitoring-label">' + opt.text + '</label>' +
                '<span class="' + claimBadgeClass + '" ' + getStatDataAttrs(claimMy, opt.claim_avg_count, claimKunci) + ' title="' + genTitle(claimMy, opt.claim_avg_count) + '" style="left: auto; right: 10px;">' +
                    opt.claim_my_count + ':' + opt.claim_avg_count +
                '</span>' +
            '</div>';

        // Ground col
        groundRows +=
            '<div class="' + groundItemClass + '">' +
                '<label class="monitoring-label">' + opt.text + '</label>' +
                '<span class="' + groundBadgeClass + '" ' + getStatDataAttrs(groundMy, opt.ground_avg_count, groundKunci) + ' title="' + genTitle(groundMy, opt.ground_avg_count) + '" style="left: 10px; right: auto;">' +
                    opt.ground_my_count + ':' + opt.ground_avg_count +
                '</span>' +
            '</div>';
    }

    return getLegendHtml() +
        '<div class="monitoring-reading-wrap text-center mb-2">' + getReadingBtnHtml() + '</div>' +
        '<div class="monitoring-grid analysis-ideal d-flex row mt-2">' +
            '<div class="column warrant-column col-4">' +
                '<div class="warrant-table text-center mb-3">WARRANT</div>' +
                '<div class="warrant-column-content" style="--item-count: ' + rowCount + '">' + warrantRows + '</div>' +
            '</div>' +
            '<div class="column middle-column d-flex flex-column col-4">' +
                '<div class="warrant-table text-center mb-3">CLAIM</div>' +
                '<div class="warrant-column-content claim-column-content" style="--item-count: ' + rowCount + '">' + claimRows + '</div>' +
            '</div>' +
            '<div class="column ground-column col-4">' +
                '<div class="ground-table text-center mb-3">GROUND</div>' +
                '<div class="ground-column-content" style="--item-count: ' + rowCount + '">' + groundRows + '</div>' +
            '</div>' +
        '</div>';
}

function renderNormalMonitoring() {
    var options = monitoringData.normal_options || [];
    var rowCount = options.length;

    var warrantRows = '';
    var groundRows = '';

    for (var i = 0; i < rowCount; i++) {
        var opt = options[i];

        var warrantMy = toIntCount(opt.warrant_my_count);
        var groundMy = toIntCount(opt.ground_my_count);

        var warrantKunci = isHighlightedForColumn(opt, 'warrant');
        var groundKunci = isHighlightedForColumn(opt, 'ground');

        var warrantItemClass = 'monitoring-item warrant-item' + (warrantKunci ? ' item-kunci' : '') + getMyAttemptItemClass(warrantMy);
        var groundItemClass = 'monitoring-item ground-item' + (groundKunci ? ' item-kunci' : '') + getMyAttemptItemClass(groundMy);

        var warrantBadgeClass = 'monitoring-stat-label warrant-stat-label' + (warrantKunci ? ' stat-label-kunci' : '') + getMyAttemptBadgeClass(warrantMy);
        var groundBadgeClass = 'monitoring-stat-label ground-stat-label' + (groundKunci ? ' stat-label-kunci' : '') + getMyAttemptBadgeClass(groundMy);

        var wTitle = (window.translations['my attempts'] || 'Percobaan saya') + ': ' + warrantMy + ' | ' + (window.translations['student average'] || 'Rata-rata siswa') + ': ' + opt.warrant_avg_count;
        warrantRows +=
            '<div class="' + warrantItemClass + '">' +
                '<label class="monitoring-label">' + opt.text + '</label>' +
                '<span class="' + warrantBadgeClass + '" ' + getStatDataAttrs(warrantMy, opt.warrant_avg_count, warrantKunci) + ' title="' + wTitle + '">' +
                    opt.warrant_my_count + ':' + opt.warrant_avg_count +
                '</span>' +
                '<div class="monitoring-pseudo-link"></div>' +
            '</div>';

        var gTitle = (window.translations['my attempts'] || 'Percobaan saya') + ': ' + groundMy + ' | ' + (window.translations['student average'] || 'Rata-rata siswa') + ': ' + opt.ground_avg_count;
        groundRows +=
            '<div class="' + groundItemClass + '">' +
                '<label class="monitoring-label">' + opt.text + '</label>' +
                '<span class="' + groundBadgeClass + '" ' + getStatDataAttrs(groundMy, opt.ground_avg_count, groundKunci) + ' title="' + gTitle + '">' +
                    opt.ground_my_count + ':' + opt.ground_avg_count +
                '</span>' +
                '<div class="monitoring-pseudo-link"></div>' +
            '</div>';
    }

    return getLegendHtml() +
        '<div class="monitoring-grid d-flex row mt-2">' +
            '<div class="column warrant-column col-4">' +
                '<div class="warrant-table text-center mb-3">WARRANT</div>' +
                '<div class="warrant-column-content" style="--item-count: ' + rowCount + '">' + warrantRows + '</div>' +
            '</div>' +
            '<div class="column middle-column d-flex flex-column col-4">' +
                '<div class="reading-material text-center mb-3">' + getReadingBtnHtml() + '</div>' +
                '<div class="main-statement align-content-center text-center p-3">' + (monitoringData.claim || '') + '</div>' +
            '</div>' +
            '<div class="column ground-column col-4">' +
                '<div class="ground-table text-center mb-3">GROUND</div>' +
                '<div class="ground-column-content" style="--item-count: ' + rowCount + '">' + groundRows + '</div>' +
            '</div>' +
        '</div>';
}

function renderDefaultMonitoring() {
    var grounds  = monitoringData.grounds  || [];
    var warrants = monitoringData.warrants || [];
    var claim    = monitoringData.claim    || '';
    var rowCount = Math.max(grounds.length, warrants.length);

    var warrantRows = '';
    for (var i = 0; i < rowCount; i++) {
        var w = warrants[i];
        if (!w) {
            warrantRows += '<div class="monitoring-item"></div>';
            continue;
        }
        var isCorrect = parseInt(w.is_correct) === 1;
        var myC = toIntCount(w.my_count !== undefined ? w.my_count : 0);
        var avgC = toIntCount(w.avg_count !== undefined ? w.avg_count : 0);
        var kunciCls = isCorrect ? ' item-kunci' : '';
        var myItemCls = getMyAttemptItemClass(myC);
        var badgeCls = (isCorrect ? ' stat-label-kunci' : '') + getMyAttemptBadgeClass(myC);
        var titleAttr = (window.translations['my attempts'] || 'Percobaan saya') + ': ' + myC + ' | ' + (window.translations['student average'] || 'Rata-rata siswa') + ': ' + avgC;

        warrantRows +=
            '<div class="monitoring-item warrant-item' + kunciCls + myItemCls + '">' +
                '<label class="monitoring-label">' + w.text + '</label>' +
                '<span class="monitoring-stat-label warrant-stat-label' + badgeCls + '" ' + getStatDataAttrs(myC, avgC, isCorrect) + ' title="' + titleAttr + '">' + myC + ':' + avgC + '</span>' +
                '<div class="monitoring-pseudo-link"></div>' +
            '</div>';
    }

    var groundRows = '';
    for (var i = 0; i < rowCount; i++) {
        var g = grounds[i];
        if (!g) {
            groundRows += '<div class="monitoring-item"></div>';
            continue;
        }
        var isCorrect = parseInt(g.is_correct) === 1;
        var myC = toIntCount(g.my_count !== undefined ? g.my_count : 0);
        var avgC = toIntCount(g.avg_count !== undefined ? g.avg_count : 0);
        var kunciCls = isCorrect ? ' item-kunci' : '';
        var myItemCls = getMyAttemptItemClass(myC);
        var badgeCls = (isCorrect ? ' stat-label-kunci' : '') + getMyAttemptBadgeClass(myC);
        var titleAttr = (window.translations['my attempts'] || 'Percobaan saya') + ': ' + myC + ' | ' + (window.translations['student average'] || 'Rata-rata siswa') + ': ' + avgC;

        groundRows +=
            '<div class="monitoring-item ground-item' + kunciCls + myItemCls + '">' +
                '<label class="monitoring-label">' + g.text + '</label>' +
                '<span class="monitoring-stat-label ground-stat-label' + badgeCls + '" ' + getStatDataAttrs(myC, avgC, isCorrect) + ' title="' + titleAttr + '">' + myC + ':' + avgC + '</span>' +
                '<div class="monitoring-pseudo-link"></div>' +
            '</div>';
    }

    return getLegendHtml() +
        '<div class="monitoring-grid d-flex row mt-2">' +
            '<div class="column warrant-column col-4">' +
                '<div class="warrant-table text-center mb-3">WARRANT</div>' +
                '<div class="warrant-column-content" style="--item-count: ' + rowCount + '">' + warrantRows + '</div>' +
            '</div>' +
            '<div class="column middle-column d-flex flex-column col-4">' +
                '<div class="reading-material text-center mb-3">' + getReadingBtnHtml() + '</div>' +
                '<div class="main-statement align-content-center text-center p-3">' + claim + '</div>' +
            '</div>' +
            '<div class="column ground-column col-4">' +
                '<div class="ground-table text-center mb-3">GROUND</div>' +
                '<div class="ground-column-content" style="--item-count: ' + rowCount + '">' + groundRows + '</div>' +
            '</div>' +
        '</div>';
}

// ----------------------------------------
// Reading material modal
// ----------------------------------------

function showReadingMaterial(bacaanSoalData) {
    var sentenceArray = typeof bacaanSoalData === 'string' ? bacaanSoalData.split('/') : [];
    var buttonsHtml   = '';
    sentenceArray.forEach(function (sentence) {
        if (sentence.trim()) {
            buttonsHtml += '<button class="btn sentence-btn m-1">' + sentence.trim() + '</button>';
        }
    });

    Swal.fire({
        title: window.translations['bahan bacaan'] || 'Bahan Bacaan',
        html: buttonsHtml,
        showConfirmButton: false,
        showCloseButton: true,
        customClass: {
            title: 'title-alert-custom',
            closeButton: 'close-button-custom',
        },
    });
}

// ----------------------------------------
// Stat tooltip hover popup
// ----------------------------------------

function bindStatTooltips() {
    // Create a shared floating tooltip if it doesn't exist yet
    if (!document.getElementById('monitoringTooltip')) {
        var tip = document.createElement('div');
        tip.id        = 'monitoringTooltip';
        tip.className = 'monitoring-tooltip';
        document.body.appendChild(tip);
    }
    var tooltip = document.getElementById('monitoringTooltip');

    var activeItem = null;

    function setActiveItem(el) {
        if (activeItem) {
            activeItem.classList.remove('is-hovered');
            activeItem = null;
        }

        if (!el) return;

        var item = el.closest('.monitoring-item');
        if (item) {
            item.classList.add('is-hovered');
            activeItem = item;
        }
    }

    function parseCountPair(value) {
        var parts = String(value || '').trim().split(':');
        return {
            myCount: toIntCount(parts[0]),
            avgCount: toIntCount(parts[1])
        };
    }

    function resolveAnchorElement(el) {
        if (!el) return null;

        if (el.classList && el.classList.contains('monitoring-stat-label')) {
            return el;
        }

        var item = el.closest ? el.closest('.monitoring-item') : null;
        if (!item) return el;

        var statEl = item.querySelector('.monitoring-stat-label');
        return statEl || el;
    }

    function getDataFromTarget(el) {
        var statEl = null;

        if (el.classList.contains('monitoring-stat-label')) {
            statEl = el;
        } else {
            var item = el.closest('.monitoring-item');
            if (item) {
                statEl = item.querySelector('.monitoring-stat-label');
            }
        }

        if (!statEl) {
            return {
                myCount: 0,
                avgCount: 0,
                isKey: false,
                hasMyAttempt: false,
                anchorEl: resolveAnchorElement(el)
            };
        }

        var parsed = parseCountPair(statEl.textContent || '0:0');
        var myCount = statEl.getAttribute('data-my-count');
        var avgCount = statEl.getAttribute('data-avg-count');
        var isKey = statEl.getAttribute('data-is-key');
        var hasMyAttempt = statEl.getAttribute('data-has-my-attempt');

        return {
            myCount: myCount !== null ? toIntCount(myCount) : parsed.myCount,
            avgCount: avgCount !== null ? toIntCount(avgCount) : parsed.avgCount,
            isKey: isKey === '1' || statEl.classList.contains('stat-label-kunci'),
            hasMyAttempt: hasMyAttempt === '1' || (myCount !== null ? toIntCount(myCount) > 0 : parsed.myCount > 0),
            anchorEl: statEl
        };
    }

    function showTip(el) {
        var data = getDataFromTarget(el);

        var body =
            '<strong>' + (window.translations['my attempts'] || 'My Attempts') + ':</strong> ' + data.myCount + '<br>' +
            '<strong>' + (window.translations['student average'] || 'Student Average') + ':</strong> ' + data.avgCount;

        if (data.hasMyAttempt) {
            body += '<div class="stat-tip-my-attempt"><i class="bx bx-user-pin"></i> ' +
                (window.translations['your picked option'] || 'Ini termasuk opsi yang kamu pilih.') + '</div>';
        }

        if (data.isKey) {
            body += '<div class="stat-tip-kunci"><i class="bx bx-check-circle"></i> ' +
                (window.translations['correct answer'] || 'Jawaban kunci') + '</div>';
        }

        tooltip.innerHTML = body;
        tooltip.classList.add('visible');
        setActiveItem(el);
        positionTip(data.anchorEl || el);
    }

    function positionTip(el) {
        var anchor = resolveAnchorElement(el) || el;
        if (!anchor || !anchor.getBoundingClientRect) return;

        var rect = anchor.getBoundingClientRect();
        var tipW = tooltip.offsetWidth;
        var tipH = tooltip.offsetHeight;
        var margin = 10;

        var left = rect.left + rect.width / 2 - tipW / 2;
        var maxLeft = Math.max(margin, window.innerWidth - tipW - margin);
        left = Math.max(margin, Math.min(left, maxLeft));

        var top = rect.bottom + 8;
        if (top + tipH > window.innerHeight - margin) {
            top = Math.max(margin, rect.top - tipH - 8);
        }

        tooltip.style.left = left + 'px';
        tooltip.style.top = top + 'px';
    }

    function hideTip() {
        tooltip.classList.remove('visible');
        setActiveItem(null);
    }

    var hoverTargets = [];
    document.querySelectorAll('.monitoring-stat-label').forEach(function (el) {
        hoverTargets.push(el);
    });
    document.querySelectorAll('.monitoring-item.item-selected-by-me .monitoring-label').forEach(function (el) {
        hoverTargets.push(el);
    });

    hoverTargets.forEach(function (el) {
        el.addEventListener('mouseenter', function () { showTip(el); });
        el.addEventListener('mousemove', function () { positionTip(el); });
        el.addEventListener('mouseleave', hideTip);
        el.addEventListener('focus', function () { showTip(el); });
        el.addEventListener('blur', hideTip);
        el.addEventListener('touchstart', function () { showTip(el); }, { passive: true });
        el.addEventListener('touchend', hideTip, { passive: true });
        el.addEventListener('touchcancel', hideTip, { passive: true });
    });
}

// ----------------------------------------
// Row-height alignment (warrant ↔ ground rows)
// + claim-box height to span full content area
// ----------------------------------------

function adjustLayout() {
    var warrantItems = document.querySelectorAll('.monitoring-grid .warrant-item');
    var groundItems  = document.querySelectorAll('.monitoring-grid .ground-item');
    var claimItems   = document.querySelectorAll('.monitoring-grid .claim-item');
    var n = Math.max(warrantItems.length, groundItems.length, claimItems.length);

    // ── Step 1: equalise row heights ─────────────────────────────────────
    for (var i = 0; i < n; i++) {
        var w = warrantItems[i];
        var g = groundItems[i];
        var c = claimItems[i];

        if (w) w.style.height = '';
        if (g) g.style.height = '';
        if (c) c.style.height = '';

        var hW = w ? w.scrollHeight : 0;
        var hG = g ? g.scrollHeight : 0;
        var hC = c ? c.scrollHeight : 0;
        
        var maxH = Math.max(hW, hG, hC, 60);
        if (w) w.style.height = maxH + 'px';
        if (g) g.style.height = maxH + 'px';
        if (c) c.style.height = maxH + 'px';
    }

    // ── Step 2: stretch claim box to full content height (if normal/default) ──
    var warrantContent = document.querySelector('.monitoring-grid .warrant-column-content');
    var mainStatement  = document.querySelector('.monitoring-grid .main-statement');
    if (warrantContent && mainStatement) {
        var contentH = warrantContent.offsetHeight;
        if (contentH > 0) mainStatement.style.height = contentH + 'px';
    }

    // ── Step 3: set pseudo-link widths precisely from box edge → claim edge
    //            and centre the stat badge on that line                   ──
    if (!mainStatement) return; // skip for ideal format
    var claimRect = mainStatement.getBoundingClientRect();

    warrantItems.forEach(function (item) {
        var link  = item.querySelector('.monitoring-pseudo-link');
        var badge = item.querySelector('.monitoring-stat-label');
        if (!link) return;

        var itemRect  = item.getBoundingClientRect();
        var lineWidth = Math.max(0, claimRect.left - itemRect.right);
        link.style.width = lineWidth + 'px';

        if (badge) {
            var badgeW  = badge.offsetWidth;
            var midLeft = lineWidth / 2 - badgeW / 2;
            badge.style.left  = 'calc(100% + ' + midLeft + 'px)';
            badge.style.right = '';
        }
    });

    groundItems.forEach(function (item) {
        var link  = item.querySelector('.monitoring-pseudo-link');
        var badge = item.querySelector('.monitoring-stat-label');
        if (!link) return;

        var itemRect  = item.getBoundingClientRect();
        var lineWidth = Math.max(0, itemRect.left - claimRect.right);
        link.style.width = lineWidth + 'px';

        if (badge) {
            var badgeW   = badge.offsetWidth;
            var midRight = lineWidth / 2 - badgeW / 2;
            badge.style.right = 'calc(100% + ' + midRight + 'px)';
            badge.style.left  = '';
        }
    });
}

// ----------------------------------------
// Sidebar navigator (shows all questions, current highlighted)
// ----------------------------------------

function showNavigator() {
    if (!document.getElementById('navigatorSoal')) return;

    var html = '<div>';
    for (var i = 0; i < totalSoal; i++) {
        var cls = '';
        if (i < noSoal) {
            cls = 'bg-answered';     // already answered
        } else if (i === noSoal) {
            cls = 'bg-answered active'; // just answered (this monitoring page)
        }
        // future questions have no class
        html += '<a href="#" class="' + cls + '" onclick="return false;">' + (i + 1) + '</a>';
    }
    html += '</div>';

    document.getElementById('navigatorSoal').innerHTML = html;

    var gridColumns = openingSidebar ? 'repeat(4, 1fr)' : 'repeat(1, 1fr)';
    $('#navigatorSoal div').css('grid-template-columns', gridColumns);
}

// ----------------------------------------
// Update the question subtitle below the header
// ----------------------------------------

function updateQuestionTitle() {
    var el = document.getElementById('question-subtitle');
    if (!el) return;
    el.textContent =
        (window.translations['group exam'] || 'Ujian Kelompok') + ': ' +
        dataUjian.nama_ujian + ' — ' +
        (window.translations['question'] || 'Soal') + ' ' +
        (parseInt(noSoal) + 1) + ' ' +
        (window.translations['of'] || 'dari') + ' ' +
        totalSoal;
}
