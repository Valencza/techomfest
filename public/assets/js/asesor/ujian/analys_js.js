let soals = [];
document.addEventListener('translationsLoaded', function () {
    dataSoals.forEach((dataSoal) => {
        let existingSoal = soals.find(soal => soal.id === dataSoal.opsi.id);

        if (existingSoal) {
            existingSoal.items.push(dataSoal);
        } else {
            soals.push({
                id: dataSoal.opsi.id,
                items: [dataSoal],
            });
        }
    });

    let soalAktif = 0;
    const storedNoSoal = sessionStorage.getItem('noSoal');

    if (storedNoSoal) {
        buka(storedNoSoal);
        sessionStorage.removeItem('noSoal');
    } else {
        buka(soalAktif);
    }
});

function buka(noSoal) {
    const isiSoal = soals[noSoal];
    const dataUjianId = dataUjian.id;
    const claimItem = soals[noSoal].items[0] || {};
    const claimFormatType = (claimItem.opsi && claimItem.opsi.format_type) ? claimItem.opsi.format_type : 'default';
    const isNormalClaim = claimFormatType === 'normal';
    const isIdealClaim = claimFormatType === 'ideal';
    const claimCount = (claimItem.opsi && claimItem.opsi.claimCount) ? claimItem.opsi.claimCount : 0;
    const claimEmailCount = (claimItem.opsi && claimItem.opsi.claimEmailCount) ? claimItem.opsi.claimEmailCount : 0;
    const claimLogKey = (claimItem.opsi && claimItem.opsi.claimLogKey) ? claimItem.opsi.claimLogKey : null;
    $('#question-title').html(window.translations['question'] + " = " + (parseInt(noSoal) + 1) + ' ' + window.translations['of'] + ' ' + soals.length);

    const renderNormalContent = () => {
        const normalOptions = (claimItem.opsi && claimItem.opsi.normal_options) ? claimItem.opsi.normal_options : [];
        const getNormalHighlightClass = (item, columnType) => item.isKunci && item.sourceType === columnType ? 'highlight-kunci' : '';

        return `
        <div class="analysis-grid d-flex row mt-3">
            <div class="column warrant-column col-4">
                <div class="warrant-table text-center mb-3">WARRANT</div>
                <div class="warrant-column-content" style="--item-count: ${Math.max(normalOptions.length, 1)}">
                    ${normalOptions.map((item, i) =>
                        `<div class="warrant-item d-flex gap-2 position-relative mb-2 align-items-center ${getNormalHighlightClass(item, 'warrant')}" data-index="${item.warrantCount || 0} : ${item.warrantEmailCount || 0}">
                            <input type="checkbox" class="warrant-checkbox" name="soals[]" id="warrant_normal_${item.id}_${i}" value="${item.id}">
                            <label for="warrant_normal_${item.id}_${i}" class="p-2 d-flex align-items-center">${item.text || '-'}</label>
                            <a href="#" onclick="redirectToLog(${dataUjianId}, '${item.sourceType}_choice_${item.id}', '${kelas}', '${session}', 'warrant')" class="pseudo-link"></a>
                        </div>`
                    ).join('')}
                </div>
            </div>

            <div class="column middle-column d-flex flex-column col-4">
                <div class="reading-material text-center mb-3">
                    <button type="button" id="showReadingMaterial" class="btn" data-reading="${bacaanSoal[noSoal]}">${window.translations['show reading material']}</button>
                </div>
                <div class="main-statement align-content-center text-center p-3">
                    ${claimItem.reading || ''}
                </div>
            </div>

            <div class="column ground-column col-4">
                <div class="ground-table text-center mb-3">GROUND</div>
                <div class="ground-column-content" style="--item-count: ${Math.max(normalOptions.length, 1)}">
                    ${normalOptions.map((item, i) =>
                        `<div class="ground-item d-flex gap-2 position-relative mb-2 align-items-center ${getNormalHighlightClass(item, 'ground')}" data-index="${item.groundCount || 0} : ${item.groundEmailCount || 0}">
                            <a href="#" onclick="redirectToLog(${dataUjianId}, '${item.sourceType}_choice_${item.id}', '${kelas}', '${session}', 'ground')" class="pseudo-link"></a>
                            <label for="ground_normal_${item.id}_${i}" class="p-2 d-flex align-items-center">${item.text || '-'}</label>
                            <input type="checkbox" class="ground-checkbox" name="soals[]" id="ground_normal_${item.id}_${i}" value="${item.id}">
                        </div>`
                    ).join('')}
                </div>
            </div>
        </div>`;
    };

    const renderIdealContent = () => {
        const idealOptions = (claimItem.opsi && claimItem.opsi.ideal_options) ? claimItem.opsi.ideal_options : [];
        const getIdealHighlightClass = (item, columnType) => item.isKunci && item.sourceType === columnType ? 'highlight-kunci' : '';
        const getCountBadgeClass = (item, columnType) => {
            return (item.isKunci && item.sourceType === columnType)
                ? 'count-badge-correct'
                : 'count-badge-incorrect';
        };

        return `
        <div class="analysis-grid analysis-ideal d-flex row mt-3">
            <div class="column warrant-column col-4">
                <div class="warrant-table text-center mb-3">WARRANT</div>
                <div class="warrant-column-content" style="--item-count: ${Math.max(idealOptions.length, 1)}">
                    ${idealOptions.map((item, i) =>
                        `<div class="warrant-item d-flex gap-2 position-relative mb-2 align-items-center ${getIdealHighlightClass(item, 'warrant')}" data-option-index="${i}">
                            <input type="checkbox" class="warrant-checkbox" name="soals[]" id="warrant_ideal_${item.id}_${i}" value="${item.id}" data-option-index="${i}" onchange="handleIdealCheckboxChange(this, 'warrant')">
                            <label for="warrant_ideal_${item.id}_${i}" class="p-2 d-flex align-items-start justify-content-between gap-3">
                                <span class="analysis-text">${item.label || '-'}</span>
                                <span class="ideal-count ${getCountBadgeClass(item, 'warrant')}">${item.warrantCount || 0}:${item.warrantEmailCount || 0}</span>
                            </label>
                            <a href="#" onclick="redirectToLog(${dataUjianId}, '${item.sourceType}_choice_${item.id}', '${kelas}', '${session}', 'warrant')" class="claim-link"></a>
                        </div>`
                    ).join('')}
                </div>
            </div>

            <div class="column middle-column d-flex flex-column col-4">
                <div class="reading-material text-center mb-3">
                    <button type="button" id="showReadingMaterial" class="btn" data-reading="${bacaanSoal[noSoal]}">${window.translations['show reading material']}</button>
                </div>
                <div class="warrant-table text-center mb-3">CLAIM</div>
                <div class="warrant-column-content" style="--item-count: ${Math.max(idealOptions.length, 1)}">
                    ${idealOptions.map((item, i) =>
                        `<div class="claim-item d-flex gap-2 position-relative mb-2 align-items-center ${getIdealHighlightClass(item, 'claim')}" data-option-id="${item.id}" data-option-index="${i}">
                            <label class="p-2 d-flex align-items-start justify-content-between gap-3">
                                <span class="analysis-text">${item.label || ('Choice ' + (i + 1))}</span>
                                <span class="ideal-count ${getCountBadgeClass(item, 'claim')}">${item.claimCount || 0}:${item.claimEmailCount || 0}</span>
                            </label>
                            <a href="#" onclick="redirectToLog(${dataUjianId}, '${item.sourceType}_choice_${item.id}', '${kelas}', '${session}', 'claim')" class="claim-link"></a>
                        </div>`
                    ).join('')}
                </div>
            </div>

            <div class="column ground-column col-4">
                <div class="ground-table text-center mb-3">GROUND</div>
                <div class="ground-column-content" style="--item-count: ${Math.max(idealOptions.length, 1)}">
                    ${idealOptions.map((item, i) =>
                        `<div class="ground-item d-flex gap-2 position-relative mb-2 align-items-center ${getIdealHighlightClass(item, 'ground')}" data-option-index="${i}">
                            <a href="#" onclick="redirectToLog(${dataUjianId}, '${item.sourceType}_choice_${item.id}', '${kelas}', '${session}', 'ground')" class="claim-link"></a>
                            <label for="ground_ideal_${item.id}_${i}" class="p-2 d-flex align-items-start justify-content-between gap-3">
                                <span class="analysis-text">${item.label || '-'}</span>
                                <span class="ideal-count ${getCountBadgeClass(item, 'ground')}">${item.groundCount || 0}:${item.groundEmailCount || 0}</span>
                            </label>
                            <input type="checkbox" class="ground-checkbox" name="soals[]" id="ground_ideal_${item.id}_${i}" value="${item.id}" data-option-index="${i}" onchange="handleIdealCheckboxChange(this, 'ground')">
                        </div>`
                    ).join('')}
                </div>
            </div>
        </div>`;
    };

    const contentAnalys = isNormalClaim ? renderNormalContent() : (isIdealClaim ? renderIdealContent() : `
        <div class="analysis-grid d-flex row mt-3">
            <!-- WARRANT COLUMN -->
            <div class="column warrant-column col-4">
                <div class="warrant-table text-center mb-3">WARRANT</div>
                <div class="warrant-column-content" style="--item-count: ${isiSoal.items.length}">
                    ${soals[noSoal].items.map((soalItem, i) =>
                        `<div class="warrant-item d-flex gap-2 position-relative mb-2 align-items-center ${soalItem.opsi.isKunci === 1 ? 'highlight-kunci' : ''}" data-index="${soalItem.opsi.warrantCount || 0} : ${soalItem.opsi.warrantEmailCount || 0}">
                            <input type="checkbox" class="warrant-checkbox" name="soals[]" id="warrant_${soalItem.opsi.id}_${i}" value="${soalItem.opsi.id}">
                            <label for="warrant_${soalItem.opsi.warrant_id || 'na'}_${i}" class="p-2 d-flex align-items-center">${soalItem.opsi.warrant || '-'}</label>
                            ${soalItem.opsi.warrant_id ? `<a href="#" onclick="redirectToLog(${dataUjianId}, 'warrant_choice_${soalItem.opsi.warrant_id}', '${kelas}', '${session}')" class="pseudo-link"></a>` : ''}
                        </div>`
                    ).join('')}
                </div>
            </div>

            <!-- READING MATERIAL -->
            <div class="column middle-column d-flex flex-column col-4">
                <div class="reading-material text-center mb-3">
                    <button type="button" id="showReadingMaterial" class="btn" data-reading="${bacaanSoal[noSoal]}">${window.translations['show reading material']}</button>
                </div>
                <div class="main-statement align-content-center text-center p-3 ${isIdealClaim ? 'position-relative' : ''}">
                    ${isIdealClaim && claimLogKey ? `<a href="#" onclick="redirectToLog(${dataUjianId}, 'claim_choice_${claimLogKey}', '${kelas}', '${session}')" style="position:absolute; inset:0; z-index:15;"></a>` : ''}
                    <!-- Menggunakan implode untuk menampilkan array sebagai string -->
                    ${soals[noSoal].items[0].reading}
                    ${isIdealClaim ? `<div class="mt-2 fw-bold" style="color:#ff977d;">${claimCount} : ${claimEmailCount}</div>` : ''}
                </div>
            </div>

            <!-- GROUND COLUMN -->
            <div class="column ground-column col-4">
                <div class="ground-table text-center mb-3">GROUND</div>
                <div class="ground-column-content" style="--item-count: ${isiSoal.items.length}">
                    ${soals[noSoal].items.map((soalItem, i) =>
                        `<div class="ground-item d-flex gap-2 position-relative mb-2 align-items-center ${soalItem.opsi.isKunci === 1 ? 'highlight-kunci' : ''}" data-index="${soalItem.opsi.groundCount || 0} : ${soalItem.opsi.groundEmailCount || 0}">
                            ${soalItem.opsi.ground_id ? `<a href="#" onclick="redirectToLog(${dataUjianId}, 'ground_choice_${soalItem.opsi.ground_id}', '${kelas}', '${session}')" class="pseudo-link"></a>` : ''}
                            <label for="ground_${soalItem.opsi.ground_id || 'na'}_${i}" class="p-2 d-flex align-items-center">${soalItem.opsi.ground || '-'}</label>
                            <input type="checkbox" class="ground-checkbox" name="soals[]" id="ground_${soalItem.opsi.id}_${i}" value="${soalItem.opsi.id}">
                        </div>`
                    ).join('')}
                </div>
            </div>
        </div>
    `);

    $('#contentAnalys').html(contentAnalys);

    soalAktif = noSoal;
    if (soalAktif == 0) {
        $('#prevBtn').addClass('disabled');
    } else {
        $('#prevBtn').removeClass('disabled');
    }

    if (soalAktif == (soals.length - 1)) {
        $('#nextBtn').addClass('disabled');
    } else {
        $('#nextBtn').removeClass('disabled');
    }

    // Update highlights functionality
    updateHighlights();

    bindExclusiveCheckboxes('.warrant-checkbox');
    bindExclusiveCheckboxes('.ground-checkbox');

    const readingButton = document.getElementById('showReadingMaterial');
    if (readingButton) {
        readingButton.onclick = function (event) {
            event.preventDefault();
            event.stopPropagation();
            const readingData = this.getAttribute('data-reading') || '';
            showReadingMaterial(readingData);
        };
    }
}

function showReadingMaterial(bacaanSoal) {
    const sentenceArray = typeof bacaanSoal === 'string' ? bacaanSoal.split('/') : [];

    let buttonsHtml = '';
    sentenceArray.forEach((sentence, index) => {
        if (sentence.trim() !== '') {
            buttonsHtml += `<button class="btn sentence-btn" style="margin: 5px;">${sentence.trim()}</button><br>`;
        }
    });

    Swal.fire({
        title: `${window.translations['bahan bacaan']}`,
        html: buttonsHtml,
        showConfirmButton: false,
        showCloseButton: true,
        customClass: {
            'title': 'title-alert-custom',
            'closeButton': 'close-button-custom'
        },
        didOpen: () => {
            $('.sentence-btn').each(function (i, btn) {
                $(this).on('click', function () {
                    Swal.close();
                });
            });
        }
    });
}

function updateHighlights(noSoal) {
    const warrantCheckboxes = document.querySelectorAll('.warrant-checkbox');
    const groundCheckboxes = document.querySelectorAll('.ground-checkbox');
    const isIdealAnalysis = document.querySelector('.analysis-ideal') !== null;

    let anyChecked = false;

    warrantCheckboxes.forEach(checkbox => {
        const warrantItem = checkbox.closest('.warrant-item');
        if (checkbox.checked) {
            warrantItem.classList.add('highlight-after');
            warrantItem.classList.remove('highlight-before');
            warrantItem.classList.add('ideal-selected');
            anyChecked = true;
        } else {
            warrantItem.classList.remove('highlight-after');
            warrantItem.classList.remove('ideal-selected');
        }
    });

    groundCheckboxes.forEach(checkbox => {
        const groundItem = checkbox.closest('.ground-item');
        if (checkbox.checked) {
            groundItem.classList.add('highlight-before');
            groundItem.classList.remove('highlight-after');
            groundItem.classList.add('ideal-selected');
            anyChecked = true;
        } else {
            groundItem.classList.remove('highlight-before');
            groundItem.classList.remove('ideal-selected');
        }
    });

    if (!anyChecked) {
        document.querySelectorAll('.warrant-item').forEach(item => item.classList.add('highlight-after'));
        document.querySelectorAll('.ground-item').forEach(item => item.classList.add('highlight-before'));
    }

    if (isIdealAnalysis) {
        toggleIdealColumnVisibility('.warrant-item', '.warrant-checkbox');
        toggleIdealColumnVisibility('.ground-item', '.ground-checkbox');
        syncIdealClaimVisibility();
    } else {
        document.querySelectorAll('.warrant-item, .ground-item').forEach(item => item.classList.remove('ideal-hidden'));
    }

    $('.highlight-after').each(function (i, e) {
        const dataIndex = $(this).attr('data-index') || '0:0';
        const dynamicIndex = String(dataIndex).split(':')[0].trim();
        const dynamicHeight = parseInt(dynamicIndex, 10);
        const lineHeight = (dynamicHeight > 5 ? dynamicHeight * 2 + 10 : dynamicHeight * 2 + 20) + 'px';
        const dynamicPadding = (dynamicHeight + 7) / 5 + 'px';

        $(this).css('--dynamic-height', dynamicPadding);
        $(this).css('--line-height', lineHeight);
    });

    $('.highlight-before').each(function (i, e) {
        const dataIndex = $(this).attr('data-index') || '0:0';
        const dynamicIndex = String(dataIndex).split(':')[0].trim();
        const dynamicHeight = parseInt(dynamicIndex, 10);
        const lineHeight = (dynamicHeight > 5 ? dynamicHeight * 2 + 10 : dynamicHeight * 2 + 20) + 'px';
        const dynamicPadding = (dynamicHeight + 7) / 5 + 'px';

        $(this).css('--dynamic-height', dynamicPadding);
        $(this).css('--line-height', lineHeight);
    });
}

function toggleIdealColumnVisibility(itemSelector, checkboxSelector) {
    const checkboxes = Array.from(document.querySelectorAll(checkboxSelector));
    const checkedCheckbox = checkboxes.find(checkbox => checkbox.checked);

    document.querySelectorAll(itemSelector).forEach(item => {
        item.classList.remove('ideal-hidden');
        item.style.visibility = 'visible';
        item.style.pointerEvents = 'auto';
    });

    if (!checkedCheckbox) {
        return;
    }

    const selectedItem = checkedCheckbox.closest(itemSelector);
    document.querySelectorAll(itemSelector).forEach(item => {
        if (item !== selectedItem) {
            item.classList.add('ideal-hidden');
            item.style.visibility = 'hidden';
            item.style.pointerEvents = 'none';
        }
    });
}

function syncIdealClaimVisibility() {
    const claimItems = document.querySelectorAll('.analysis-ideal .claim-item');
    if (!claimItems.length) {
        return;
    }

    const selectedIndexes = new Set();
    document.querySelectorAll('.analysis-ideal .warrant-checkbox:checked, .analysis-ideal .ground-checkbox:checked').forEach(function (checkbox) {
        selectedIndexes.add(String(checkbox.getAttribute('data-option-index') || ''));
    });

    claimItems.forEach(function (item) {
        item.classList.remove('ideal-hidden');
        item.style.visibility = 'visible';
        item.style.pointerEvents = 'auto';
    });

    if (!selectedIndexes.size) {
        return;
    }

    claimItems.forEach(function (item) {
        const optionIndex = String(item.getAttribute('data-option-index') || '');
        if (!selectedIndexes.has(optionIndex)) {
            item.classList.add('ideal-hidden');
            item.style.visibility = 'hidden';
            item.style.pointerEvents = 'none';
        }
    });
}

function handleIdealCheckboxChange(checkbox, columnType) {
    const idealContainer = checkbox.closest('.analysis-ideal') || document;
    const checkboxSelector = columnType === 'warrant' ? '.warrant-checkbox' : '.ground-checkbox';

    if (checkbox.checked) {
        idealContainer.querySelectorAll(checkboxSelector).forEach(function (otherCheckbox) {
            if (otherCheckbox !== checkbox) {
                otherCheckbox.checked = false;
            }
        });
    }

    updateHighlights();
}

function bindExclusiveCheckboxes(selector) {
    document.querySelectorAll(selector).forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (this.closest('.analysis-ideal')) {
                return;
            }

            const container = this.closest('.analysis-grid') || document;

            if (this.checked) {
                container.querySelectorAll(selector).forEach(function (otherCheckbox) {
                    if (otherCheckbox !== checkbox) {
                        otherCheckbox.checked = false;
                    }
                });
            }

            updateHighlights();
        });
    });
}

function next() {
    if (soalAktif < (soals.length - 1)) {
        soalAktif++;
        buka(soalAktif);
    }
}

function prev() {
    if (soalAktif > 0) {
        soalAktif--;
        buka(soalAktif);
    }
}

function redirectToLog(ujianId, opsiId, kelas, session, target = null) {
    sessionStorage.setItem('noSoal', soalAktif);
    const targetQuery = target ? `&target=${target}` : '';
    if (typeof battleExam_page === 'undefined' || !battleExam_page) {
        window.location.href = `/asesor/ujian/soal/log/${ujianId}/${opsiId}?kelas=${kelas}&session=${session}${targetQuery}`;
    } else {
        window.location.href = `/asesor/gamification/battle-exam/soal/log/${ujianId}/${opsiId}?kelas=${kelas}&session=${session}${targetQuery}`;
    }
}

function showAlert(sentence) {
    Swal.fire({
        title: 'Information',
        text: sentence,
        icon: 'info',
        confirmButtonText: 'OK'
    });
}

async function initialize(locale) {
    try {
        await fetchTranslation(locale); // Tunggu hingga fetchTranslation selesai

        const event = new Event('translationsLoaded');
        document.dispatchEvent(event);
    } catch (error) {
        console.error('Error fetching translations:', error);
    }
}

async function fetchTranslation(locale) {

    try {
        let response = await fetch(`/locale/${locale}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        if (response.headers.get('content-type')?.includes('application/json')) {
            let data = await response.json();
            window.translations = data;
        } else {
            throw new Error('Invalid JSON response');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}
