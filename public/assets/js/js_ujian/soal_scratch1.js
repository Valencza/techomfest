// window.timerBlocked = true;

function showNavigator() {
    let htmlNavigator = '<div>';
    let noSoal = 0;
    let checkBefore = true;

    soals.forEach(soal => {
        const savedJawaban = JSON.parse(localStorage.getItem('jawabans_' + soal.claim_id + '_peserta_' + idUjianPeserta) || '[]');
        const allSavedFilled = savedJawaban.every(j => (j.jawaban_peserta && j.jawaban_peserta.trim() !== '')) && savedJawaban.length >= 2;
        const classSudahDijawab = allSavedFilled ? 'bg-answered' : '';
        const btnNoActive = (soalAktif === noSoal) ? 'active' : '';

        if (!checkBefore) return;
        checkBefore = !!classSudahDijawab;
        htmlNavigator += `<a href="#" class="${classSudahDijawab} ${btnNoActive}" onclick="return buka(${noSoal});">${noSoal + 1}</a>`;
        noSoal++;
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

$("#tombolSelesai").hide();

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
        const isComplete = swalCheckAnswerForNext(soalAktif, 2);
        if (!isComplete) return;
    }

    let isiSoal = soals[noSoal].claim;
    let idSoal = soals[noSoal].claim_id;
    let savedJawaban = localStorage.getItem('jawabans_' + soals[noSoal].claim_id + '_peserta_' + idUjianPeserta);
    let savedJawabanArray = savedJawaban ? JSON.parse(savedJawaban) : [];
    let warrant = savedJawabanArray.find(j => j.jenis == 'warrant')?.jawaban_peserta || '';
    let ground = savedJawabanArray.find(j => j.jenis == 'ground')?.jawaban_peserta || '';

    let gambarSoal = '';
    if (soals[noSoal].file_media != null) {
        gambarSoal += '<p><img src="' + soals[noSoal].file_media + '" width="100%"></p>';
    }

    $("#headerSoal").html(`${window.translations["argument sentence"]} ` + (noSoal + 1) + ` ${window.translations["of"]} ` + soals.length);
    $("#contentSoal").html(gambarSoal + isiSoal);

    let opsiSoal = '<div class="list-group" id="opsiSoalContainer">';
    opsiSoal +=
        '<div class="list-group-item border-0 py-0">' +
        '<div class="row">' +
        '<div class="col-5 text-center d-flex flex-column align-items-center">' +
        '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">' +
        '<i class="bx bx-chevron-up" style="margin-left: auto; margin-right: -0.5em;"></i>' +
        '<div class="box-arrow-up" style="margin-left: auto; margin-right: -0.3em;"></div>' +
        '</div>' +
        '<label for="opsi_kiri_' + idSoal + '" class="fw-bold">GROUND</label>' +
        `<textarea type="text" name="opsi_kiri_${noSoal}" id="opsi_kiri_${idSoal}" class="form-control mt-1" onchange="saveJawabanAndLog( ${noSoal}, ${idUjianPeserta}, ${idSoal}, \'kiri\', \'ground\');" rows="3" placeholder="${window.translations['write the answer']}" oninput="stretchTextArea(this.id)">` + ground + `</textarea>` +
        '</div>' +
        '<div class="col-2 text-center">' +
        '<div class="arrow-left" style="height: 100px; display: flex; align-items: center; justify-content: start;">' +
        '<i class="bx bx-chevron-left" style="margin-left: -0.5em"></i>' +
        '<div class="box-arrow-left"></div>' +
        '</div>' +
        '</div>' +
        '<div class="col-5 d-flex flex-column align-items-center mt-3">' +
        '<label for="opsi_kanan_' + idSoal + '" class="fw-bold">WARRANT</label>' +
        `<textarea type="text" name="opsi_kanan_${noSoal}" id="opsi_kanan_${idSoal}" class="form-control mt-2" onchange="saveJawabanAndLog( ${noSoal}, ${idUjianPeserta}, ${idSoal}, \'kanan\', \'warrant\');" rows="3" placeholder="${window.translations['write the answer']}" oninput="stretchTextArea(this.id)">` + warrant + `</textarea>` +
        '</div>' +
        '</div>' +
        '</div>';
    opsiSoal += '</div>';

    $("#opsiSoal").html(opsiSoal);

    soalAktif = noSoal;

    if (soalAktif == (totalSoal - 1)) {
        $("#tombolNext").hide();
        $("#tombolSelesai").show();
    } else {
        $("#tombolNext").show();
        $("#tombolSelesai").hide();
    }

    if (soalAktif == 0) {
        $("#tombolPrev").addClass('disabled');
    } else {
        $("#tombolPrev").removeClass('disabled');
    }

    const textAreas = [
        { condition: warrant, id: "opsi_kanan_" + idSoal },
        { condition: ground, id: "opsi_kiri_" + idSoal }
    ];

    textAreas.forEach(textArea => {
        if (textArea.condition !== '') {
            stretchTextArea(textArea.id);
        }
    });

    showNavigator();
}

function prev() {
    if (soalAktif > 0) {
        saveJawaban();
        soalAktif--;
        buka(soalAktif);
    }
}

function next() {
    if (soalAktif < (totalSoal - 1)) {
        const isComplete = swalCheckAnswerForNext(soalAktif, 2);
        if (!isComplete) return;

        saveJawaban();
        soalAktif++;
        buka(soalAktif);
    }
}

function bukakan(noSoal) {
    // soalAktif = noSoal;
    saveJawaban();
    buka(noSoal);
}

function saveJawabanAndLog(noSoal, idUjianPeserta, idSoal, position, toulminType) {
    saveJawaban(noSoal, idUjianPeserta, idSoal, position);

    const timer = $('#timer').text();
    const answer = $(`#opsi_${position === 'kiri' ? 'kiri' : 'kanan'}_${idSoal}`).val();

    saveLogScratch(timer, answer, toulminType);
}

function saveLogScratch(timer, answer, toulmin) {
    const noSoal = soalAktif;
    const idPeserta = idUjianPeserta;
    const idSoal = soals[noSoal].claim_id;

    const data = {
        noSoal: noSoal + 1,
        idUjianPeserta: idPeserta,
        idSoal: idSoal,
        timer: timer,
        answer: answer || '',
        toulmin: toulmin || '',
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

function saveJawaban() {
    const noSoal = soalAktif;
    const idPeserta = idUjianPeserta;
    const idSoal = soals[noSoal].claim_id;

    // Ambil jawaban yang sudah tersimpan dari localStorage
    let savedJawaban = localStorage.getItem('jawabans_' + idSoal + '_peserta_' + idPeserta);
    let jawabanTerpilih = savedJawaban ? JSON.parse(savedJawaban) : [];

    // Pisahkan jawaban menjadi warrant dan ground
    let warrantDetail = jawabanTerpilih.find(j => j.jenis === 'warrant') || {};
    let groundDetail = jawabanTerpilih.find(j => j.jenis === 'ground') || {};

    const idOpsiKiri = $('#opsi_kiri_' + idSoal).val();
    const idOpsiKanan = $('#opsi_kanan_' + idSoal).val();

    // Menyimpan jawaban sesuai dengan posisi (kiri dan kanan)
    const jawabanKiri = idOpsiKiri ? { idJawaban: groundDetail.idJawaban || null, idSoal: idSoal, jenis: 'ground', jawaban_peserta: idOpsiKiri } : null;
    const jawabanKanan = idOpsiKanan ? { idJawaban: warrantDetail.idJawaban || null, idSoal: idSoal, jenis: 'warrant', jawaban_peserta: idOpsiKanan } : null;

    // Perbarui jawaban di dalam array jawabanTerpilih
    if (jawabanKiri) {
        const existingGroundIndex = jawabanTerpilih.findIndex(j => j.jenis === 'ground');
        if (existingGroundIndex > -1) {
            jawabanTerpilih[existingGroundIndex] = jawabanKiri; // Update jawaban ground
        } else {
            jawabanTerpilih.push(jawabanKiri); // Tambah jawaban ground baru
        }
    }

    if (jawabanKanan) {
        const existingWarrantIndex = jawabanTerpilih.findIndex(j => j.jenis === 'warrant');
        if (existingWarrantIndex > -1) {
            jawabanTerpilih[existingWarrantIndex] = jawabanKanan; // Update jawaban warrant
        } else {
            jawabanTerpilih.push(jawabanKanan); // Tambah jawaban warrant baru
        }
    }

    // Simpan kembali jawaban ke localStorage
    localStorage.setItem('jawabans_' + idSoal + '_peserta_' + idPeserta, JSON.stringify(jawabanTerpilih));

    // Kirim data ke server
    const data = {
        noSoal: noSoal + 1,
        idUjianPeserta: idPeserta,
        idSoal: idSoal,
        jawaban: jawabanTerpilih
    };

    $.ajax({
        type: "POST",
        url: base_url + 'peserta/ujian/saveSatu',
        data: data,
        beforeSend: function () {
            console.log('Menyimpan jawaban...');
        },
        success: function (res) {
            console.log('Response dari server:', res);

            // Update jawaban di local storage berdasarkan hasil dari server
            res.data.forEach(jawaban => {
                const existingJawabanIndex = jawabanTerpilih.findIndex(j => j.jenis === jawaban.posisi);
                if (existingJawabanIndex > -1) {
                    jawabanTerpilih[existingJawabanIndex].jawaban_peserta = jawaban.answer;
                }
            });

            // Simpan kembali jawaban yang diperbarui ke localStorage
            localStorage.setItem('jawabans_' + idSoal + '_peserta_' + idPeserta, JSON.stringify(jawabanTerpilih));

            showNavigator();
        },
        error: function (xhr) {
            console.error('Terjadi kesalahan saat menyimpan:', xhr);
        }
    });
}

function selesai(showConfirm = false) {
    if (showConfirm) {
        const isComplete = swalCheckAnswerForNext(soalAktif, 2);
        if (!isComplete) return;

        if (confirm(`${window.translations["swal conf text"]}?`)) {
            for (let i = 0; i < soals.length; i++) {
                const idSoal = soals[i].claim_id;
                localStorage.removeItem('jawabans_' + idSoal + '_peserta_' + idUjianPeserta);
            }
            window.location.href = base_url + 'peserta/ujian/selesai/' + idUjianPeserta;
        }
    } else {
        for (let i = 0; i < soals.length; i++) {
            const idSoal = soals[i].claim_id;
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
