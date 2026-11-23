let soalAktif = 0;

document.addEventListener("DOMContentLoaded", function () {
    renderSessionNavigator();

    if (jawabanSessions && jawabanSessions.length > 0) {
        bukaSession(0);
    } else {
        $("#summaryContent").html(`
            <div class="text-muted text-center">
                There's no summary.
            </div>
        `);
    }

    $('#titleSidebar').html('Session');
    $('#lineCountdown').insertAfter('#titleSidebar');
    $('#countdown').hide();

    const buttonBack = `<div class="text-center mt-3 w-100 d-flex justify-content-center p-2">
                        <a id="back-button" class="btn btn-m">Back</a>
                        </div>`;
    $('aside#layout-menu').append(buttonBack);

    document.getElementById('back-button').href = `/asesor/ujian/peserta/${idUjian}`;

    $('#sidebar-toggle').on('click', function () {
        toggleSidebar();
    });
});

function renderSessionNavigator() {

    if (!jawabanSessions || jawabanSessions.length === 0) {
        $("#navigatorSoal").html(`
            <div class="text-muted d-flex justify-content-center align-items-center"
                style="display:flex; height:100px;">
            No session
            </div>
        `);

        $("#tombolPrev").hide();
        $("#tombolNext").hide();

        return;
    }

    $("#tombolPrev").show();
    $("#tombolNext").show();

    let html = '<div>';

    jawabanSessions.forEach((s, index) => {
        html += `
            <a href="#"
               class="${index === 0 ? 'active' : ''}"
               onclick="return bukaSession(${index});">
                ${s.session}
            </a>
        `;
    });

    html += '</div>';
    $("#navigatorSoal").html(html);
}

function updateNavigationButton() {
    if (soalAktif <= 0) {
        $("#tombolPrev").addClass("disabled");
    } else {
        $("#tombolPrev").removeClass("disabled");
    }

    if (soalAktif >= jawabanSessions.length - 1) {
        $("#tombolNext").addClass("disabled");
    } else {
        $("#tombolNext").removeClass("disabled");
    }
}

function prev() {
    if (soalAktif > 0) {
        bukaSession(soalAktif - 1);
    }
    return false;
}

function next() {
    if (soalAktif < jawabanSessions.length - 1) {
        bukaSession(soalAktif + 1);
    }
    return false;
}

function bukaSession(index) {

    if (!jawabanSessions[index]) return false;

    soalAktif = index;
    const sessionData = jawabanSessions[index];

    $("#navigatorSoal a").removeClass("active");
    $("#navigatorSoal a").eq(index).addClass("active");

    let html = `
        <h5 class="fw-bold mb-3">
            Session ${sessionData.session}
        </h5>
    `;

    if (sessionData.data && sessionData.data.length > 0) {
        sessionData.data.forEach(item => {
            html += `
                <div class="mb-4">
                    <label class="fw-bold">Answer:</label>
                    <div class="form-control mt-2"
                         style="min-height:150px;">
                        ${item.jawaban_peserta ?? '-'}
                    </div>
                </div>`;
        });

        const nilaiDB = Number(sessionData.nilai || 0);
        const isLocked = nilaiDB !== 0;

        html += `
            <div class="mt-3 d-flex justify-content-end align-items-center gap-3">
                <label class="fw-bold">Score:</label>
                <input type="number"
                    class="form-control"
                    style="max-width:120px"
                    min="0" max="100"
                    id="nilai_session_${sessionData.session}"
                    value="${nilaiDB}"
                    ${isLocked ? 'disabled' : ''}
                    oninput="validateNilaiSession(this, ${sessionData.session})">

                ${!isLocked ? `
                    <button class="btn btn-success" onclick="saveManual(${index})">
                        Save
                    </button>
                ` : ``}
            </div>
        `;

        updateNavigationButton();
    } else {
        html += `
            <div class="text-muted text-center">
                No summary available.
            </div>`;
    }

    $("#summaryContent").html(html);
    return false;
}

function validateNilaiSession(input, session) {
    if (isNaN(input.value)) {
        input.value = '';
    } else if (input.value < 0) {
        input.value = 0;
    } else if (input.value > 100) {
        input.value = 100;
    }

    localStorage.setItem(
        `nilai_session_${session}_ujian_${idUjian}`,
        input.value
    );
}

function saveManual(index) {
    saveNilaiSession(index, function (success) {
        if (success) {
            Swal.fire({
                icon: 'success',
                title: 'Saved!',
                text: 'Score saved successfully',
                timer: 1200,
                showConfirmButton: false
            });
            setTimeout(() => {
                location.reload();
            }, 1200);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Failed',
                text: 'Failed to save score'
            });
        }
    });
}

function saveNilaiSession(sessionIndex, callback = () => { }) {
    const sessionData = jawabanSessions[sessionIndex];
    const session = sessionData.session;

    const nilai = document.getElementById(`nilai_session_${session}`)?.value ?? '';

    const data = {
        idUjianPeserta: idUjianPeserta,
        session: session,
        nilai: nilai
    };

    $.ajax({
        type: "POST",
        url: base_url + 'asesor/ujian/peserta/saveNilaiSummary',
        data: data,
        success: function (res) {
            console.log('Saved:', res);
            callback(true);
        },
        error: function (xhr) {
            console.log(xhr);
            callback(false);
        }
    });
}
