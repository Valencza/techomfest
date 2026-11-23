let soalAktif = 0;
let soalData = [{ claim: '', ground: '', warrant: '' }];
// window.timerBlocked = true;

function showNavigator() {
    let htmlNavigator = '<div>';

    soalData.forEach((soal, noSoal) => {
        console.log('checking jawaban', soal, noSoal);
        const btnNoActive = (soalAktif === noSoal) ? 'active' : '';
        const classSudahDijawab = (soal.claim || soal.ground || soal.warrant) ? 'bg-answered' : '';
        const classAnswered = (soal.claim || soal.ground || soal.warrant) ? 'bg-green' : '';

        htmlNavigator += `<a href="#" class="navigator-btn ${btnNoActive} ${classSudahDijawab} ${classAnswered}" onclick="return buka(${noSoal});">${noSoal + 1}</a>`;
    });

    htmlNavigator += '</div>';
    $("#navigatorSoal").html(htmlNavigator);
}

function startTimer() {
    if (timerInterval) {
        clearInterval(timerInterval);
    }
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
    $(function () {
        seconds = 0;
        $('#timer').text('00:00:00');
        startTimer();

        if ($('#timer').length === 0) {
            const timerElement = $('<div>', {
                id: 'timer',
                style: 'position:fixed; top: 8px; right: 20px; font-size: 1rem;'
            });
            $('#headerSoal').append(timerElement);
        } else {
            $('#timer').text('00:00:00');
        }
    });
    if (noSoal > soalAktif) {
        const isComplete = swalCheckAnswerForNextScratch(soalAktif, 2);
        if (!isComplete) return;
    }

    if (!soalData[noSoal]) {
        soalData[noSoal] = {
            claim: '',
            ground: '',
            warrant: ''
        };
    }

    const storageKey = `jawabans_${noSoal}_peserta_${idUjianPeserta}`;
    const storedAnswers = localStorage.getItem(storageKey);

    if (storedAnswers) {
        const parsedAnswers = JSON.parse(storedAnswers);
        parsedAnswers.forEach(answer => {
            if (answer.posisi === 'claim') {
                soalData[noSoal].claim = answer.answer;
            } else if (answer.posisi === 'ground') {
                soalData[noSoal].ground = answer.answer;
            } else if (answer.posisi === 'warrant') {
                soalData[noSoal].warrant = answer.answer;
            }
        });
    }

    let soal = soalData[noSoal];

    $("#headerSoal").html(`${window.translations["sentence"]} ` + (noSoal + 1) + ` ${window.translations["of"]} ` + soalData.length);

    let isiSoal = `
        <div class="list-group my-1 d-flex justify-content-center" id="jawabanSoalContainer">
            <label for="soal_claim${noSoal}" class="justify-content-center">ARGUMENT</label>
            <textarea name="jawaban_soal${noSoal}" id="jawaban_soal${noSoal}" class="form-control mt-2"
                onchange="saveJawabanAndLog(${noSoal}, ${idUjianPeserta}, ${noSoal}, 'claim');"
                oninput="handleInput(${noSoal}, 'claim');"
                rows="1" placeholder='${window.translations["write the answer"]}'>${soal.claim}</textarea>
        </div>`;
    $("#contentSoal").html(isiSoal);

    let opsiSoal = `
        <div class="list-group" id="opsiSoalContainer">
            <div class="list-group-item border-0 py-0">
                <div class="row">
                    <div class="col-5 text-center d-flex flex-column align-items-center">
                        <div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">
                            <i class="bx bx-chevron-up" style="margin-left: auto; margin-right: -0.5em;"></i>
                            <div class="box-arrow-up" style="margin-left: auto; margin-right: -0.3em;"></div>
                        </div>
                        <label for="opsi_kiri_${noSoal}" class="fw-bold">GROUND</label>
                        <textarea name="opsi_kiri_${noSoal}" id="opsi_kiri_${noSoal}" class="form-control mt-2"
                            onchange="saveJawabanAndLog(${noSoal}, ${idUjianPeserta}, ${noSoal}, 'ground');"
                            oninput="handleInput(${noSoal}, 'ground');"
                            rows="3" placeholder='${window.translations["write the answer"]}'>${soal.ground}</textarea>
                    </div>
                    <div class="col-2 text-center">
                        <div class="arrow-left" style="height: 100px; display: flex; align-items: center; justify-content: start;">
                            <i class="bx bx-chevron-left" style="margin-left: -0.5em"></i>
                            <div class="box-arrow-left"></div>
                        </div>
                    </div>
                    <div class="col-5 d-flex flex-column align-items-center mt-3">
                        <label for="opsi_kanan_${noSoal}" class="fw-bold">WARRANT</label>
                        <textarea name="opsi_kanan_${noSoal}" id="opsi_kanan_${noSoal}" class="form-control mt-2"
                            onchange="saveJawabanAndLog(${noSoal}, ${idUjianPeserta}, ${noSoal}, 'warrant');"
                            oninput="handleInput(${noSoal}, 'warrant');"
                            rows="3" placeholder='${window.translations["write the answer"]}'>${soal.warrant}</textarea>
                    </div>
                </div>
            </div>
        </div>`;
    $("#opsiSoal").html(opsiSoal);

    if (soalAktif == (totalSoal - 1)) {
        $("#tombolNext").show();
        $("#tombolSelesai").show();
    } else {
        $("#tombolSelesai").show();
        $("#tombolNext").show();
    }

    if (soalAktif == 0) {
        $("#tombolPrev").addClass('disabled')
    } else {
        $("#tombolPrev").removeClass('disabled');
    }

    stretchTextAreas([`jawaban_soal${noSoal}`, `opsi_kiri_${noSoal}`, `opsi_kanan_${noSoal}`]);
    soalAktif = noSoal;
    showNavigator();
}

function handleInput(noSoal, type) {
    const textareaId = type === 'claim' ? `jawaban_soal${noSoal}` : (type === 'ground' ? `opsi_kiri_${noSoal}` : `opsi_kanan_${noSoal}`);
    const value = $(`#${textareaId}`).val();
    soalData[noSoal][type] = value;

    stretchTextArea(textareaId);
}

function stretchTextAreas(textareaIds) {
    textareaIds.forEach(id => {
        stretchTextArea(id);
    });
}

function next() {
    saveJawaban(soalAktif, idUjianPeserta, soalAktif, 'next');
    soalData[soalAktif] = {
        claim: $('#jawaban_soal' + soalAktif).val(),
        ground: $('#opsi_kiri_' + soalAktif).val(),
        warrant: $('#opsi_kanan_' + soalAktif).val()
    };
    const isComplete = swalCheckAnswerForNextScratch(soalAktif, 2);
    if (!isComplete) return;

    if (soalAktif < soalData.length - 1) {
        soalAktif++;
    } else {
        soalData.push({ claim: '', ground: '', warrant: '' });
        soalAktif = soalData.length - 1;
    }
    buka(soalAktif);
}

function prev() {
    saveJawaban(soalAktif, idUjianPeserta, soalAktif, 'prev');
    const isComplete = swalCheckAnswerForNextScratch(soalAktif, 2);
    if (!isComplete) return;

    if (soalAktif > 0) {
        soalAktif--;
        buka(soalAktif);
    }
}

function saveJawabanAndLog(noSoal, idUjianPeserta, idSoal, posisi) {
    saveJawaban(noSoal, idUjianPeserta, idSoal, posisi);

    const timer = $('#timer').text();
    let answer = '';
    let toulmin = posisi;

    switch (posisi) {
        case 'claim':
            answer = $(`#jawaban_soal${noSoal}`).val();
            break;
        case 'ground':
            answer = $(`#opsi_kiri_${noSoal}`).val();
            break;
        case 'warrant':
            answer = $(`#opsi_kanan_${noSoal}`).val();
            break;
    }

    saveLogScratch(timer, answer, toulmin);
}

function saveLogScratch(timer, answer, toulmin) {
    const noSoal = soalAktif;
    const idPeserta = idUjianPeserta;
    // const idSoal = soalData[noSoal];
    const data = {
        noSoal: noSoal,
        idUjianPeserta: idPeserta,
        // idSoal: idSoal,
        timer: timer,
        answer: answer || '',
        toulmin: toulmin || '',
        scratch: "scratch2"
    };
    $.ajax({
        type: "POST",
        url: base_url + 'peserta/ujian/saveLogScratch',
        data: data,
        beforeSend: function () {
            console.log('menyimpan log...')
        },
        success: function (res) {
            console.log('log response', res);
        },
        error: function (xhr) {
            console.log(xhr);
        }
    });
}

function saveJawaban(noSoal, idUjianPeserta, idSoal, posisi) {
    const jawabanClaim = $('#jawaban_soal' + idSoal).val();
    const idOpsiKiri = $('#opsi_kiri_' + idSoal).val();
    const idOpsiKanan = $('#opsi_kanan_' + idSoal).val();

    const jawabanKiri = idOpsiKiri ? {
        idJawaban: null,
        idSiswa: idSiswa,
        answer: idOpsiKiri,
        posisi: 'ground'
    } : null;
    const jawabanKanan = idOpsiKanan ? {
        idJawaban: null,
        idSiswa: idSiswa,
        answer: idOpsiKanan,
        posisi: 'warrant'
    } : null;

    const jawaban = [{
        idJawaban: null,
        idSiswa: idSiswa,
        answer: jawabanClaim,
        posisi: 'claim'
    }];
    if (jawabanKiri) {
        jawaban.push(jawabanKiri);
    }
    if (jawabanKanan) {
        jawaban.push(jawabanKanan);
    }

    const data = {
        noSoal: noSoal + 1,
        idUjianPeserta: idUjianPeserta,
        idSoal: idSoal,
        jawaban: jawaban,
        scratch: "scratch 2",
    };

    $.ajax({
        type: "POST",
        url: base_url + 'peserta/ujian/saveSatu',
        data: data,
        beforeSend: function () {
            console.log('menyimpan...')
        },
        success: function (res) {
            console.log('response', res);
            res.data.forEach(jawaban => {
                if (jawaban.posisi === 'ground') {
                    $('#opsi_kiri_' + idSoal).val(jawaban.answer);
                } else if (jawaban.posisi === 'warrant') {
                    $('#opsi_kanan_' + idSoal).val(jawaban.answer);
                } else if (jawaban.posisi === 'claim') {
                    $('#jawaban_soal' + idSoal).val(jawaban.answer);
                }
            });

            localStorage.setItem('jawabans_' + noSoal + '_peserta_' + idUjianPeserta, JSON.stringify(jawaban));
            console.log('updated jawabans', jawaban);
        },
        error: function (xhr, ajaxOptions, thrownError) {
            console.log(xhr);
        }
    });
}

function selesai(showConfirm = false) {
    if (showConfirm) {
        soalData[soalAktif] = {
            claim: $('#jawaban_soal' + soalAktif).val(),
            ground: $('#opsi_kiri_' + soalAktif).val(),
            warrant: $('#opsi_kanan_' + soalAktif).val()
        };
        const isComplete = swalCheckAnswerForNextScratch(soalAktif, 3);
        if (!isComplete) return;

        if (confirm(`${window.translations["swal conf text"]}?`)) {
            for (let i = 0; i < soalData.length; i++) {
                const idSoal = i;
                localStorage.removeItem('jawabans_' + idSoal + '_peserta_' + idUjianPeserta);
            }
            window.location.href = base_url + 'peserta/ujian/selesai/' + idUjianPeserta;
        }
    } else {
        for (let i = 0; i < soalData.length; i++) {
            const idSoal = i;
            localStorage.removeItem('jawabans_' + idSoal + '_peserta_' + idUjianPeserta);
        }
        window.location.href = base_url + 'peserta/ujian/selesai/' + idUjianPeserta;
    }

    return false;
}

function stretchTextArea(textareaId) {
    const textarea = document.querySelector('textarea#' + textareaId);
    if (textarea.scrollHeight > textarea.clientHeight) {
        textarea.style.height = 'auto';
        textarea.style.height = textarea.scrollHeight + 'px';
        textarea.style.overflow = 'hidden';
    }
}

$('#sidebar-toggle').on('click', function () {
    toggleSidebar();
});
