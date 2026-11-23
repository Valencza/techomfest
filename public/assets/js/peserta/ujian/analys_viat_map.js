// ============================================================
// Analysis Viat Map - Participant View
// Self-contained: includes all base (analys_js) + participant logic
// ============================================================

// ----------------------------------------
// Base: data structures + initialization
// ----------------------------------------

let soals = [];
var visitedSoals = new Set();

// ----------------------------------------
// Visited state persistence (localStorage)
// ----------------------------------------

function visitedKey() {
    var sesi = (typeof session !== 'undefined' && session !== null && session !== '')
        ? session
        : 'default';
    return 'viatMapVisited_' + idUjianPeserta + '_' + sesi;
}

function loadVisitedSoals() {
    try {
        // Cleanup legacy key from previous implementation (localStorage, no session scope).
        localStorage.removeItem('viatMapVisited_' + idUjianPeserta);

        var stored = sessionStorage.getItem(visitedKey());
        if (stored) {
            JSON.parse(stored).forEach(function(idx) {
                var index = parseInt(idx, 10);
                if (!isNaN(index) && index >= 0 && index < soals.length) {
                    visitedSoals.add(index);
                }
            });
        }
    } catch (e) {}
}

function saveVisitedSoals() {
    try {
        sessionStorage.setItem(visitedKey(), JSON.stringify(Array.from(visitedSoals)));
    } catch (e) {}
}

function clearVisitedSoals() {
    visitedSoals.clear();
    sessionStorage.removeItem(visitedKey());
}

document.addEventListener('translationsLoaded', function () {
    dataSoals.forEach(function(dataSoal) {
        var existingSoal = soals.find(function(soal) { return soal.id === dataSoal.opsi.id; });
        if (existingSoal) {
            existingSoal.items.push(dataSoal);
        } else {
            soals.push({
                id: dataSoal.opsi.id,
                items: [dataSoal],
            });
        }
    });

    // Restore visited state from localStorage (survives page refresh)
    loadVisitedSoals();

    var storedNoSoal = sessionStorage.getItem('noSoal');
    if (storedNoSoal) {
        buka(storedNoSoal);
        sessionStorage.removeItem('noSoal');
    } else {
        buka(soalAktif);
    }
});

// ----------------------------------------
// Base: render question (with participant layout integration)
// ----------------------------------------

function getFormatType(isiSoal) {
    return ((isiSoal.items[0] || {}).opsi || {}).format_type || 'default';
}

function getLegendHtml() {
    var legendTotal = window.translations['total attempts'] || 'Total Percobaan';
    var legendUnique = window.translations['unique choosers'] || 'Siswa yang memilih';
    var legendHint = window.translations['hover stat for details'] || 'Hover pada stat X:Y untuk melihat perbandingan detail.';

    return '<div class="analysis-legend-wrap">' +
        '<div class="analysis-legend">' +
            '<span><span class="legend-dot legend-dot-mine"></span>' + legendTotal + ' (X)</span>' +
            '<span><span class="legend-dot legend-dot-avg"></span>' + legendUnique + ' (Y)</span>' +
        '</div>' +
        '<div class="analysis-legend-hint">' + legendHint + '</div>' +
    '</div>';
}

function toIntCount(value) {
    var n = parseInt(value, 10);
    return isNaN(n) ? 0 : n;
}

function getReadingButtonHtml(noSoal) {
    var reading = bacaanSoal && bacaanSoal[noSoal] ? bacaanSoal[noSoal] : '';
    if (!reading) return '';
    return '<button id="showReadingMaterial" class="btn" data-reading="' + reading + '">' +
        (window.translations['show reading material'] || 'Tampilkan Bahan Bacaan') +
        '</button>';
}

function renderDefaultAnalysis(isiSoal, noSoal) {
    return getLegendHtml() +
    '<div class="analysis-grid d-flex row mt-3">' +
        '<div class="column warrant-column col-4">' +
            '<div class="warrant-table text-center mb-3">WARRANT</div>' +
            '<div class="warrant-column-content" style="--item-count: ' + isiSoal.items.length + '">' +
                isiSoal.items.map(function(soalItem, i) {
                    var warrantIsKunci = parseInt(soalItem.opsi.isKunciWarrant || 0) === 1;
                    var warrantChosenWrong = (!warrantIsKunci && soalItem.opsi.warrantMyCount > 0);
                    var warrantPicked = toIntCount(soalItem.opsi.warrantMyCount) > 0;
                    var warrantItemClass = (warrantIsKunci ? 'highlight-kunci' : '') + (warrantChosenWrong ? ' chosen-by-me-wrong' : '') + (warrantPicked ? ' picked-by-me' : '');
                    return '<div class="warrant-item d-flex gap-2 position-relative mb-2 align-items-center ' + warrantItemClass + '" data-index="' + soalItem.opsi.warrantCount + ' : ' + soalItem.opsi.warrantEmailCount + '">' +
                        '<input type="checkbox" class="warrant-checkbox" name="soals[]" id="warrant_' + soalItem.opsi.id + '_' + i + '" value="' + soalItem.opsi.id + '">' +
                        '<label for="warrant_' + soalItem.opsi.warrant_id + '_' + i + '" class="p-2 d-flex align-items-center">' + soalItem.opsi.warrant + '</label>' +
                        '<a href="#" class="pseudo-link"></a>' +
                        '<span class="stat-label warrant-stat-label' + (warrantIsKunci ? ' stat-label-kunci' : (warrantChosenWrong ? ' stat-label-chosen-wrong' : '')) + (warrantPicked ? ' stat-label-picked-by-me' : '') + '"' +
                            ' data-count="' + soalItem.opsi.warrantCount + '"' +
                            ' data-students="' + soalItem.opsi.warrantEmailCount + '"' +
                            ' data-avg="' + soalItem.opsi.warrantAvg + '"' +
                            ' data-kunci="' + (warrantIsKunci ? 1 : 0) + '"' +
                            ' data-my-count="' + soalItem.opsi.warrantMyCount + '"' +
                            ' data-other-count="' + soalItem.opsi.warrantOtherCount + '">' +
                            soalItem.opsi.warrantCount + ':' + soalItem.opsi.warrantEmailCount +
                        '</span>' +
                    '</div>';
                }).join('') +
            '</div>' +
        '</div>' +
        '<div class="column middle-column d-flex flex-column col-4">' +
            '<div class="reading-material text-center mb-3">' + getReadingButtonHtml(noSoal) + '</div>' +
            '<div class="main-statement align-content-center text-center p-3">' + isiSoal.items[0].reading + '</div>' +
        '</div>' +
        '<div class="column ground-column col-4">' +
            '<div class="ground-table text-center mb-3">GROUND</div>' +
            '<div class="ground-column-content" style="--item-count: ' + isiSoal.items.length + '">' +
                isiSoal.items.map(function(soalItem, i) {
                    var groundIsKunci = parseInt(soalItem.opsi.isKunciGround || 0) === 1;
                    var groundChosenWrong = (!groundIsKunci && soalItem.opsi.groundMyCount > 0);
                    var groundPicked = toIntCount(soalItem.opsi.groundMyCount) > 0;
                    var groundItemClass = (groundIsKunci ? 'highlight-kunci' : '') + (groundChosenWrong ? ' chosen-by-me-wrong' : '') + (groundPicked ? ' picked-by-me' : '');
                    return '<div class="ground-item d-flex gap-2 position-relative mb-2 align-items-center ' + groundItemClass + '" data-index="' + soalItem.opsi.groundCount + ' : ' + soalItem.opsi.groundEmailCount + '">' +
                        '<a href="#" class="pseudo-link"></a>' +
                        '<span class="stat-label ground-stat-label' + (groundIsKunci ? ' stat-label-kunci' : (groundChosenWrong ? ' stat-label-chosen-wrong' : '')) + (groundPicked ? ' stat-label-picked-by-me' : '') + '"' +
                            ' data-count="' + soalItem.opsi.groundCount + '"' +
                            ' data-students="' + soalItem.opsi.groundEmailCount + '"' +
                            ' data-avg="' + soalItem.opsi.groundAvg + '"' +
                            ' data-kunci="' + (groundIsKunci ? 1 : 0) + '"' +
                            ' data-my-count="' + soalItem.opsi.groundMyCount + '"' +
                            ' data-other-count="' + soalItem.opsi.groundOtherCount + '">' +
                            soalItem.opsi.groundCount + ':' + soalItem.opsi.groundEmailCount +
                        '</span>' +
                        '<label for="ground_' + soalItem.opsi.ground_id + '_' + i + '" class="p-2 d-flex align-items-center">' + soalItem.opsi.ground + '</label>' +
                        '<input type="checkbox" class="ground-checkbox" name="soals[]" id="ground_' + soalItem.opsi.id + '_' + i + '" value="' + soalItem.opsi.id + '">' +
                    '</div>';
                }).join('') +
            '</div>' +
        '</div>' +
    '</div>';
}

function renderNormalAnalysis(isiSoal, noSoal) {
    var opsiMeta = (isiSoal.items[0] || {}).opsi || {};
    var options = [];

    if (Array.isArray(opsiMeta.normal_options) && opsiMeta.normal_options.length > 0) {
        options = opsiMeta.normal_options.map(function(opt) {
            var sourceType = opt.sourceType || '';
            return {
                text: opt.text || '',
                sourceType: sourceType,
                is_correct: opt.is_correct || 0,
                warrant_id: sourceType === 'warrant' ? opt.id : null,
                ground_id: sourceType === 'ground' ? opt.id : null,
                opt_id: opt.id,
                warrantCount: opt.warrantCount || 0,
                warrantEmailCount: opt.warrantEmailCount || 0,
                warrantMyCount: opt.warrantMyCount || 0,
                warrantOtherCount: opt.warrantOtherCount || 0,
                warrantAvg: opt.warrantAvg || 0,
                groundCount: opt.groundCount || 0,
                groundEmailCount: opt.groundEmailCount || 0,
                groundMyCount: opt.groundMyCount || 0,
                groundOtherCount: opt.groundOtherCount || 0,
                groundAvg: opt.groundAvg || 0
            };
        });
    } else {
        isiSoal.items.forEach(function(item) {
            if ((item.opsi.warrant || '').toString().trim() !== '') {
                options.push({
                    text: item.opsi.warrant,
                    sourceType: 'warrant',
                    is_correct: item.opsi.isKunciWarrant || 0,
                    warrant_id: item.opsi.warrant_id,
                    opt_id: item.opsi.id,
                    warrantCount: item.opsi.warrantCount,
                    warrantEmailCount: item.opsi.warrantEmailCount,
                    warrantMyCount: item.opsi.warrantMyCount,
                    warrantOtherCount: item.opsi.warrantOtherCount,
                    warrantAvg: item.opsi.warrantAvg,
                    groundCount: 0,
                    groundEmailCount: 0,
                    groundMyCount: 0,
                    groundOtherCount: 0,
                    groundAvg: 0
                });
            }

            if ((item.opsi.ground || '').toString().trim() !== '') {
                options.push({
                    text: item.opsi.ground,
                    sourceType: 'ground',
                    is_correct: item.opsi.isKunciGround || 0,
                    ground_id: item.opsi.ground_id,
                    opt_id: item.opsi.id,
                    warrantCount: 0,
                    warrantEmailCount: 0,
                    warrantMyCount: 0,
                    warrantOtherCount: 0,
                    warrantAvg: 0,
                    groundCount: item.opsi.groundCount,
                    groundEmailCount: item.opsi.groundEmailCount,
                    groundMyCount: item.opsi.groundMyCount,
                    groundOtherCount: item.opsi.groundOtherCount,
                    groundAvg: item.opsi.groundAvg
                });
            }
        });
    }

    var warrantRows = options.map(function(opt, idx) {
        var isKunci = opt.sourceType === 'warrant' && parseInt(opt.is_correct) === 1;
        var chosenWrong = !isKunci && opt.warrantMyCount > 0;
        var picked = toIntCount(opt.warrantMyCount) > 0;
        var itemClass = (isKunci ? 'highlight-kunci' : '') + (chosenWrong ? ' chosen-by-me-wrong' : '') + (picked ? ' picked-by-me' : '');
        return '<div class="warrant-item d-flex gap-2 position-relative mb-2 align-items-center ' + itemClass + '" data-index="' + opt.warrantCount + ' : ' + opt.warrantEmailCount + '">' +
            '<input type="checkbox" class="warrant-checkbox" name="soals[]" id="warrant_' + opt.opt_id + '_' + idx + '" value="' + opt.opt_id + '">' +
            '<label for="warrant_' + opt.warrant_id + '_' + idx + '" class="p-2 d-flex align-items-center">' + opt.text + '</label>' +
            '<a href="#" class="pseudo-link"></a>' +
            '<span class="stat-label warrant-stat-label' + (isKunci ? ' stat-label-kunci' : (chosenWrong ? ' stat-label-chosen-wrong' : '')) + (picked ? ' stat-label-picked-by-me' : '') + '" data-count="' + opt.warrantCount + '" data-students="' + opt.warrantEmailCount + '" data-avg="' + opt.warrantAvg + '" data-kunci="' + (isKunci ? 1 : 0) + '" data-my-count="' + opt.warrantMyCount + '" data-other-count="' + opt.warrantOtherCount + '">' +
                opt.warrantCount + ':' + opt.warrantEmailCount +
            '</span>' +
        '</div>';
    }).join('');

    var groundRows = options.map(function(opt, idx) {
        var isKunci = opt.sourceType === 'ground' && parseInt(opt.is_correct) === 1;
        var chosenWrong = !isKunci && opt.groundMyCount > 0;
        var picked = toIntCount(opt.groundMyCount) > 0;
        var itemClass = (isKunci ? 'highlight-kunci' : '') + (chosenWrong ? ' chosen-by-me-wrong' : '') + (picked ? ' picked-by-me' : '');
        return '<div class="ground-item d-flex gap-2 position-relative mb-2 align-items-center ' + itemClass + '" data-index="' + opt.groundCount + ' : ' + opt.groundEmailCount + '">' +
            '<a href="#" class="pseudo-link"></a>' +
            '<span class="stat-label ground-stat-label' + (isKunci ? ' stat-label-kunci' : (chosenWrong ? ' stat-label-chosen-wrong' : '')) + (picked ? ' stat-label-picked-by-me' : '') + '" data-count="' + opt.groundCount + '" data-students="' + opt.groundEmailCount + '" data-avg="' + opt.groundAvg + '" data-kunci="' + (isKunci ? 1 : 0) + '" data-my-count="' + opt.groundMyCount + '" data-other-count="' + opt.groundOtherCount + '">' +
                opt.groundCount + ':' + opt.groundEmailCount +
            '</span>' +
            '<label for="ground_' + opt.ground_id + '_' + idx + '" class="p-2 d-flex align-items-center">' + opt.text + '</label>' +
            '<input type="checkbox" class="ground-checkbox" name="soals[]" id="ground_' + opt.opt_id + '_' + idx + '" value="' + opt.opt_id + '">' +
        '</div>';
    }).join('');

    return getLegendHtml() +
        '<div class="analysis-grid analysis-normal d-flex row mt-3">' +
            '<div class="column warrant-column col-4">' +
                '<div class="warrant-table text-center mb-3">WARRANT</div>' +
                '<div class="warrant-column-content">' + warrantRows + '</div>' +
            '</div>' +
            '<div class="column middle-column d-flex flex-column col-4">' +
                '<div class="reading-material text-center mb-3">' + getReadingButtonHtml(noSoal) + '</div>' +
                '<div class="main-statement align-content-center text-center p-3">' + isiSoal.items[0].reading + '</div>' +
            '</div>' +
            '<div class="column ground-column col-4">' +
                '<div class="ground-table text-center mb-3">GROUND</div>' +
                '<div class="ground-column-content">' + groundRows + '</div>' +
            '</div>' +
        '</div>';
}

function renderIdealAnalysis(isiSoal, noSoal) {
    var opsiMeta = (isiSoal.items[0] || {}).opsi || {};
    var options = [];

    if (Array.isArray(opsiMeta.ideal_options) && opsiMeta.ideal_options.length > 0) {
        options = opsiMeta.ideal_options.map(function(opt) {
            var sourceType = opt.sourceType || '';
            return {
                text: opt.text || '',
                sourceType: sourceType,
                is_correct: opt.is_correct || 0,
                warrant_id: sourceType === 'warrant' ? opt.id : null,
                ground_id: sourceType === 'ground' ? opt.id : null,
                claim_id: sourceType === 'claim' ? opt.id : null,
                opt_id: opt.id,
                warrantCount: opt.warrantCount || 0,
                warrantEmailCount: opt.warrantEmailCount || 0,
                warrantMyCount: opt.warrantMyCount || 0,
                warrantOtherCount: opt.warrantOtherCount || 0,
                warrantAvg: opt.warrantAvg || 0,
                groundCount: opt.groundCount || 0,
                groundEmailCount: opt.groundEmailCount || 0,
                groundMyCount: opt.groundMyCount || 0,
                groundOtherCount: opt.groundOtherCount || 0,
                groundAvg: opt.groundAvg || 0,
                claimCount: opt.claimCount || 0,
                claimEmailCount: opt.claimEmailCount || 0,
                claimMyCount: opt.claimMyCount || 0,
                claimOtherCount: opt.claimOtherCount || 0,
                claimAvg: opt.claimAvg || 0
            };
        });
    } else {
        isiSoal.items.forEach(function(item) {
            if ((item.opsi.warrant || '').toString().trim() !== '') {
                options.push({
                    text: item.opsi.warrant,
                    sourceType: 'warrant',
                    is_correct: item.opsi.isKunciWarrant || 0,
                    warrant_id: item.opsi.warrant_id,
                    opt_id: item.opsi.id,
                    warrantCount: item.opsi.warrantCount,
                    warrantEmailCount: item.opsi.warrantEmailCount,
                    warrantMyCount: item.opsi.warrantMyCount,
                    warrantOtherCount: item.opsi.warrantOtherCount,
                    warrantAvg: item.opsi.warrantAvg,
                    groundCount: 0,
                    groundEmailCount: 0,
                    groundMyCount: 0,
                    groundOtherCount: 0,
                    groundAvg: 0,
                    claimCount: 0,
                    claimEmailCount: 0,
                    claimMyCount: 0,
                    claimOtherCount: 0,
                    claimAvg: 0
                });
            }

            if ((item.opsi.ground || '').toString().trim() !== '') {
                options.push({
                    text: item.opsi.ground,
                    sourceType: 'ground',
                    is_correct: item.opsi.isKunciGround || 0,
                    ground_id: item.opsi.ground_id,
                    opt_id: item.opsi.id,
                    warrantCount: 0,
                    warrantEmailCount: 0,
                    warrantMyCount: 0,
                    warrantOtherCount: 0,
                    warrantAvg: 0,
                    groundCount: item.opsi.groundCount,
                    groundEmailCount: item.opsi.groundEmailCount,
                    groundMyCount: item.opsi.groundMyCount,
                    groundOtherCount: item.opsi.groundOtherCount,
                    groundAvg: item.opsi.groundAvg,
                    claimCount: 0,
                    claimEmailCount: 0,
                    claimMyCount: 0,
                    claimOtherCount: 0,
                    claimAvg: 0
                });
            }
        });

        var claimOptions = (isiSoal.items[0].opsi.claim_options || []).map(function(opt) {
            return {
                text: opt.text,
                sourceType: 'claim',
                is_correct: opt.is_correct,
                claim_id: opt.id,
                opt_id: opt.id,
                warrantCount: 0,
                warrantEmailCount: 0,
                warrantMyCount: 0,
                warrantOtherCount: 0,
                warrantAvg: 0,
                groundCount: 0,
                groundEmailCount: 0,
                groundMyCount: 0,
                groundOtherCount: 0,
                groundAvg: 0,
                claimCount: opt.claimCount || 0,
                claimEmailCount: opt.claimEmailCount || 0,
                claimMyCount: opt.claimMyCount || 0,
                claimOtherCount: opt.claimOtherCount || 0,
                claimAvg: opt.claimAvg || 0
            };
        });

        options = options.concat(claimOptions);
    }

    var warrantRows = options.map(function(opt, idx) {
        var isKunci = opt.sourceType === 'warrant' && parseInt(opt.is_correct) === 1;
        var chosenWrong = !isKunci && opt.warrantMyCount > 0;
        var picked = toIntCount(opt.warrantMyCount) > 0;
        var itemClass = (isKunci ? 'highlight-kunci' : '') + (chosenWrong ? ' chosen-by-me-wrong' : '') + (picked ? ' picked-by-me' : '');
        return '<div class="analysis-item warrant-item d-flex gap-2 position-relative mb-2 align-items-center ' + itemClass + '">' +
            '<input type="checkbox" class="warrant-checkbox" name="soals[]" id="warrant_' + opt.opt_id + '_' + idx + '" value="' + opt.opt_id + '">' +
            '<label for="warrant_' + opt.warrant_id + '_' + idx + '" class="analysis-label">' + opt.text + '</label>' +
            '<span class="stat-label warrant-stat-label' + (isKunci ? ' stat-label-kunci' : (chosenWrong ? ' stat-label-chosen-wrong' : '')) + (picked ? ' stat-label-picked-by-me' : '') + '" data-count="' + opt.warrantCount + '" data-students="' + opt.warrantEmailCount + '" data-avg="' + opt.warrantAvg + '" data-kunci="' + (isKunci ? 1 : 0) + '" data-my-count="' + opt.warrantMyCount + '" data-other-count="' + opt.warrantOtherCount + '">' +
                opt.warrantCount + ':' + opt.warrantEmailCount +
            '</span>' +
        '</div>';
    }).join('');

    var claimRows = options.map(function(opt, idx) {
        var isKunci = opt.sourceType === 'claim' && parseInt(opt.is_correct) === 1;
        var chosenWrong = !isKunci && opt.claimMyCount > 0;
        var picked = toIntCount(opt.claimMyCount) > 0;
        var itemClass = (isKunci ? 'highlight-kunci' : '') + (chosenWrong ? ' chosen-by-me-wrong' : '') + (picked ? ' picked-by-me' : '');
        return '<div class="analysis-item claim-item d-flex gap-2 position-relative mb-2 align-items-center ' + itemClass + '">' +
            '<input type="checkbox" class="claim-checkbox" name="soals[]" id="claim_' + opt.opt_id + '_' + idx + '" value="' + opt.opt_id + '">' +
            '<label for="claim_' + opt.claim_id + '_' + idx + '" class="analysis-label">' + opt.text + '</label>' +
            '<span class="stat-label claim-stat-label' + (isKunci ? ' stat-label-kunci' : (chosenWrong ? ' stat-label-chosen-wrong' : '')) + (picked ? ' stat-label-picked-by-me' : '') + '" data-count="' + opt.claimCount + '" data-students="' + opt.claimEmailCount + '" data-avg="' + opt.claimAvg + '" data-kunci="' + (isKunci ? 1 : 0) + '" data-my-count="' + opt.claimMyCount + '" data-other-count="' + opt.claimOtherCount + '">' +
                opt.claimCount + ':' + opt.claimEmailCount +
            '</span>' +
        '</div>';
    }).join('');

    var groundRows = options.map(function(opt, idx) {
        var isKunci = opt.sourceType === 'ground' && parseInt(opt.is_correct) === 1;
        var chosenWrong = !isKunci && opt.groundMyCount > 0;
        var picked = toIntCount(opt.groundMyCount) > 0;
        var itemClass = (isKunci ? 'highlight-kunci' : '') + (chosenWrong ? ' chosen-by-me-wrong' : '') + (picked ? ' picked-by-me' : '');
        return '<div class="analysis-item ground-item d-flex gap-2 position-relative mb-2 align-items-center ' + itemClass + '">' +
            '<span class="stat-label ground-stat-label' + (isKunci ? ' stat-label-kunci' : (chosenWrong ? ' stat-label-chosen-wrong' : '')) + (picked ? ' stat-label-picked-by-me' : '') + '" data-count="' + opt.groundCount + '" data-students="' + opt.groundEmailCount + '" data-avg="' + opt.groundAvg + '" data-kunci="' + (isKunci ? 1 : 0) + '" data-my-count="' + opt.groundMyCount + '" data-other-count="' + opt.groundOtherCount + '">' +
                opt.groundCount + ':' + opt.groundEmailCount +
            '</span>' +
            '<label for="ground_' + opt.ground_id + '_' + idx + '" class="analysis-label">' + opt.text + '</label>' +
            '<input type="checkbox" class="ground-checkbox" name="soals[]" id="ground_' + opt.opt_id + '_' + idx + '" value="' + opt.opt_id + '">' +
        '</div>';
    }).join('');

    return getLegendHtml() +
        '<div class="analysis-reading-wrap text-center mb-2">' + getReadingButtonHtml(noSoal) + '</div>' +
        '<div class="analysis-grid analysis-ideal d-flex row mt-3">' +
            '<div class="column warrant-column col-4">' +
                '<div class="warrant-table text-center mb-3">WARRANT</div>' +
                '<div class="warrant-column-content">' + warrantRows + '</div>' +
            '</div>' +
            '<div class="column middle-column d-flex flex-column col-4">' +
                '<div class="warrant-table text-center mb-3">CLAIM</div>' +
                '<div class="warrant-column-content claim-column-content">' + claimRows + '</div>' +
            '</div>' +
            '<div class="column ground-column col-4">' +
                '<div class="ground-table text-center mb-3">GROUND</div>' +
                '<div class="ground-column-content">' + groundRows + '</div>' +
            '</div>' +
        '</div>';
}

function buka(noSoal) {
    var isiSoal = soals[noSoal];
    var formatType = getFormatType(isiSoal);

    $('#question-title').html(
        window.translations['question'] + ' = ' + (parseInt(noSoal) + 1) +
        ' ' + window.translations['of'] + ' ' + soals.length
    );

    var contentAnalys = renderDefaultAnalysis(isiSoal, noSoal);
    if (formatType === 'normal') {
        contentAnalys = renderNormalAnalysis(isiSoal, noSoal);
    } else if (formatType === 'ideal') {
        contentAnalys = renderIdealAnalysis(isiSoal, noSoal);
    }

    // Mark this question as visited and persist to localStorage
    visitedSoals.add(parseInt(noSoal));
    saveVisitedSoals();

    // Hide content to prevent flash before layout is adjusted
    document.getElementById('contentAnalys').style.visibility = 'hidden';

    $('#contentAnalys').html(contentAnalys);

    soalAktif = noSoal;

    updateHighlights();

    document.querySelectorAll('.warrant-checkbox, .ground-checkbox, .claim-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', updateHighlights);
    });

    var readingBtn = document.getElementById('showReadingMaterial');
    if (readingBtn) {
        readingBtn.addEventListener('click', function() {
            var readingData = this.getAttribute('data-reading');
            showReadingMaterial(readingData);
        });
    }

    // After DOM renders, adjust layout, bind stat tooltips, then reveal
    setTimeout(function() {
        adjustLayout();
        showNavigator();
        updateButtonStates();
        bindStatTooltips();
    }, 50);
}

// ----------------------------------------
// Stat tooltip logic
// ----------------------------------------

function buildTooltipHtml(count, students, isKunci, myCount, otherCount, avg) {
    var countInt = toIntCount(count);
    var studentsInt = toIntCount(students);
    var myCountInt = toIntCount(myCount);
    var otherInt = toIntCount(otherCount);
    var avgStat = toIntCount(avg);

    var totalAttemptsText = window.translations['total attempts'] || 'Total percobaan';
    var uniqueChoosersText = window.translations['unique choosers'] || 'Siswa yang memilih';
    var avgPerChooserText = window.translations['average per chooser'] || 'Rata-rata per pemilih';
    var myPickText = window.translations['your picked option'] || 'Ini termasuk opsi yang Anda pilih.';

    var body = '<strong>' + totalAttemptsText + ' (X):</strong> ' + countInt + '<br>' +
        '<strong>' + uniqueChoosersText + ' (Y):</strong> ' + studentsInt;

    if (countInt === 0 && myCountInt === 0) {
        body += '<div class="stat-tip-empty mt-1">Belum ada siswa yang memilih opsi ini.</div>';
    }

    body += '<br><small class="text-muted">' + avgPerChooserText + ': <b>' + avgStat + ' kali</b></small>';

    if (myCountInt > 0) {
        body += '<div class="stat-tip-my-attempt"><i class="bx bx-user-pin"></i> ' + myPickText + '</div>';
        body += '<div class="stat-tip-my-attempt-meta"><small>Anda memilih opsi ini <b>' + myCountInt + ' kali</b>' +
            (otherInt > 0
                ? ', dan ada <b>' + otherInt + ' siswa lain</b> yang juga memilih opsi ini.'
                : ', dan belum ada siswa lain yang memilih opsi ini.') +
            '</small></div>';
    }

    var kunciNote = (isKunci === '1' || isKunci === 1)
        ? '<div class="stat-tip-kunci"><i class="bx bx-check-circle"></i> Ini adalah jawaban kunci</div>'
        : '';

    return body + kunciNote;
}

function bindStatTooltips() {
    // Create shared tooltip div if absent
    if (!document.getElementById('statTooltip')) {
        var tip = document.createElement('div');
        tip.id        = 'statTooltip';
        tip.className = 'stat-tooltip';
        document.body.appendChild(tip);

        // Register the global dismiss listener only once
        document.addEventListener('click', function() {
            document.getElementById('statTooltip').classList.remove('visible');
        });
    }
    var tooltip = document.getElementById('statTooltip');
    var activeItem = null;

    function setActiveItem(targetEl) {
        if (activeItem) {
            activeItem.classList.remove('is-hovered');
            activeItem = null;
        }

        if (!targetEl) return;

        var item = targetEl.closest('.warrant-item, .ground-item, .claim-item');
        if (item) {
            item.classList.add('is-hovered');
            activeItem = item;
        }
    }

    function resolveStatLabel(targetEl) {
        if (!targetEl) return null;
        if (targetEl.classList && targetEl.classList.contains('stat-label')) {
            return targetEl;
        }

        var item = targetEl.closest('.warrant-item, .ground-item, .claim-item');
        if (!item) return null;
        return item.querySelector('.stat-label');
    }

    function showTip(targetEl) {
        var statEl = resolveStatLabel(targetEl);
        if (!statEl) return;

        var count = statEl.getAttribute('data-count');
        var students = statEl.getAttribute('data-students');
        var kunci = statEl.getAttribute('data-kunci');
        var myCount = statEl.getAttribute('data-my-count');
        var otherCount = statEl.getAttribute('data-other-count');
        var avg = statEl.getAttribute('data-avg');
        tooltip.innerHTML = buildTooltipHtml(count, students, kunci, myCount, otherCount, avg);
        tooltip.classList.add('visible');
        setActiveItem(statEl);
        positionTip(statEl);
    }

    function positionTip(el) {
        var rect    = el.getBoundingClientRect();
        var tipRect = tooltip.getBoundingClientRect();
        var top     = rect.top + window.scrollY - tipRect.height - 8;
        var left    = rect.left + window.scrollX + (rect.width / 2) - (tipRect.width / 2);
        // Keep inside viewport horizontally
        var maxLeft = window.innerWidth - tipRect.width - 8;
        if (left < 8) left = 8;
        if (left > maxLeft) left = maxLeft;
        // Flip below if out of top viewport
        if (top < window.scrollY + 8) top = rect.bottom + window.scrollY + 8;
        tooltip.style.top  = top  + 'px';
        tooltip.style.left = left + 'px';
    }

    function hideTip() {
        tooltip.classList.remove('visible');
        setActiveItem(null);
    }

    var hoverTargets = [];
    document.querySelectorAll('.stat-label').forEach(function(el) {
        hoverTargets.push(el);
    });
    document.querySelectorAll('.warrant-item.picked-by-me label, .ground-item.picked-by-me label, .claim-item.picked-by-me .analysis-label').forEach(function(el) {
        hoverTargets.push(el);
    });

    hoverTargets.forEach(function(el) {
        el.addEventListener('mouseenter', function() { showTip(el); });
        el.addEventListener('mousemove', function() {
            var statEl = resolveStatLabel(el);
            if (statEl && tooltip.classList.contains('visible')) {
                positionTip(statEl);
            }
        });
        el.addEventListener('mouseleave', hideTip);
        el.addEventListener('focus', function() { showTip(el); });
        el.addEventListener('blur', hideTip);
        el.addEventListener('click', function(e) {
            e.stopPropagation();
            if (tooltip.classList.contains('visible')) {
                hideTip();
            } else {
                showTip(el);
            }
        });
        el.addEventListener('touchstart', function() { showTip(el); }, { passive: true });
        el.addEventListener('touchend', hideTip, { passive: true });
        el.addEventListener('touchcancel', hideTip, { passive: true });
    });
}

// ----------------------------------------
// Base: reading material modal
// ----------------------------------------

function showReadingMaterial(bacaanSoalData) {
    var sentenceArray = typeof bacaanSoalData === 'string' ? bacaanSoalData.split('/') : [];
    var buttonsHtml = '';
    sentenceArray.forEach(function(sentence) {
        if (sentence.trim() !== '') {
            buttonsHtml += '<button class="btn sentence-btn" style="margin: 5px;">' + sentence.trim() + '</button><br>';
        }
    });

    Swal.fire({
        title: window.translations['bahan bacaan'],
        html: buttonsHtml,
        showConfirmButton: false,
        showCloseButton: true,
        customClass: {
            title: 'title-alert-custom',
            closeButton: 'close-button-custom',
        },
        didOpen: function() {
            $('.sentence-btn').each(function() {
                $(this).on('click', function() { Swal.close(); });
            });
        },
    });
}

// ----------------------------------------
// Base: highlight connecting lines
// ----------------------------------------

function updateHighlights() {
    function applyStatLabelFilter(container, hasChecked) {
        container.querySelectorAll('.stat-label').forEach(function(label) {
            label.classList.remove('stat-hidden-by-filter');
        });

        if (!hasChecked) {
            return;
        }

        container.querySelectorAll('.warrant-item, .ground-item, .claim-item').forEach(function(item) {
            var checkbox = item.querySelector('input[type="checkbox"]');
            var statLabel = item.querySelector('.stat-label');
            if (!checkbox || !statLabel) {
                return;
            }
            if (!checkbox.checked) {
                statLabel.classList.add('stat-hidden-by-filter');
            }
        });
    }

    var idealGrid = document.querySelector('.analysis-grid.analysis-ideal');
    if (idealGrid) {
        var idealItems = idealGrid.querySelectorAll('.analysis-item');
        var checkedIdeal = idealGrid.querySelectorAll('.warrant-checkbox:checked, .ground-checkbox:checked, .claim-checkbox:checked');

        idealItems.forEach(function(item) {
            item.classList.remove('highlight-after', 'highlight-before');
            item.classList.remove('is-focused', 'is-dimmed');
        });

        if (checkedIdeal.length > 0) {
            idealItems.forEach(function(item) {
                var cb = item.querySelector('input[type="checkbox"]');
                if (cb && cb.checked) {
                    item.classList.add('is-focused');
                } else {
                    item.classList.add('is-dimmed');
                }
            });
        }

        applyStatLabelFilter(idealGrid, checkedIdeal.length > 0);
        return;
    }

    var warrantCheckboxes = document.querySelectorAll('.warrant-checkbox');
    var groundCheckboxes  = document.querySelectorAll('.ground-checkbox');
    var anyChecked = false;

    warrantCheckboxes.forEach(function(checkbox) {
        var warrantItem = checkbox.closest('.warrant-item');
        if (checkbox.checked) {
            warrantItem.classList.add('highlight-after');
            warrantItem.classList.remove('highlight-before');
            anyChecked = true;
        } else {
            warrantItem.classList.remove('highlight-after');
        }
    });

    groundCheckboxes.forEach(function(checkbox) {
        var groundItem = checkbox.closest('.ground-item');
        if (checkbox.checked) {
            groundItem.classList.add('highlight-before');
            groundItem.classList.remove('highlight-after');
            anyChecked = true;
        } else {
            groundItem.classList.remove('highlight-before');
        }
    });

    if (!anyChecked) {
        document.querySelectorAll('.warrant-item').forEach(function(item) { item.classList.add('highlight-after'); });
        document.querySelectorAll('.ground-item').forEach(function(item)  { item.classList.add('highlight-before'); });
    }

    var nonIdealGrid = document.querySelector('.analysis-grid');
    if (nonIdealGrid) {
        applyStatLabelFilter(nonIdealGrid, anyChecked);
    }

    $('.highlight-after').each(function() {
        var dynamicIndex  = $(this).attr('data-index').split(':')[0].trim();
        var dynamicHeight = parseInt(dynamicIndex, 10);
        var lineHeight    = (dynamicHeight > 5 ? dynamicHeight * 2 + 10 : dynamicHeight * 2 + 20) + 'px';
        var dynamicPadding = (dynamicHeight + 7) / 5 + 'px';
        $(this).css('--dynamic-height', dynamicPadding);
        $(this).css('--line-height', lineHeight);
    });

    $('.highlight-before').each(function() {
        var dynamicIndex  = $(this).attr('data-index').split(':')[0].trim();
        var dynamicHeight = parseInt(dynamicIndex, 10);
        var lineHeight    = (dynamicHeight > 5 ? dynamicHeight * 2 + 10 : dynamicHeight * 2 + 20) + 'px';
        var dynamicPadding = (dynamicHeight + 7) / 5 + 'px';
        $(this).css('--dynamic-height', dynamicPadding);
        $(this).css('--line-height', lineHeight);
    });
}

// ----------------------------------------
// Base: translations
// ----------------------------------------

async function initialize(locale) {
    try {
        await fetchTranslation(locale);
        var event = new Event('translationsLoaded');
        document.dispatchEvent(event);
    } catch (error) {
        console.error('Error fetching translations:', error);
    }
}

async function fetchTranslation(locale) {
    try {
        var response = await fetch('/locale/' + locale, {
            method: 'GET',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' },
        });
        if (response.headers.get('content-type')?.includes('application/json')) {
            var data = await response.json();
            window.translations = data;
        } else {
            throw new Error('Invalid JSON response');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// ----------------------------------------
// Participant: redirectToLog disabled
// ----------------------------------------

function redirectToLog(ujianId, opsiId, kelas, session) {
    return false;
}

// ----------------------------------------
// Participant: navigator
// ----------------------------------------

function showNavigator() {
    if (!soals || soals.length === 0) return;

    let htmlNavigator = '<div>';
    soals.forEach(function(soal, index) {
        var classes = [];
        if (index === soalAktif) classes.push('active');
        if (visitedSoals.has(index)) classes.push('bg-answered');
        htmlNavigator += '<a href="#" class="' + classes.join(' ') + '" onclick="bukakan(' + index + '); return false;">' + (index + 1) + '</a>';
    });
    htmlNavigator += '</div>';
    $('#navigatorSoal').html(htmlNavigator);

    var gridColumns = openingSidebar ? 'repeat(4, 1fr)' : 'repeat(1, 1fr)';
    $('#navigatorSoal div').css('grid-template-columns', gridColumns);
}

// Update prev/next/finish button states
function updateButtonStates() {
    if (soalAktif == 0) {
        $('#prevBtn').prop('disabled', true).addClass('disabled');
    } else {
        $('#prevBtn').prop('disabled', false).removeClass('disabled');
    }

    if (soalAktif == (soals.length - 1)) {
        $('#finishBtn').removeClass('d-none').prop('disabled', false).removeClass('disabled');
        $('#nextBtn').prop('disabled', true).addClass('disabled');
    } else {
        $('#finishBtn').addClass('d-none');
        $('#nextBtn').prop('disabled', false).removeClass('disabled');
    }
}

// Adjust row heights (warrant ↔ ground alignment) and claim box height
function adjustLayout() {
    var warrantItems = document.querySelectorAll('.warrant-item');
    var groundItems  = document.querySelectorAll('.ground-item');
    var claimItems   = document.querySelectorAll('.claim-item');
    var mainStatement  = document.querySelector('.main-statement');
    var warrantContent = document.querySelector('.warrant-column-content');
    var groundContent  = document.querySelector('.ground-column-content');

    // Reset heights so we measure natural content height
    warrantItems.forEach(function(el) { el.style.height = ''; });
    groundItems.forEach(function(el)  { el.style.height = ''; });
    claimItems.forEach(function(el)   { el.style.height = ''; });
    if (mainStatement) {
        mainStatement.style.height    = '';
        mainStatement.style.minHeight = '';
    }

    // Match row heights across available columns
    var count = Math.max(warrantItems.length, groundItems.length, claimItems.length);
    for (var i = 0; i < count; i++) {
        var w = warrantItems[i];
        var g = groundItems[i];
        var c = claimItems[i];
        var maxH = Math.max(
            w ? w.offsetHeight : 0,
            g ? g.offsetHeight : 0,
            c ? c.offsetHeight : 0,
            52
        );
        if (w) w.style.height = maxH + 'px';
        if (g) g.style.height = maxH + 'px';
        if (c) c.style.height = maxH + 'px';
    }

    // Set claim box height = total height of warrant/ground content
    var targetH = Math.max(
        warrantContent ? warrantContent.offsetHeight : 0,
        groundContent  ? groundContent.offsetHeight  : 0
    );
    if (targetH > 0 && mainStatement) {
        mainStatement.style.height    = targetH + 'px';
        mainStatement.style.minHeight = targetH + 'px';
    }

    // Reveal content
    document.getElementById('contentAnalys').style.visibility = 'visible';
}

function bukakan(noSoal) {
    buka(noSoal);
}

function prevAnalysis() {
    if (soalAktif > 0) {
        buka(soalAktif - 1);
    }
}

function nextAnalysis() {
    if (soalAktif < (soals.length - 1)) {
        buka(soalAktif + 1);
    }
}

function finishAnalysis() {
    // Check if all questions have been visited
    if (visitedSoals.size < soals.length) {
        var unvisited = [];
        for (var i = 0; i < soals.length; i++) {
            if (!visitedSoals.has(i)) {
                unvisited.push('<b>Soal ' + (i + 1) + '</b>');
            }
        }
        Swal.fire({
            title: 'Belum Semua Soal Dikunjungi',
            html:
                'Anda perlu mengakses atau melihat halaman <b>Student Reflection</b> ' +
                'di seluruh soal yang ada sebelum dapat menyelesaikan ujian.' +
                '<br><br>' +
                'Soal yang belum dikunjungi:<br>' + unvisited.join(', '),
            icon: 'info',
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#6c8ebf',
        });
        return;
    }

    Swal.fire({
        title: window.translations['finish'] || 'Finish',
        text: 'Are you sure you want to finish and exit?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: window.translations['yes'] || 'Yes',
        cancelButtonText: window.translations['cancel'] || 'Cancel',
    }).then(function(result) {
        if (result.isConfirmed) {
            // Clear all local exam data including visited state
            localStorage.removeItem('viatMapConfident');
            localStorage.removeItem('viatMapFeedback');
            localStorage.removeItem('viatMapConnection');
            localStorage.removeItem('viatMapAnalysis');
            clearVisitedSoals();
            // Use the finalRedirect provided by the server (set by selesai()).
            // The exam was already marked done when entering the waiting room,
            // so we simply go to the appropriate post-exam page.
            window.location.href = typeof finalRedirect !== 'undefined'
                ? finalRedirect
                : base_url + 'peserta/ujian';
        }
    });
}
