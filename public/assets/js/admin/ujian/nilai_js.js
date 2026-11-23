document.addEventListener('translationsLoaded', function () {
    var soalAktif = 0;
    let openingSidebar = true;

    $('#titleSidebar').html('Navigator Nilai');
    $('#lineCountdown').insertAfter('#titleSidebar');
    $('#countdown').hide();

    buka(soalAktif);

    const buttonBack = `<div class="text-center mt-3 w-100 d-flex justify-content-center p-2">
                            <a id="back-button" class="btn btn-m">${window.translations['back']}</a>
                        </div>`;
    $('aside#layout-menu').append(buttonBack);

    document.getElementById('back-button').href = `/admin/ujian/peserta/${idUjian}`;

    $('#sidebar-toggle').on('click', function() {
        toggleSidebar();
    });
});

function showNavigator() {
    let htmlNavigator = '<div class="">';
    let noSoal = 0;

    soals.map(function(soal) {
        let classSudahDijawab = '';
        let noSoalActive = "";

        const savedJawaban = localStorage.getItem('nilai_soal_' + soal.claim_id + '_peserta_' + idUjianPeserta);
        const jawabanPeserta = jawabans.find(j => j.idSoal == soal.id);

        if (savedJawaban || (jawabanPeserta && jawabanPeserta.nilai != null)) {
            classSudahDijawab = 'bg-answered';
        }

        if(noSoal == soalAktif){
            noSoalActive = "active";
        }

        htmlNavigator += '<a href="#" class="' + classSudahDijawab + ' ' + noSoalActive + '" onclick="return buka(' + noSoal + ');" style="">' + (noSoal + 1) + '</a>';
        noSoal++;
    });
    htmlNavigator += '</div>';

    $("#navigatorSoal").html(htmlNavigator);
}

function buka(noSoal) {
    let isiJawaban = jawabans.find(j => j.idSoal == soals[noSoal].id && j.jenis == 'claim')?.jawaban_peserta || '';
    let idSoal = soals[noSoal].id;

    $("#headerSoal").html(window.translations['sentence'] + ' ' + (noSoal + 1) + ' ' + window.translations['of'] + ' ' + soals.length);

    let isiSoal = '<div class="list-group my-1 d-flex justify-content-center" id="jawabanSoalContainer">';
    isiSoal += '<label style="display: flex; align-items: center; justify-content: center;" for="soal_claim' + idSoal + '">ARGUMENT</label>';
    isiSoal += '<textarea name="jawaban_soal' + noSoal + '" id="jawaban_soal' + idSoal + '" class="form-control mt-2 overflow-hidden" readonly rows="1">' + (isiJawaban ? isiJawaban : soals[noSoal].claim) + '</textarea>';
    isiSoal += '</div>';
    $("#contentSoal").html(isiSoal);

    let jawabanTerpilih = jawabans.filter(j => j.idSoal == idSoal);

    let warrant = jawabanTerpilih.find(j => j.jenis == 'warrant')?.jawaban_peserta || '';
    let ground = jawabanTerpilih.find(j => j.jenis == 'ground')?.jawaban_peserta || '';

    let opsiSoal = '<div class="list-group" id="opsiSoalContainer">';
    opsiSoal +=
        '<div class="list-group-item border-0 py-0">' +
            '<div class="row">' +
                '<div class="col-5 text-center d-flex flex-column align-items-center">' +
                    '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">' +
                        '<i class="bx bx-chevron-up" style="margin-left: auto; margin-right: -0.5em;"></i>' + // Sesuaikan ukuran font agar pas
                        '<div class="box-arrow-up" style="margin-left: auto; margin-right: -0.3em;"></div>' +
                    '</div>' +
                    '<label for="opsi_kiri_' + idSoal + '">GROUND</label>' +
                    '<textarea type="text" name="opsi_kiri_' + noSoal + '" id="opsi_kiri_' + idSoal +
                            '" class="form-control mt-2" onchange="return saveJawaban(' + noSoal + ', ' + idUjianPeserta + ', ' +
                            idSoal + ', \'kiri\');" readonly>' + ground + '</textarea>' +
                '</div>' +
                '<div class="col-2 text-center">' +
                    '<div class="arrow-left" style="height: 100px; display: flex; align-items: center; justify-content: start;">' +
                        '<i class="bx bx-chevron-left" style="margin-left: -0.5em"></i>' + // Sesuaikan ukuran font agar pas
                        '<div class="box-arrow-left"></div>' +
                    '</div>' +
                '</div>' +
                '<div class="col-5 d-flex flex-column align-items-center mt-3">' +
                    '<label for="opsi_kanan_' + idSoal + '">WARRANT</label>' +
                    '<textarea type="text" name="opsi_kanan_' + noSoal + '" id="opsi_kanan_' + idSoal +
                            '" class="form-control mt-2" onchange="return saveJawaban(' + noSoal + ', ' + idUjianPeserta + ', ' +
                            idSoal + ', \'kanan\');" readonly>' +  warrant + '</textarea>' +
                '</div>' +
            '</div>' +
        '</div>';
    opsiSoal += '</div>';

    let storedNilai = localStorage.getItem('nilai_soal_' + idSoal + '_peserta_' + idUjianPeserta) || '';
    let nilai = jawabans.find(j => j.idSoal == soals[noSoal].id && j.nilai)?.nilai || '';

    let nilaiSoal =
    '<div class="py-2 px-3 d-flex align-items-center justify-content-end gap-4" id="scoreContainer">' +
        `<label for="nilai_soal_' + idSoal + '" class="">${window.translations['nilai']}:</label>` +
        '<input type="number" name="nilai_soal_' + noSoal + '" id="nilai_soal_' + idSoal + '" class="form-control ml-2 text-center" min="0" max="100" oninput="validateNilai(this)" value="' + (storedNilai || nilai) + '">' +
    '</div>';

    $("#opsiSoal").html(opsiSoal + nilaiSoal);
    soalAktif = noSoal;
    if (soalAktif == (soals.length - 1)) {
        $("#tombolNext").hide();
        $("#tombolSelesai").show();
    } else {
        $("#tombolNext").show();
        $("#tombolSelesai").hide();
    }

    if (soalAktif == 0) {
        $("#tombolPrev").addClass('disabled')
    } else {
        $("#tombolPrev").removeClass('disabled')
    }

    const textAreas = [
        { condition: isiJawaban, id: 'jawaban_soal' + idSoal},
        { condition: warrant, id: "opsi_kanan_" + idSoal },
        { condition: ground, id: "opsi_kiri_" + idSoal },
    ];

    textAreas.forEach(textArea => {
        if (textArea.condition !== '') {
            stretchTextArea(textArea.id);
        }
    });

    showNavigator();
}

function validateNilai(input) {
    if (isNaN(input.value) || input.value === "") {
        input.value = '';
        swalShow('Wrong Answer', window.translations.notification['score must be a number'], 'error');
        // alert("Nilai harus berupa angka");
    } else if (input.value < 0) {
        input.value = 0;
        swalShow('Wrong Answer', window.translations.notification['score less than 0'], 'error');
        // alert("Nilai tidak boleh kurang dari 0");
    } else if (input.value > 100) {
        input.value = 100;
        swalShow('Wrong Answer', window.translations.notification['score more than 100'], 'error');
        // alert("Nilai tidak boleh lebih dari 100");
    } else {
        localStorage.setItem(input.id + '_peserta_' + idUjianPeserta, input.value);
    }
}

function prev() {
    if (soalAktif > 0) {
        const input = document.querySelector('input[name="nilai_soal_' + soalAktif + '"]');
        if (input.value === "") {
            input.value = 0;
            swalShow('Wrong Answer', window.translations.notification['score must be a number'], 'error');
        }else {
            saveNilai(soalAktif, function(success) {
                if (success) {
                    soalAktif--;
                    buka(soalAktif);
                    localStorage.setItem(input.id + '_peserta_' + idUjianPeserta, input.value);
                }
            });
        }
        // soalAktif--;
        // buka(soalAktif);
    }
}

function next() {
    if (soalAktif < (soals.length - 1)) {
        const input = document.querySelector('input[name="nilai_soal_' + soalAktif + '"]');
        if (input.value === "") {
            input.value = 0;
            swalShow('Wrong Answer', window.translations.notification['score must be a number'], 'error');
        }else {
            saveNilai(soalAktif, function(success) {
                if (success) {
                    soalAktif++;
                    buka(soalAktif);
                    localStorage.setItem(input.id + '_peserta_' + idUjianPeserta, input.value);
                }
            });
        }
    }
}

function bukakan(noSoal) {
    saveNilai(soalAktif);
    buka(noSoal);
}


function saveNilai(noSoal, callback) {
    let idSoal = soals[noSoal].id;
    let nilai = document.getElementById('nilai_soal_' + idSoal).value;

    const data = {
        noSoal: noSoal + 1,
        idSiswa: idUjianPeserta,
        idUjianPeserta: idUjianPeserta,
        idSoal: idSoal,
        nilai: nilai
    };

    console.log(`Saving nilai ${nilai} for question ${idSoal} of exam participant ${idUjianPeserta}`);

    $.ajax({
        type: "POST",
        url: base_url + 'admin/ujian/peserta/saveNilai',
        data: data,
        beforeSend: function () {
            console.log('Menyimpan nilai...')
        },
        success: function (res) {
            console.log('Response', res);
            callback(true);
        },
        error: function (xhr) {
            const response = JSON.parse(xhr.responseText);
            let textMessage = '';
            Object.keys(response.errors).forEach(key => {
                textMessage += `${response.errors[key]} <br>`
                console.log(key, response.errors[key]);
            });
            swalShow(response.message, textMessage, 'error');
            console.log(xhr);
            callback(false);
        }
    });
}

function selesai(showConfirm=false) {
    const input = document.querySelector('input[name="nilai_soal_' + soalAktif + '"]');
    if (input.value === "") {
        input.value = 0;
        swalShow('Wrong Answer', window.translations.notification['score must be a number'], 'error');
    }else {
        saveNilai(soalAktif, function(success) {
            if (success) {
                if (showConfirm) {
                    Swal.fire({
                        title: `${window.translations['yakin']}?`,
                        text: `${window.translations.notification['action irreversible']}!`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: `${window.translations['yes']}!`,
                        cancelButtonText: `${window.translations['no']}!`,
                    }).then((result) =>{
                        if (result.isConfirmed) {
                            localStorage.clear();
                            window.location.href = base_url+'admin/ujian/peserta/'+idUjian;
                        }
                    });
                } else {
                    localStorage.clear();
                    window.location.href = base_url+'/admin/ujian/peserta/'+idUjian;
                }
            }
        });

        return false;
    }
}

function swalShow(title, message, icon) {
    Swal.fire({
        title: title,
        html: message,
        icon: icon,
        confirmButtonText: 'OK',
        customClass: {
            popup: 'large-notification',
            title: 'custom-title-alert'
        }
    });
}

function stretchTextArea(textareaId) {
    const textarea = document.querySelector('textarea#' + textareaId);
    if(textarea.scrollHeight > textarea.clientHeight) {
        textarea.style.height = 'auto';
        textarea.style.height = textarea.scrollHeight + 'px';
        textarea.style.overflow = 'hidden';
    }
}
