document.addEventListener("translationsLoaded", function () {
    window.addEventListener("pageshow", function (event) {
        var historyTraversal =
            event.persisted ||
            (typeof window.performance != "undefined" &&
                window.performance.navigation.type === 2);

        if (historyTraversal) {
            window.location.reload();
        }
    });

    showNavigator();
    buka(soalAktif);

    $("#titleSidebar").html(window.translations["navigator nilai"]);
    $("#lineCountdown").insertAfter("#titleSidebar");
    $("#countdown").hide();

    const buttonBack = `<div class="text-center mt-3 w-100 d-flex justify-content-center p-2">
                        <a id="back-button" class="btn btn-m">${window.translations["back"]}</a>
                    </div>`;
    $("aside#layout-menu").append(buttonBack);

    document.getElementById(
        "back-button"
    ).href = `/asesor/ujian/peserta/${idUjian}`;

    $("#sidebar-toggle").on("click", function () {
        toggleSidebar();
    });
});

function formatResponse(text) {
    text = (text || "").toString();

    // Hapus bagian <think>...</think>
    text = text.replace(/<think>[\s\S]*?<\/think>/g, "").trim();

    // Format teks dengan Markdown sederhana ke HTML
    text = text
        .replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>") // **Bold** -> <strong>
        .replace(/\*(.*?)\*/g, "<em>$1</em>") // *Italic* -> <em>
        .replace(/\n\n/g, "<br><br>") // New line to <br><br>
        .replace(/^- (.*)$/gm, "<li>$1</li>") // Convert "- " to <li>
        .replace(/<li>(.*?)<\/li>/g, "<ul>$1</ul>"); // Wrap list items in <ul>

    return text;
}


function chat(latihanId) {
    const data = chats.filter((chat) => chat.id_latihan == latihanId);
    const chatContainer = $("#chat-content");
    chatContainer.empty();
    if (data.length == 0) {
        console.log("Tidak ada data chat");
        chatContainer.append(`
            <div style="text-align:center; margin: 20px;">
                <p style="font-size: 1.2em; color: #888;">Tidak ada data chat</p>
                </div>
            `);
    } else if (data.length > 0) {
        data.forEach((chat) => {
            const rawMessage = ((chat.message ?? "") + "").trim();
            const isProactiveOnly = rawMessage === "__PROACTIVE_NUDGE__";
            const message = isProactiveOnly ? "" : rawMessage;
            const response = formatResponse(chat.response);

            if (message !== "") {
                // Tampilkan pesan dari user
                chatContainer.append(`
            <div style="display: flex; justify-content: flex-start; align-items: flex-start; margin: 10px 0;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #5c718d; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">M</div>
                <div style="background: white; padding: 10px; border-radius: 10px; font-size: 1.2em; word-break: break-word; display: inline-block;">
                    ${message}
                </div>
            </div>
        `);
            }

            const responseBubbleStyle = isProactiveOnly
                ? "background: #fff3cd; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 1.2em; margin-right: 10px; border-left: 3px solid #e8a800;"
                : "background: #f0f0f0; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 1.2em; margin-right: 10px;";

            // Tampilkan balasan dari AI di kanan
            chatContainer.append(`
        <div style="display: flex; justify-content: flex-end; align-items: flex-start; margin: 10px 0;">
            <div style="${responseBubbleStyle}">
                ${response}
            </div>
            <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #bbb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white;">
                AI
            </div>
        </div>
    `);
        });
    }
}

function showNavigator() {
    let htmlNavigator = '<div class="">';
    let noSoal = 0;

    jawabans.map(function (jawaban) {
        let classSudahDijawab = "";
        let noSoalActive = "";
        const savedJawaban = localStorage.getItem(
            "nilai_soal_" +
                jawabans[noSoal].idClaims +
                "_peserta_" +
                idUjianPeserta
        );

        if (savedJawaban || jawaban.nilai != null) {
            classSudahDijawab = "bg-answered";
        }

        if (noSoal == soalAktif) {
            noSoalActive = "active";
        }

        htmlNavigator +=
            '<a href="#" class="' +
            classSudahDijawab +
            " " +
            noSoalActive +
            '" onclick="return buka(' +
            noSoal +
            ');">' +
            (noSoal + 1) +
            "</a>";
        noSoal++;
    });

    htmlNavigator += "</div>";

    $("#navigatorSoal").html(htmlNavigator);
}

function buka(noSoal) {
    let totalSoal = jawabans.length;
    let jawabanTerpilih = jawabans[noSoal];
    console.log("Buka soal ke: " + jawabans[noSoal]);

    let idSoal = jawabans[noSoal].idClaims;
    const latihanId = jawabans[noSoal].idLatihan ?? idSoal;
    chat(latihanId);

    $("#headerSoal").html(
        window.translations["sentence"] +
            " " +
            (noSoal + 1) +
            " " +
            window.translations["of"] +
            " " +
            totalSoal
    );

    let isiSoal =
        '<div class="list-group my-1 d-flex justify-content-center" id="jawabanSoalContainer">';
    isiSoal +=
        '<label style="display: flex; align-items: center; justify-content: center;" for="soal_claim' +
        idSoal +
        '">ARGUMENT</label>';
    isiSoal +=
        '<textarea name="jawaban_soal' +
        noSoal +
        '" id="jawaban_soal' +
        idSoal +
        '" class="form-control mt-2" readonly rows="1">' +
        jawabans[noSoal].jawaban_peserta[0].jawaban_peserta +
        "</textarea>";
    isiSoal += "</div>";
    $("#contentSoal").html(isiSoal);

    let opsiSoal =
        '<div class="list-group d-flex justify-content-center" id="opsiSoalContainer">';
    opsiSoal +=
        '<div class="list-group-item border-0 py-0">' +
        '<div class="row">' +
        '<div class="col-5 text-center d-flex flex-column align-items-center">' +
        '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">' +
        '<i class="bx bx-chevron-up" style="margin-left: auto; margin-right: -0.5em;"></i>' + // Sesuaikan ukuran font agar pas
        '<div class="box-arrow-up" style="margin-left: auto; margin-right: -0.3em;"></div>' +
        "</div>" +
        '<label for="opsi_kiri_' +
        idSoal +
        '">GROUND</label>' +
        '<textarea type="text" name="opsi_kiri_' +
        noSoal +
        '" id="opsi_kiri_' +
        idSoal +
        '" class="form-control mt-2" readonly>' +
        jawabans[noSoal].jawaban_peserta[1].jawaban_peserta +
        "</textarea>" +
        "</div>" +
        '<div class="col-2 text-center">' +
        '<div class="arrow-left" style="height: 100px; display: flex; align-items: center; justify-content: start;">' +
        '<i class="bx bx-chevron-left" style="margin-left: -0.5em"></i>' + // Sesuaikan ukuran font agar pas
        '<div class="box-arrow-left"></div>' +
        "</div>" +
        "</div>" +
        '<div class="col-5 d-flex flex-column align-items-center mt-3">' +
        '<label for="opsi_kanan_' +
        idSoal +
        '">WARRANT</label>' +
        '<textarea type="text" name="opsi_kanan_' +
        noSoal +
        '" id="opsi_kanan_' +
        idSoal +
        '" class="form-control mt-2" readonly>' +
        jawabans[noSoal].jawaban_peserta[2].jawaban_peserta +
        "</textarea>" +
        "</div>" +
        "</div>" +
        "</div>";
    opsiSoal += "</div>";

    let storedNilai =
        localStorage.getItem(
            "nilai_soal_" + idSoal + "_peserta_" + idUjianPeserta
        ) || "";

    $("#opsiSoal").html(opsiSoal);
    soalAktif = noSoal;

    if (soalAktif == totalSoal - 1) {
        $("#tombolNext").hide();
        $("#tombolSelesai").show();
    } else {
        $("#tombolNext").show();
        $("#tombolSelesai").hide();
    }

    if (soalAktif == 0) {
        $("#tombolPrev").addClass("disabled");
    } else {
        $("#tombolPrev").removeClass("disabled");
    }

    const textAreas = [
        {
            condition: jawabans[noSoal].jawaban_peserta[0].jawaban_peserta,
            id: "jawaban_soal" + idSoal,
        },
        {
            condition: jawabans[noSoal].jawaban_peserta[1].jawaban_peserta,
            id: "opsi_kanan_" + idSoal,
        },
        {
            condition: jawabans[noSoal].jawaban_peserta[2].jawaban_peserta,
            id: "opsi_kiri_" + idSoal,
        },
    ];

    textAreas.forEach((textArea) => {
        if (textArea.condition !== "") {
            stretchTextArea(textArea.id);
        }
    });
    showNavigator();
}

function validateNilai(input) {
    if (isNaN(input.value) || input.value === "") {
        input.value = "";
        swalShow(
            "Wrong Answer",
            window.translations.notification["score must be a number"],
            "error"
        );
        // alert("Nilai harus berupa angka");
    } else if (input.value < 0) {
        input.value = 0;
        swalShow(
            "Wrong Answer",
            window.translations.notification["score less than 0"],
            "error"
        );
        // alert("Nilai tidak boleh kurang dari 0");
    } else if (input.value > 100) {
        input.value = 100;
        swalShow(
            "Wrong Answer",
            window.translations.notification["score more than 100"],
            "error"
        );
        // alert("Nilai tidak boleh lebih dari 100");
    } else {
        localStorage.setItem(
            input.id + "_peserta_" + idUjianPeserta,
            input.value
        );
    }
}

function prev() {
    soalAktif--;
    buka(soalAktif);
}

function next() {
    let totalSoal = jawabans.length;
    soalAktif++;
    buka(soalAktif);
}

function bukakan(noSoal) {
    saveNilai(soalAktif);
    buka(noSoal);
}

function saveNilai(noSoal, callback) {
    let jawabanTerpilih = jawabans[noSoal];
    let idSoal = jawabanTerpilih.idClaims;
    let nilai = document.getElementById("nilai_soal_" + idSoal).value;

    const data = {
        noSoal: noSoal + 1,
        idUjianPeserta: idUjianPeserta,
        idSoal: idSoal,
        nilai: nilai,
    };
}

function selesai(showConfirm = false) {
    const input = document.querySelector(
        'input[name="nilai_soal_' + jawabans[soalAktif].idClaims + '"]'
    );
    if (input.value === "") {
        input.value = 0;
        swalShow(
            "Wrong Answer",
            window.translations.notification["score must be a number"],
            "error"
        );
    } else {
        saveNilai(soalAktif, function (success) {
            if (success) {
                if (showConfirm) {
                    Swal.fire({
                        title: `${window.translations["yakin"]}?`,
                        text: `${window.translations.notification["action irreversible"]}!`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: `${window.translations["yes"]}!`,
                        cancelButtonText: `${window.translations["no"]}!`,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            localStorage.clear();
                            window.location.href =
                                base_url + "asesor/ujian/peserta/" + idUjian;
                        }
                    });
                } else {
                    localStorage.clear();
                    window.location.href =
                        base_url + "/asesor/ujian/peserta/" + idUjian;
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
        confirmButtonText: "OK",
        customClass: {
            popup: "large-notification",
            title: "custom-title-alert",
        },
    });
}

function stretchTextArea(textareaId) {
    const textarea = document.querySelector("textarea#" + textareaId);
    if (textarea.scrollHeight > textarea.clientHeight) {
        textarea.style.height = "auto";
        textarea.style.height = textarea.scrollHeight + "px";
        textarea.style.overflow = "hidden";
    }
}
