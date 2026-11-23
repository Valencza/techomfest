$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
});

let soalAktif = 0;
let soalData = [];
let seconds = 0;
let timerInterval = null;
let typingTimer = null;
let isSubmitting = false;
// window.timerBlocked = true;

function initSoalData(soal) {
    if (!soal) {
        console.error('Soal kosong!');
        return;
    }

    soalData = [{
        idSoal: soal?.claim_id || null,
        idBacaan: soal?.id_bacaan || null,
        bacaanText: soal?.soal_bacaan || '',
        summary: ''
    }];
}

function showNavigator() {
    let htmlNavigator = '<div>';

    soalData.forEach((soal, noSoal) => {
        const btnNoActive = (soalAktif === noSoal) ? 'active' : '';
        const classAnswered = (soal.summary && soal.summary.trim() !== '') ? 'bg-green bg-answered' : '';

        const tooltip = (soal.summary && soal.summary.trim() !== '')
            ? 'title="Sudah mengisi summary dari bacaan"'
            : 'title="Belum diisi"';

        htmlNavigator += `
            <a href="#"
               class="navigator-btn ${btnNoActive} ${classAnswered}"
               ${tooltip}
               onclick="return buka(${noSoal});">
               ${noSoal + 1}
            </a>`;
    });

    htmlNavigator += '</div>';
    $("#navigatorSoal").html(htmlNavigator);
}

function ensureTimerElement() {
    if ($('#timer').length === 0) {
        const timerElement = $('<div>', {
            id: 'timer',
            style: 'position:fixed; top: 8px; right: 25px; bottom: 8px; font-size: 1rem; font-weight:500;'
        });
        $('#headerSoal').append(timerElement);
    }
}

function startTimer() {
    if (timerInterval) clearInterval(timerInterval);

    timerInterval = setInterval(() => {
        // if (window.timerBlocked) {
        //     return;
        // }

        seconds++;
        const hours = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const secs = String(seconds % 60).padStart(2, '0');
        $('#timer').text(`${hours}:${minutes}:${secs}`);
    }, 1000);
}

function buka(noSoal) {
    if (!timerInterval) {
        ensureTimerElement();
        $('#timer').text('00:00:00');
        seconds = 0;
        startTimer();
    }

    // console.log('attempted?', isAttempted);
    // console.log('existingSummary:', existingSummary);

    // console.log('[buka]', noSoal);

    const storageKey = `summary_peserta_${idUjianPeserta}`;
    const stored = localStorage.getItem(storageKey);

    if (isAttempted) {
        soalData[0].summary = existingSummary || '';
    } else if (stored) {
        const parsed = JSON.parse(stored);
        soalData[0].summary = parsed.summary || '';
    }
    // $("#bacaanText").html(soalData[0].bacaanText || '');

    const isiSoal = `
        <div class="list-group my-1 d-flex justify-content-center" id="jawabanSoalContainer">
            <label class="justify-content-center">Reading Summary</label>
            <small class="text-muted d-block text-center">Write a short summary in your own words.</small>
        </div>`;
    $("#contentSoal").html(isiSoal);

    const opsiSoal = `
        <div class="list-group" id="opsiSoalContainer">
            <div class="list-group-item border-0 py-0">
                <div class="row">
                    <textarea name="jawaban_summary"
                        id="jawaban_summary"
                        class="form-control mt-2"
                        rows="16"
                        placeholder='${window.translations?.["write the answer"] ?? "Write your summary..."}'
                        oninput="handleInput();"
                        ${isAttempted ? 'disabled' : ''}
                    >${soalData[0].summary}</textarea>

                    <div id="counter_summary" class="textarea-counter">
                        0 words • 0 chars
                    </div>
                </div>
            </div>
        </div>`;
    $("#opsiSoal").html(opsiSoal);

    updateCounter();
    stretchTextArea('jawaban_summary');

    showNavigator();
    if (isAttempted) {
        $("#tombolSelesai").hide();
    } else {
        $("#tombolSelesai").show();
    }
    return false;
}

function handleInput() {
    const value = ($('#jawaban_summary').val() || '');
    soalData[0].summary = value;
    updateCounter();
    stretchTextArea('jawaban_summary');

    localStorage.setItem(
        `summary_peserta_${idUjianPeserta}`,
        JSON.stringify({
            summary: value,
            timer: $('#timer').text()
        })
    );

    if (typingTimer) clearTimeout(typingTimer);
    typingTimer = setTimeout(() => {
        saveLogSummary();
    }, 5000);
}

function saveJawaban() {
    const summary = ($('#jawaban_summary').val() || '').trim();
    const timer = $('#timer').text();

    const idSoal = soalData[0]?.idSoal;
    const idBacaan = soalData[0]?.idBacaan;

    if (!idSoal) {
        return;
    }

    if (!idBacaan) {
        return;
    }

    if (summary === '') {
        return;
    }

    $.ajax({
        type: "POST",
        url: base_url + 'peserta/ujian/saveSummary',
        data: {
            idUjianPeserta: idUjianPeserta,
            idSoal: idSoal,
            idBacaan: idBacaan,
            summary: summary,
            timer: timer
        },
        success: function (res) {
        },
        error: function (xhr) {
        }
    });
}

function saveLogSummary() {
    const summary = ($('#jawaban_summary').val() || '').trim();
    const timer = $('#timer').text();

    const idSoal = soalData[0]?.idSoal;
    const idBacaan = soalData[0]?.idBacaan;

    if (!summary) return;

    $.ajax({
        type: "POST",
        url: base_url + 'peserta/ujian/saveLogSummary',
        data: {
            idUjianPeserta: idUjianPeserta,
            idSoal: idSoal,
            idBacaan: idBacaan,
            summary: summary,
            timer: timer
        },
        success: function (res) {
        },
        error: function (xhr) {
        }
    });
}

function selesai(showConfirm = false) {
    if (isSubmitting) return false;
    isSubmitting = true;

    saveJawaban();

    const stored = localStorage.getItem(`summary_peserta_${idUjianPeserta}`);
    const parsed = stored ? JSON.parse(stored) : null;

    if (!parsed || !parsed.summary || parsed.summary.trim() === '') {
        Swal.fire({
            title: "Incomplete",
            text: `Summary is still empty.`,
            icon: "error",
            confirmButtonText: "OK",
            customClass: {
                popup: 'large-notification',
                title: 'custom-title-alert'
            }
        });
        return false;
    }

    if (showConfirm) {
        Swal.fire({
            title: "Submit Exam?",
            text: "Are you sure you want to submit your summary?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, submit",
            cancelButtonText: "Cancel",
            customClass: {
                popup: 'large-notification',
                title: 'custom-title-alert'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                clearStorageAndRedirect();
            }
        });

        return false;
    }

    clearStorageAndRedirect();
    return false;
}

function clearStorageAndRedirect() {
    localStorage.removeItem(`summary_peserta_${idUjianPeserta}`);
    window.location.href = base_url + 'peserta/ujian/selesai/' + idUjianPeserta;
}

function stretchTextArea(textareaId) {
    const textarea = document.querySelector('textarea#' + textareaId);
    if (!textarea) return;

    textarea.style.height = 'auto';
    textarea.style.height = textarea.scrollHeight + 'px';
    textarea.style.overflow = 'hidden';
}

function updateCounter() {
    const text = $('#jawaban_summary').val() || '';
    const chars = text.length;

    const words = text
        .trim()
        .split(/\s+/)
        .filter(w => w.length > 0).length;

    $('#counter_summary').text(`${words} words • ${chars} chars`);
}

$('#sidebar-toggle').on('click', function () {
    toggleSidebar();
});
