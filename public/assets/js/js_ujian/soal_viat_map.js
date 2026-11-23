// let seconds = 0;
let steps = 0;
let is_confirm = 0;
al_true = false;
let hasil_kategori = null;
let hasil_poin;
let proactive_triggered = false; // guard: proactive message per soal
// window.timerBlocked = true;

if (typeof window !== "undefined") {
    window.currentKategoriInteraksi = null;
}

function triggerProactiveChat(kategoriInteraksi, retryCount = 0) {
    if (typeof window === "undefined") {
        return;
    }

    if (typeof window.sendProactiveMessage === "function") {
        window.sendProactiveMessage(kategoriInteraksi);
        return;
    }

    if (retryCount >= 10) {
        return;
    }

    setTimeout(function () {
        triggerProactiveChat(kategoriInteraksi, retryCount + 1);
    }, 300);
}

// var global
let waktuStruggling = kategori.Struggling.waktu;
let stepGaming = kategori.Gaming.step;
// console.log("waktu struggling: ", waktuStruggling);
// console.log("step gaming: ", stepGaming);

// adaptive?
let opsiAdaptive = opsiAL;
let adaptiveAppliedOptionBySoal = {};
let _adaptivePreserveState = null; // drop-zone state captured before adaptive re-render
let shouldRestoreTimerFromStateOnFirstOpen = true;
const monitoringOverlayId = "viatMapMonitoringOverlay";
const monitoringOverlayStyleId = "viatMapMonitoringOverlayStyle";
let monitoringOverlayPausedTimer = false;

function pauseExamTimerForMonitoring() {
    if (typeof timerInterval === "undefined" || !timerInterval) {
        monitoringOverlayPausedTimer = false;
        return;
    }

    clearInterval(timerInterval);
    timerInterval = null;
    monitoringOverlayPausedTimer = true;
}

function resumeExamTimerAfterMonitoring() {
    if (!monitoringOverlayPausedTimer) {
        return;
    }

    monitoringOverlayPausedTimer = false;
    if (typeof startTimer === "function") {
        startTimer();
    }
}

function ensureMonitoringOverlayStyles() {
    if (document.getElementById(monitoringOverlayStyleId)) {
        return;
    }

    const style = document.createElement("style");
    style.id = monitoringOverlayStyleId;
    style.textContent = [
        ".viat-monitoring-overlay {",
        "  position: fixed;",
        "  inset: 0;",
        "  z-index: 2100;",
        "  background: rgba(0, 0, 0, 0.5);",
        "  display: flex;",
        "  align-items: center;",
        "  justify-content: center;",
        "  padding: 16px;",
        "}",
        ".viat-monitoring-dialog {",
        "  width: min(1200px, 96vw);",
        "  height: min(900px, 92vh);",
        "  background: #fff;",
        "  border-radius: 12px;",
        "  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);",
        "  display: flex;",
        "  flex-direction: column;",
        "  overflow: hidden;",
        "}",
        ".viat-monitoring-header {",
        "  display: flex;",
        "  align-items: center;",
        "  justify-content: space-between;",
        "  padding: 12px 16px;",
        "  border-bottom: 1px solid #e6e6e6;",
        "}",
        ".viat-monitoring-title {",
        "  margin: 0;",
        "  font-size: 1rem;",
        "  font-weight: 600;",
        "}",
        ".viat-monitoring-body {",
        "  position: relative;",
        "  flex: 1;",
        "  background: #f6f8fb;",
        "}",
        ".viat-monitoring-iframe {",
        "  width: 100%;",
        "  height: 100%;",
        "  border: 0;",
        "  background: #fff;",
        "}",
        ".viat-monitoring-loading {",
        "  position: absolute;",
        "  inset: 0;",
        "  display: flex;",
        "  align-items: center;",
        "  justify-content: center;",
        "  color: #606b85;",
        "  font-weight: 500;",
        "}",
        ".viat-monitoring-footer {",
        "  display: flex;",
        "  justify-content: flex-end;",
        "  gap: 8px;",
        "  padding: 12px 16px;",
        "  border-top: 1px solid #e6e6e6;",
        "  background: #fff;",
        "}",
    ].join("\n");

    document.head.appendChild(style);
}

function closeMonitoringOverlay(resumeTimer = true) {
    const overlay = document.getElementById(monitoringOverlayId);
    if (!overlay) {
        return;
    }

    const iframe = overlay.querySelector(".viat-monitoring-iframe");
    if (iframe) {
        iframe.src = "about:blank";
        iframe.classList.add("d-none");
    }

    const loading = overlay.querySelector(".viat-monitoring-loading");
    if (loading) {
        loading.classList.add("d-none");
    }

    overlay.classList.add("d-none");
    overlay.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";

    if (resumeTimer) {
        resumeExamTimerAfterMonitoring();
    }
}

function ensureMonitoringOverlayElement() {
    ensureMonitoringOverlayStyles();

    let overlay = document.getElementById(monitoringOverlayId);
    if (overlay) {
        return overlay;
    }

    overlay = document.createElement("div");
    overlay.id = monitoringOverlayId;
    overlay.className = "viat-monitoring-overlay d-none";
    overlay.setAttribute("aria-hidden", "true");
    overlay.innerHTML =
        '<div class="viat-monitoring-dialog" role="dialog" aria-modal="true" aria-label="Monitoring">' +
        '  <div class="viat-monitoring-header">' +
        '    <p class="viat-monitoring-title">Student Monitoring</p>' +
        '    <button type="button" class="btn btn-sm btn-outline-secondary viat-monitoring-close">X</button>' +
        "  </div>" +
        '  <div class="viat-monitoring-body">' +
        '    <div class="viat-monitoring-loading">Loading monitoring...</div>' +
        '    <iframe class="viat-monitoring-iframe d-none" title="Viat Map Monitoring"></iframe>' +
        "  </div>" +
        '  <div class="viat-monitoring-footer">' +
        '    <button type="button" class="btn btn-outline-secondary viat-monitoring-close">Back</button>' +
        '    <button type="button" class="btn btn-primary viat-monitoring-continue">Continue Exam</button>' +
        "  </div>" +
        "</div>";

    document.body.appendChild(overlay);

    overlay.querySelectorAll(".viat-monitoring-close").forEach(function (button) {
        button.addEventListener("click", function () {
            closeMonitoringOverlay();
        });
    });

    overlay.addEventListener("click", function (event) {
        if (event.target === overlay) {
            closeMonitoringOverlay();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeMonitoringOverlay();
        }
    });

    return overlay;
}

function openMonitoringOverlay(noSoal, options = {}) {
    const parsedNoSoal = parseInt(noSoal, 10);
    if (!Number.isFinite(parsedNoSoal) || parsedNoSoal < 0) {
        return;
    }

    const overlay = ensureMonitoringOverlayElement();
    const iframe = overlay.querySelector(".viat-monitoring-iframe");
    const loading = overlay.querySelector(".viat-monitoring-loading");
    const continueButton = overlay.querySelector(".viat-monitoring-continue");
    const isLastQuestion = parsedNoSoal === totalSoal - 1;

    const continueLabel = isLastQuestion
        ? (window.translations["finish"] || "Finish")
        : (window.translations["continue exam"] || "Continue Exam");
    continueButton.textContent = continueLabel;

    continueButton.onclick = function () {
        closeMonitoringOverlay(false);

        if (isLastQuestion) {
            $("#tombolConfirm").addClass("d-none").hide();
            $("#tombolSelesai").removeClass("d-none").show();
            resumeExamTimerAfterMonitoring();
            return;
        }

        next();
    };

    if (loading) {
        loading.classList.remove("d-none");
    }
    iframe.classList.add("d-none");
    iframe.onload = function () {
        if (loading) {
            loading.classList.add("d-none");
        }
        iframe.classList.remove("d-none");
    };

    const url =
        base_url + "peserta/ujian/monitoring/" +
        idUjianPeserta + "/" + parsedNoSoal + "?embed=1";
    iframe.src = url;

    const titleEl = overlay.querySelector(".viat-monitoring-title");
    if (titleEl) {
        titleEl.textContent = window.translations["student monitoring"] || "Student Monitoring";
    }

    overlay.classList.remove("d-none");
    overlay.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
    pauseExamTimerForMonitoring();
}

function getCurrentSessionNumber(soal) {
    const soalSession = parseInt(soal && soal.session, 10);
    if (Number.isFinite(soalSession) && soalSession > 0) {
        return soalSession;
    }

    const globalSession = parseInt(
        typeof window !== "undefined" ? window.viatMapSession : null,
        10
    );
    if (Number.isFinite(globalSession) && globalSession > 0) {
        return globalSession;
    }

    const firstSoalSession = parseInt(
        Array.isArray(soals) && soals.length > 0 ? soals[0].session : null,
        10
    );

    return Number.isFinite(firstSoalSession) && firstSoalSession > 0
        ? firstSoalSession
        : 0;
}

function getStorageSessionSuffix(soal) {
    return "_peserta_" + idUjianPeserta + "_session_" + getCurrentSessionNumber(soal);
}

function purgePreviousSessionStorageForPeserta() {
    const pesertaToken = "_peserta_" + idUjianPeserta;
    const localPrefixes = ["jawabans_"];
    const sessionPrefixes = ["draft_jawaban_", "adaptive_state_"];

    Object.keys(localStorage).forEach(function (key) {
        const isViatJawaban = localPrefixes.some(function (prefix) {
            return key.indexOf(prefix) === 0;
        });

        if (isViatJawaban && key.includes(pesertaToken)) {
            localStorage.removeItem(key);
        }
    });

    Object.keys(sessionStorage).forEach(function (key) {
        const isSessionViatState = sessionPrefixes.some(function (prefix) {
            return key.indexOf(prefix) === 0;
        });

        if (isSessionViatState && key.includes(pesertaToken)) {
            sessionStorage.removeItem(key);
        }
    });
}

function resetSoalJawabanFromController() {
    if (!Array.isArray(soals)) {
        return;
    }

    soals.forEach(function (soal) {
        soal.jawaban = {
            ground: null,
            warrant: null,
            claim: null,
            confirm: "false",
        };
    });
}

function prepareViatMapSessionState() {
    if (!(typeof window !== "undefined" && window.viatMapFreshSession)) {
        return;
    }

    const currentSession = getCurrentSessionNumber(Array.isArray(soals) && soals.length ? soals[0] : null);
    const cleanupMarkerKey = "viatmap_fresh_cleared_" + idUjianPeserta + "_session_" + currentSession;
    if (sessionStorage.getItem(cleanupMarkerKey) === "1") {
        return;
    }

    purgePreviousSessionStorageForPeserta();
    resetSoalJawabanFromController();

    adaptiveAppliedOptionBySoal = {};
    _adaptivePreserveState = null;
    shouldRestoreTimerFromStateOnFirstOpen = true;
    steps = 0;
    is_confirm = 0;
    hasil_kategori = null;
    hasil_poin = null;

    sessionStorage.setItem(cleanupMarkerKey, "1");
}

if (typeof window !== "undefined") {
    window.prepareViatMapSessionState = prepareViatMapSessionState;
}

function getSoalIndexByIdLatihan(idSoal) {
    return soals.findIndex(function (item) {
        return String(item.id_latihan) === String(idSoal);
    });
}

function getSoalFormatByIdLatihan(idSoal) {
    var idx = getSoalIndexByIdLatihan(idSoal);
    if (idx < 0) {
        return "default";
    }

    return soals[idx].format_type || "default";
}

function isAdaptiveEnabled() {
    return opsiAdaptive == 1 || opsiAdaptive === true || opsiAdaptive === "1";
}

function getAdaptiveRuleForFormat(formatType) {
    if (formatType === "normal") {
        return kategori.Normal;
    }

    if (formatType === "ideal") {
        return kategori.Ideal;
    }

    return null;
}

function shouldReduceAdaptiveOption(formatType, currentSteps, currentTimeSeconds) {
    const rule = getAdaptiveRuleForFormat(formatType);
    if (!rule) {
        return false;
    }

    return currentSteps <= rule.step && currentTimeSeconds <= rule.waktu;
}

function isStrongDefaultRule(kategoriLabel) {
    return kategoriLabel === "Gaming" || kategoriLabel === "Struggling";
}

function getInteractionCategoryByMetrics(currentSteps, currentTimeSeconds) {
    const decision = getDefaultAdaptiveDecision(currentSteps, currentTimeSeconds);
    return decision && decision.hasil_kategori ? decision.hasil_kategori : "Normal";
}

function syncInteractionCategory(triggerProactive = true) {
    const localSteps = parseInt(steps || 0, 10);
    const localTime = parseInt(seconds || 0, 10);
    const nextKategori = getInteractionCategoryByMetrics(localSteps, localTime);

    hasil_kategori = nextKategori;
    if (typeof window !== "undefined") {
        window.currentKategoriInteraksi = nextKategori;
    }

    if (
        triggerProactive &&
        !proactive_triggered &&
        (nextKategori === "Gaming" || nextKategori === "Struggling")
    ) {
        proactive_triggered = true;
        triggerProactiveChat(nextKategori);
    }

    return nextKategori;
}

function getDefaultAdaptiveDecision(currentSteps, currentTimeSeconds) {
    if (currentSteps >= kategori.Gaming.step && currentTimeSeconds <= kategori.Gaming.waktu) {
        return {
            opsi: 4,
            poin: kategori.Gaming.poin,
            hasil_kategori: "Gaming",
        };
    }

    if (currentSteps <= kategori.Struggling.step && currentTimeSeconds > kategori.Struggling.waktu) {
        return {
            opsi: 2,
            poin: kategori.Struggling.poin,
            hasil_kategori: "Struggling",
        };
    }

    return {
        opsi: 3,
        poin: kategori.Normal.poin,
        hasil_kategori: "Normal",
    };
}

function getAdaptiveOptionFromPersistedState(formatType, persistedState) {
    if (!persistedState) {
        return null;
    }

    const persistedLockedJumlahOpsi = parseInt(persistedState.lockedJumlahOpsi, 10);
    const persistedSteps = parseInt(persistedState.steps, 10);
    const persistedSeconds = parseInt(persistedState.seconds, 10);
    const persistedJumlahOpsi = parseInt(persistedState.jumlahOpsi, 10);

    if (Number.isFinite(persistedLockedJumlahOpsi) && persistedLockedJumlahOpsi > 0) {
        return persistedLockedJumlahOpsi;
    }

    if (formatType === "default") {
        if (
            persistedState.hasil_kategori === "Gaming" ||
            (Number.isFinite(persistedJumlahOpsi) && persistedJumlahOpsi === 4)
        ) {
            return 4;
        }

        if (
            persistedState.hasil_kategori === "Struggling" ||
            (Number.isFinite(persistedJumlahOpsi) && persistedJumlahOpsi === 2)
        ) {
            return 2;
        }

        const decision = getDefaultAdaptiveDecision(
            Number.isFinite(persistedSteps) ? persistedSteps : 0,
            Number.isFinite(persistedSeconds) ? persistedSeconds : 0
        );
        return decision.opsi;
    }

    if (formatType === "normal" || formatType === "ideal") {
        // Requirement: normal/ideal always show 5 options (no reduction).
        return 5;
    }

    return Number.isFinite(persistedJumlahOpsi) && persistedJumlahOpsi > 0
        ? persistedJumlahOpsi
        : null;
}

function applyAdaptiveResult(idSoal, jumlahOpsi, poin, kategoriLabel) {
    const activeSoalId = idSoal;
    const adaptiveSoalIndex = getSoalIndexByIdLatihan(activeSoalId);
    let finalJumlahOpsi = parseInt(jumlahOpsi, 10);

    if (adaptiveSoalIndex >= 0) {
        const adaptiveFormatType = soals[adaptiveSoalIndex].format_type || "default";
        if (adaptiveFormatType === "normal" || adaptiveFormatType === "ideal") {
            // Requirement: normal/ideal must always keep 5 options.
            finalJumlahOpsi = 5;
        }
    }

    adaptiveAppliedOptionBySoal[activeSoalId] = finalJumlahOpsi;
    hasil_kategori = kategoriLabel;
    hasil_poin = poin;
    if (typeof window !== "undefined") {
        window.currentKategoriInteraksi = kategoriLabel;
    }

    if (kategoriLabel === "Gaming" && !proactive_triggered) {
        proactive_triggered = true;
        console.log("Proactive gaming triggered from adaptive result", steps, seconds);
        triggerProactiveChat("Gaming");
    }

    if (adaptiveSoalIndex >= 0) {
        const adaptiveFormatType = soals[adaptiveSoalIndex].format_type || "default";
        writeAdaptiveStateBySoal(soals[adaptiveSoalIndex], {
            jumlahOpsi: finalJumlahOpsi,
            lockedJumlahOpsi: finalJumlahOpsi,
            hasil_kategori: kategoriLabel,
            hasil_poin: poin,
            seconds: parseInt(seconds || 0, 10),
            steps: parseInt(steps || 0, 10),
            isReduced:
                (adaptiveFormatType === "normal" || adaptiveFormatType === "ideal") &&
                parseInt(finalJumlahOpsi, 10) < 5,
        });
    }

    $.ajax({
        type: "POST",
        url: "/peserta/ujian/saveViatMap",
        data: {
            idUjianPeserta: idUjianPeserta,
            idSoal: activeSoalId,
            hasil_poin: poin,
            hasil_kategori: kategoriLabel,
        },
        success: function () {
            //     console.log("Poin & kategori berhasil disimpan!");
            // },
            // error: function (xhr, status, error) {
            //     console.error("Error saving ViatMap:", status, error);
        },
        error: function () { },
    });

    const activeSoalIndex = getSoalIndexByIdLatihan(activeSoalId);
    if (activeSoalIndex === soalAktif) {
        // Capture current in-progress drop zone state before re-render so
        // the $(function(){}) restoration block can use it instead of localStorage.
        const sel = getActiveDropSelectors(soalAktif);
        _adaptivePreserveState = {
            ground: { text: $(sel.groundSelector).data("droppedText") || null, id: $(sel.groundSelector).data("draggableId") || null },
            warrant: { text: $(sel.warrantSelector).data("droppedText") || null, id: $(sel.warrantSelector).data("draggableId") || null },
            claim: sel.claimSelector
                ? { text: $(sel.claimSelector).data("droppedText") || null, id: $(sel.claimSelector).data("draggableId") || null }
                : null,
        };
        buka(soalAktif, finalJumlahOpsi, true);
    }
}

// ambil semua data yang dibutuhkan
function getIdUjianPeserta(idSoal) {
    const formatType = getSoalFormatByIdLatihan(idSoal);
    const localSteps = parseInt(steps || 0, 10);
    const localTime = parseInt(seconds || 0, 10);
    const appliedOpsi = adaptiveAppliedOptionBySoal[idSoal];
    const currentSoal = soals[getSoalIndexByIdLatihan(idSoal)];
    const persistedState = currentSoal ? (readAdaptiveStateBySoal(currentSoal) || {}) : {};
    const persistedKategori = persistedState.hasil_kategori || null;
    const persistedOpsi = getAdaptiveOptionFromPersistedState(formatType, persistedState);

    if (!isAdaptiveEnabled()) {
        return;
    }

    // For default format, evaluate adaptivity from current open-cycle interaction only.
    // This avoids counting historical steps when user revisits a question.
    if (formatType === "default") {
        const decision = getDefaultAdaptiveDecision(localSteps, localTime);

        if (persistedKategori && isStrongDefaultRule(persistedKategori) && !isStrongDefaultRule(decision.hasil_kategori)) {
            if (Number.isFinite(persistedOpsi) && appliedOpsi !== persistedOpsi) {
                applyAdaptiveResult(
                    idSoal,
                    persistedOpsi,
                    parseInt(persistedState.hasil_poin, 10) || kategori.Normal.poin,
                    persistedKategori
                );
            }
            return;
        }

        // Untuk soal default, hanya Gaming/Struggling yang mengubah opsi per-soal.
        // Penentuan Normal/Ideal final dilakukan server setelah semua default selesai.
        if (isStrongDefaultRule(decision.hasil_kategori)) {
            if (appliedOpsi !== decision.opsi) {
                applyAdaptiveResult(idSoal, decision.opsi, decision.poin, decision.hasil_kategori);
            }
            return;
        }

        if (
            Number.isFinite(persistedOpsi) &&
            persistedOpsi > 0 &&
            (persistedOpsi === 2 || persistedOpsi === 4) &&
            persistedKategori &&
            isStrongDefaultRule(persistedKategori)
        ) {
            if (appliedOpsi !== persistedOpsi) {
                applyAdaptiveResult(
                    idSoal,
                    persistedOpsi,
                    parseInt(persistedState.hasil_poin, 10) || kategori.Normal.poin,
                    persistedKategori
                );
            }
        }
        return;
    }

    let time = $("#timer").text();
    $.ajax({
        type: "POST",
        url: "/peserta/ujian/getAdaptiveOptions",
        data: {
            idUjianPeserta: idUjianPeserta,
            idSoal: idSoal,
            timer: time,
            steps: localSteps,
            time: localTime,
        },
        success: function (res) {
            // console.log("data res: ", res);
            const jumlahOpsi = res.opsiJawaban ? res.opsiJawaban.opsi : null;
            const hasilKategori = res.opsiJawaban ? res.opsiJawaban.hasil_kategori : null;
            const hasilPoin = res.opsiJawaban ? res.opsiJawaban.poin : null;

            const shouldSkipUpdate =
                appliedOpsi === jumlahOpsi && hasil_kategori === hasilKategori;

            if (!isAdaptiveEnabled() || jumlahOpsi === null || shouldSkipUpdate) {
                return;
            }

            if (formatType === "normal" || formatType === "ideal") {
                if (appliedOpsi !== 5) {
                    applyAdaptiveResult(idSoal, 5, hasilPoin, hasilKategori);
                }
                return;
            }

            // When backend classifies a non-default format as Gaming,
            // update immediately even if opsi remains the same (e.g. both are 4).
            if (
                (formatType === "normal" || formatType === "ideal") &&
                hasilKategori === "Gaming"
            ) {
                applyAdaptiveResult(idSoal, jumlahOpsi, hasilPoin, hasilKategori);
                return;
            }

            // Normal/Ideal use explicit local step+time reduction rule.
            if (
                (formatType === "normal" || formatType === "ideal") &&
                shouldReduceAdaptiveOption(formatType, localSteps, localTime)
            ) {
                requestAdaptiveLearning();

                // Proactive chatbot: trigger gaming message once per soal
                if (!proactive_triggered) {
                    proactive_triggered = true;
                    console.log("Proactive gaming triggered at step", steps);
                    triggerProactiveChat("Gaming");
                }
            }
        },
    });
}

function generatePosition(index, type) {

    const letter = String.fromCharCode(65 + index)

    if (type === "ground") {
        return `${letter}1_ground`
    }

    if (type === "warrant") {
        return `${letter}2_warrant`
    }

    if (type === "claim") {
        return `${letter}3_claim`
    }

}

function showNavigator() {
    let htmlNavigator = "<div>";
    let noSoal = 0;
    let checkBefore = true;

    soals.map(function (soal, index) {
        let classSudahDijawab = "";
        let btnNoActive = "";
        if (soal.jawaban && soal.jawaban.confirm === "true") {
            classSudahDijawab = "bg-answered";
        }

        if (index === soalAktif) {
            btnNoActive = "active";
        }

        htmlNavigator +=
            '<a href="#" class="' +
            classSudahDijawab +
            " " +
            btnNoActive +
            '" style="" onclick="bukakan(' +
            index +
            '); return false;">' +
            (index + 1) +
            "</a>";
    });

    htmlNavigator += "</div>";
    $("#navigatorSoal").html(htmlNavigator);

    const gridColumns = openingSidebar ? "repeat(4, 1fr)" : "repeat(1, 1fr)";
    $("#navigatorSoal div").css("grid-template-columns", gridColumns);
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
        const hours = String(Math.floor(seconds / 3600)).padStart(2, "0");
        const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(
            2,
            "0"
        );
        const secs = String(seconds % 60).padStart(2, "0");
        $("#timer").text(`${hours}:${minutes}:${secs}`);

        if (soals[soalAktif]) {
            const activeSoal = soals[soalAktif];
            const activeFormatType = activeSoal.format_type || "default";
            const persistedAdaptiveState = readAdaptiveStateBySoal(activeSoal) || {};
            const persistedLockedOpsi = parseInt(persistedAdaptiveState.lockedJumlahOpsi, 10);
            const persistedOpsi = parseInt(persistedAdaptiveState.jumlahOpsi, 10);
            const liveOpsi = adaptiveAppliedOptionBySoal[activeSoal.id_latihan];
            const effectiveOpsi = Number.isFinite(persistedLockedOpsi)
                ? persistedLockedOpsi
                : (typeof liveOpsi !== "undefined"
                    ? parseInt(liveOpsi, 10)
                    : (Number.isFinite(persistedOpsi) ? persistedOpsi : NaN));
            writeAdaptiveStateBySoal(activeSoal, {
                seconds: parseInt(seconds || 0, 10),
                steps: parseInt(steps || 0, 10),
                jumlahOpsi: Number.isFinite(effectiveOpsi)
                    ? effectiveOpsi
                    : undefined,
                lockedJumlahOpsi: Number.isFinite(effectiveOpsi)
                    ? effectiveOpsi
                    : undefined,
                isReduced:
                    (activeFormatType === "normal" || activeFormatType === "ideal") &&
                    Number.isFinite(effectiveOpsi) &&
                    effectiveOpsi === 4,
                hasil_kategori: hasil_kategori,
                hasil_poin: hasil_poin,
            });
        }

        // Normal/ideal reduction is disabled by requirement (always 5 options).

        // Keep chat category in sync with the same step+time evaluator.
        syncInteractionCategory(true);
    }, 1000);
}

function requestAdaptiveLearning() {
    let time = $("#timer").text();
    // console.log(`Mengirim request adaptive learning: ${time}, steps: ${steps}`);

    $.ajax({
        type: "POST",
        url: "/peserta/ujian/getAdaptiveOptions",
        data: {
            idUjianPeserta: idUjianPeserta,
            idSoal: soals[soalAktif].id_latihan,
            timer: time,
            steps: parseInt(steps || 0, 10),
            time: parseInt(seconds || 0, 10),
        },
        success: function (res) {
            // console.log("Data adaptive learning diterima:", res);
            // console.log("reqAdaptiveLearning() diakses!");
            // console.log(res);
            let steps = res.steps;
            let time = res.time;
            let jumlahOpsi = res.opsiJawaban.opsi;
            hasil_kategori = res.opsiJawaban.hasil_kategori;
            if (typeof window !== "undefined") {
                window.currentKategoriInteraksi = hasil_kategori;
            }
            hasil_poin = res.opsiJawaban.poin;
            const activeSoalId = soals[soalAktif].id_latihan;
            const hasilKategori = res.opsiJawaban.hasil_kategori;
            const hasilPoin = res.opsiJawaban.poin;
            // console.log("steps: ", steps);
            // console.log("time: ", time);

            // console.log("idUjianPeserta:", idUjianPeserta); // Cek idUjianPeserta
            // console.log("Claim ID:", soals[soalAktif].claim_id); // Cek claim_id dari soal yang aktif
            // console.log("Poin:", res.opsiJawaban.poin); // Cek poin yang diterima
            // console.log("Hasil Kategori:", res.opsiJawaban.hasil_kategori); // Cek kategori hasil (gaming, normal, dll)

            applyAdaptiveResult(activeSoalId, jumlahOpsi, hasilPoin, hasilKategori);
        },
        // error: function (xhr, status, error) {
        //     console.error("Error fetching adaptive options:", status, error);
        // },
        error: function () { },
    });
}

function getActiveDropSelectors(noSoal) {
    const formatType = soals[noSoal].format_type || "default";
    const isAdaptive = opsiAL == 1 || opsiAL == true || opsiAL == "1";
    const idSoal = soals[noSoal].id_latihan;
    const useAdaptiveZones = formatType !== "default";

    return {
        formatType,
        isAdaptive,
        useAdaptiveZones,
        groundSelector: useAdaptiveZones
            ? `#ground_zone_${idSoal}`
            : "#ground_droppable",
        warrantSelector: useAdaptiveZones
            ? `#warrant_zone_${idSoal}`
            : "#warrant_droppable",
        claimSelector:
            formatType === "ideal"
                ? `#claim_zone_${idSoal}`
                : null,
    };
}

function getJawabanStorageKey(soal) {
    const soalKey = [soal.id_latihan || "", soal.claim_id || ""].join("_");
    return "jawabans_" + soalKey + getStorageSessionSuffix(soal);
}

function getSavedJawabanBySoal(soal) {
    return localStorage.getItem(getJawabanStorageKey(soal));
}

function getDraftJawabanStorageKey(soal) {
    const soalKey = [soal.id_latihan || "", soal.claim_id || ""].join("_");
    return "draft_jawaban_" + soalKey + getStorageSessionSuffix(soal);
}

function getDraftJawabanBySoal(soal) {
    return sessionStorage.getItem(getDraftJawabanStorageKey(soal));
}

function clearDraftJawabanBySoal(soal) {
    if (!soal) {
        return;
    }
    sessionStorage.removeItem(getDraftJawabanStorageKey(soal));
}

function saveDraftJawabanByNoSoal(noSoal) {
    const soal = soals[noSoal];
    if (!soal) {
        return;
    }

    const selectors = getActiveDropSelectors(noSoal);
    const groundJawaban = $(selectors.groundSelector).text();
    const warrantJawaban = $(selectors.warrantSelector).text();
    const claimJawaban = selectors.claimSelector
        ? $(selectors.claimSelector).text()
        : null;
    const groundChoiceId = $(selectors.groundSelector).data("draggableId");
    const warrantChoiceId = $(selectors.warrantSelector).data("draggableId");
    const claimChoiceId = selectors.claimSelector
        ? $(selectors.claimSelector).data("draggableId")
        : null;

    const jawabanDraft = [];

    if (groundJawaban && groundJawaban !== "Drop here") {
        jawabanDraft.push({
            posisi: "ground",
            answer: groundJawaban,
            choiceId: groundChoiceId,
        });
    }

    if (warrantJawaban && warrantJawaban !== "Drop here") {
        jawabanDraft.push({
            posisi: "warrant",
            answer: warrantJawaban,
            choiceId: warrantChoiceId,
        });
    }

    if (selectors.claimSelector && claimJawaban && claimJawaban !== "Drop here") {
        jawabanDraft.push({
            posisi: "claim",
            answer: claimJawaban,
            choiceId: claimChoiceId,
        });
    }

    if (jawabanDraft.length > 0) {
        sessionStorage.setItem(
            getDraftJawabanStorageKey(soal),
            JSON.stringify(jawabanDraft)
        );
    } else {
        clearDraftJawabanBySoal(soal);
    }
}

function getAdaptiveStateStorageKey(soal) {
    const soalKey = [soal.id_latihan || "", soal.claim_id || ""].join("_");
    return "adaptive_state_" + soalKey + getStorageSessionSuffix(soal);
}

function readAdaptiveStateBySoal(soal) {
    const rawState = sessionStorage.getItem(getAdaptiveStateStorageKey(soal));
    if (!rawState) {
        return null;
    }

    try {
        return JSON.parse(rawState);
    } catch (e) {
        return null;
    }
}

function writeAdaptiveStateBySoal(soal, patch = {}) {
    const safePatch = {};
    Object.keys(patch).forEach((key) => {
        if (typeof patch[key] !== "undefined") {
            safePatch[key] = patch[key];
        }
    });

    const prevState = readAdaptiveStateBySoal(soal) || {};
    const nextState = Object.assign({}, prevState, safePatch, {
        idSoal: soal.id_latihan,
        formatType: soal.format_type || "default",
        updatedAt: Date.now(),
    });
    sessionStorage.setItem(getAdaptiveStateStorageKey(soal), JSON.stringify(nextState));
}

function clearAdaptiveStateBySoal(soal) {
    if (!soal) {
        return;
    }
    sessionStorage.removeItem(getAdaptiveStateStorageKey(soal));
}

function persistCurrentQuestionState(noSoal) {
    const soal = soals[noSoal];
    if (!soal) {
        return;
    }

    saveDraftJawabanByNoSoal(noSoal);
    const adaptiveEnabled = isAdaptiveEnabled();
    const formatType = soal.format_type || "default";
    const persistedState = readAdaptiveStateBySoal(soal) || {};
    const persistedLockedOpsi = parseInt(persistedState.lockedJumlahOpsi, 10);
    const currentJumlahOpsi = parseInt(adaptiveAppliedOptionBySoal[soal.id_latihan], 10);
    const persistedJumlahOpsi = parseInt(persistedState.jumlahOpsi, 10);
    const effectiveOpsi = !adaptiveEnabled
        ? (formatType === "default" ? 3 : 5)
        : (Number.isFinite(persistedLockedOpsi)
            ? persistedLockedOpsi
            : (Number.isFinite(currentJumlahOpsi)
                ? currentJumlahOpsi
                : (Number.isFinite(persistedJumlahOpsi) ? persistedJumlahOpsi : NaN)));
    writeAdaptiveStateBySoal(soal, {
        seconds: parseInt(seconds || 0, 10),
        steps: parseInt(steps || 0, 10),
        jumlahOpsi: Number.isFinite(effectiveOpsi) ? effectiveOpsi : undefined,
        lockedJumlahOpsi:
            adaptiveEnabled && Number.isFinite(effectiveOpsi)
                ? effectiveOpsi
                : undefined,
        hasil_kategori: hasil_kategori,
        hasil_poin: hasil_poin,
        isReduced:
            adaptiveEnabled &&
            (formatType === "normal" || formatType === "ideal") &&
            effectiveOpsi === 4,
    });
}

function isSoalConfirmed(noSoal) {
    const soal = soals[noSoal];
    return !!(soal && soal.jawaban && soal.jawaban.confirm === "true");
}

function resetUnsubmittedQuestionState(noSoal) {
    const soal = soals[noSoal];
    if (!soal || isSoalConfirmed(noSoal)) {
        return;
    }

    delete adaptiveAppliedOptionBySoal[soal.id_latihan];
    clearDraftJawabanBySoal(soal);
    clearAdaptiveStateBySoal(soal);
    localStorage.setItem(getJawabanStorageKey(soal), JSON.stringify([]));

    soal.jawaban = {
        ground: null,
        warrant: null,
        claim: null,
        confirm: "false",
    };

    // Re-open should start adaptive evaluation from zero interaction state.
    steps = 0;
    is_confirm = 0;
    hasil_kategori = null;
    hasil_poin = null;
    _adaptivePreserveState = null;
}

function persistEmptyJawabanState(noSoal) {
    const soal = soals[noSoal];
    if (!soal) {
        return;
    }

    localStorage.setItem(getJawabanStorageKey(soal), JSON.stringify([]));
    clearDraftJawabanBySoal(soal);
    soal.jawaban = {
        ground: null,
        warrant: null,
        claim: null,
        confirm: "false",
    };
}

function extractChoiceNumericId(choiceId, prefix) {
    if (!choiceId || typeof choiceId !== "string") {
        return null;
    }

    if (!choiceId.startsWith(prefix)) {
        return null;
    }

    const numericId = parseInt(choiceId.slice(prefix.length), 10);
    return Number.isFinite(numericId) ? numericId : null;
}

function isChoiceMarkedCorrect(choice, getTextValue) {
    if (!choice) {
        return false;
    }

    const rawCorrect = choice.is_correct;
    if (rawCorrect === 1 || rawCorrect === "1" || rawCorrect === true) {
        return true;
    }

    const normalizedCorrect = String(rawCorrect || "").trim().toUpperCase();
    if (
        normalizedCorrect === "TRUE" ||
        normalizedCorrect === "BENAR" ||
        normalizedCorrect === "CORRECT"
    ) {
        return true;
    }

    const normalizedFeed = String(choice.feed || "").trim().toUpperCase();
    if (normalizedFeed === "TRUE" || normalizedFeed === "BENAR") {
        return true;
    }

    if (typeof getTextValue === "function") {
        const textValue = String(getTextValue(choice) || "").trim().toLowerCase();
        if (textValue === "benar") {
            return true;
        }
    }

    return false;
}

function ensureAtLeastOneCorrectChoice(choices, getTextValue) {
    if (!Array.isArray(choices) || choices.length === 0) {
        return [];
    }

    const normalizedChoices = choices.map(function (choice) {
        return Object.assign({}, choice);
    });

    const hasCorrect = normalizedChoices.some(function (choice) {
        return isChoiceMarkedCorrect(choice, getTextValue);
    });

    if (hasCorrect) {
        return normalizedChoices;
    }

    let fallbackIndex = normalizedChoices.findIndex(function (choice) {
        const textValue = String(getTextValue ? getTextValue(choice) : "").trim().toLowerCase();
        return textValue === "benar";
    });

    if (fallbackIndex < 0) {
        fallbackIndex = 0;
    }

    normalizedChoices[fallbackIndex].is_correct = 1;
    normalizedChoices[fallbackIndex].feed = "TRUE";

    return normalizedChoices;
}

function getPreferredDefaultChoiceIds(noSoal, skipReset) {
    const soal = soals[noSoal];
    const result = {
        groundId: null,
        warrantId: null,
    };

    const applyFromEntries = function (entries) {
        if (!Array.isArray(entries)) {
            return;
        }

        entries.forEach((entry) => {
            if (!entry || !entry.posisi) {
                return;
            }

            if (entry.posisi === "ground" && !result.groundId) {
                result.groundId = extractChoiceNumericId(entry.choiceId, "ground_choice_");
            }

            if (entry.posisi === "warrant" && !result.warrantId) {
                result.warrantId = extractChoiceNumericId(entry.choiceId, "warrant_choice_");
            }
        });
    };

    if (skipReset && _adaptivePreserveState) {
        result.groundId = extractChoiceNumericId(_adaptivePreserveState.ground ? _adaptivePreserveState.ground.id : null, "ground_choice_");
        result.warrantId = extractChoiceNumericId(_adaptivePreserveState.warrant ? _adaptivePreserveState.warrant.id : null, "warrant_choice_");
        return result;
    }

    const draftJawaban = getDraftJawabanBySoal(soal);
    if (draftJawaban) {
        try {
            applyFromEntries(JSON.parse(draftJawaban));
        } catch (e) {
        }
    }

    const savedJawaban = getSavedJawabanBySoal(soal);
    if ((!result.groundId || !result.warrantId) && savedJawaban) {
        try {
            applyFromEntries(JSON.parse(savedJawaban));
        } catch (e) {
        }
    }

    if (!result.groundId) {
        result.groundId = extractChoiceNumericId(soal.jawaban ? soal.jawaban.ground : null, "ground_choice_");
    }

    if (!result.warrantId) {
        result.warrantId = extractChoiceNumericId(soal.jawaban ? soal.jawaban.warrant : null, "warrant_choice_");
    }

    return result;
}

function getPreferredAdaptiveChoiceIds(noSoal, skipReset) {
    const soal = soals[noSoal];
    const result = {
        groundId: null,
        warrantId: null,
        claimId: null,
    };

    const applyFromEntries = function (entries) {
        if (!Array.isArray(entries)) {
            return;
        }

        entries.forEach((entry) => {
            if (!entry || !entry.posisi) {
                return;
            }

            if (entry.posisi === "ground" && !result.groundId) {
                result.groundId = extractChoiceNumericId(entry.choiceId, "ground_choice_");
            }

            if (entry.posisi === "warrant" && !result.warrantId) {
                result.warrantId = extractChoiceNumericId(entry.choiceId, "warrant_choice_");
            }

            if (entry.posisi === "claim" && !result.claimId) {
                result.claimId = extractChoiceNumericId(entry.choiceId, "claim_choice_");
            }
        });
    };

    if (skipReset && _adaptivePreserveState) {
        result.groundId = extractChoiceNumericId(_adaptivePreserveState.ground ? _adaptivePreserveState.ground.id : null, "ground_choice_");
        result.warrantId = extractChoiceNumericId(_adaptivePreserveState.warrant ? _adaptivePreserveState.warrant.id : null, "warrant_choice_");
        result.claimId = extractChoiceNumericId(_adaptivePreserveState.claim ? _adaptivePreserveState.claim.id : null, "claim_choice_");
        return result;
    }

    const draftJawaban = getDraftJawabanBySoal(soal);
    if (draftJawaban) {
        try {
            applyFromEntries(JSON.parse(draftJawaban));
        } catch (e) {
        }
    }

    const savedJawaban = getSavedJawabanBySoal(soal);
    if ((!result.groundId || !result.warrantId || !result.claimId) && savedJawaban) {
        try {
            applyFromEntries(JSON.parse(savedJawaban));
        } catch (e) {
        }
    }

    if (!result.groundId) {
        result.groundId = extractChoiceNumericId(soal.jawaban ? soal.jawaban.ground : null, "ground_choice_");
    }

    if (!result.warrantId) {
        result.warrantId = extractChoiceNumericId(soal.jawaban ? soal.jawaban.warrant : null, "warrant_choice_");
    }

    if (!result.claimId) {
        result.claimId = extractChoiceNumericId(soal.jawaban ? soal.jawaban.claim : null, "claim_choice_");
    }

    return result;
}

function buildAdaptiveDisplayOptions(allOptions, preferredIdsByType, requiredTypes, jumlahOpsi) {
    const included = [];
    const includedKeys = new Set();

    const getOptionKey = function (option) {
        return `${option.type}_${option.id}`;
    };

    const addOption = function (option) {
        if (!option) {
            return;
        }

        const key = getOptionKey(option);
        if (includedKeys.has(key)) {
            return;
        }

        included.push(option);
        includedKeys.add(key);
    };

    requiredTypes.forEach((type) => {
        const preferredId = preferredIdsByType ? preferredIdsByType[type + "Id"] : null;
        if (!preferredId) {
            return;
        }

        const preferredOption = allOptions.find(
            (option) => option.type === type && String(option.id) === String(preferredId)
        );
        addOption(preferredOption);
    });

    requiredTypes.forEach((type) => {
        const hasCorrect = included.some(
            (option) => option.type === type && option.isCorrect
        );
        if (hasCorrect) {
            return;
        }

        const correctPool = allOptions.filter(
            (option) => option.type === type && option.isCorrect && !includedKeys.has(getOptionKey(option))
        );
        if (correctPool.length > 0) {
            addOption(correctPool[Math.floor(Math.random() * correctPool.length)]);
        }
    });

    const remainingPool = allOptions
        .filter((option) => !includedKeys.has(getOptionKey(option)))
        .sort(() => Math.random() - 0.5);

    remainingPool.forEach((option) => {
        if (included.length < jumlahOpsi) {
            addOption(option);
        }
    });

    return included.slice(0, jumlahOpsi).sort(() => Math.random() - 0.5);
}

function buildDefaultAdaptiveChoices(allChoices, preferredChoiceId, jumlahOpsi, getTextValue) {
    const included = [];
    const includedIds = new Set();
    const safeJumlahOpsi = Math.max(1, parseInt(jumlahOpsi, 10) || 1);

    if (!Array.isArray(allChoices) || allChoices.length === 0) {
        return [];
    }

    const isCorrectChoice = function (choice) {
        return isChoiceMarkedCorrect(choice, getTextValue);
    };

    const pushChoice = function (choice) {
        if (!choice || includedIds.has(choice.id)) {
            return;
        }
        included.push(choice);
        includedIds.add(choice.id);
    };

    const preferredChoice = allChoices.find((choice) => String(choice.id) === String(preferredChoiceId));
    pushChoice(preferredChoice);

    const hasTrueChoice = included.some((choice) => isCorrectChoice(choice));
    if (!hasTrueChoice) {
        const trueChoices = allChoices.filter((choice) => isCorrectChoice(choice) && !includedIds.has(choice.id));
        if (trueChoices.length > 0) {
            pushChoice(trueChoices[Math.floor(Math.random() * trueChoices.length)]);
        }
    }

    const remainingChoices = allChoices
        .filter((choice) => !includedIds.has(choice.id))
        .sort(() => Math.random() - 0.5);

    remainingChoices.forEach((choice) => {
        if (included.length < safeJumlahOpsi) {
            pushChoice(choice);
        }
    });

    const selectedChoices = included.slice(0, safeJumlahOpsi);

    if (!selectedChoices.some((choice) => isCorrectChoice(choice))) {
        const fallbackCorrectChoice = allChoices.find((choice) => isCorrectChoice(choice));

        if (fallbackCorrectChoice) {
            const alreadySelected = selectedChoices.some(
                (choice) => String(choice.id) === String(fallbackCorrectChoice.id)
            );

            if (!alreadySelected) {
                let replaceIndex = selectedChoices.findIndex(
                    (choice) => String(choice.id) !== String(preferredChoiceId)
                );

                if (replaceIndex < 0) {
                    replaceIndex = selectedChoices.length - 1;
                }

                if (replaceIndex >= 0) {
                    selectedChoices[replaceIndex] = fallbackCorrectChoice;
                } else {
                    selectedChoices.push(fallbackCorrectChoice);
                }
            }
        }
    }

    return selectedChoices
        .sort(() => Math.random() - 0.5)
        .map((choice) => Object.assign({}, choice, {
            _displayText: getTextValue(choice),
        }));
}

function isAllSoalConfirmed() {
    return soals.every((soal) => soal.jawaban && soal.jawaban.confirm === "true");
}

function buka(noSoal, jumlahOpsi, skipReset = false) {
    // console.log("parameter: ", soals[noSoal].claim_id);
    const currentSoal = soals[noSoal];
    const restoredAdaptiveState = !skipReset ? readAdaptiveStateBySoal(currentSoal) : null;
    const canRestoreTimer = !skipReset && shouldRestoreTimerFromStateOnFirstOpen;
    const restoredSeconds = canRestoreTimer && restoredAdaptiveState
        ? parseInt(restoredAdaptiveState.seconds, 10)
        : NaN;
    if (!skipReset) {
        // console.log("reset to al_true = false");
        al_true = false;
        hasil_kategori = null;
        if (typeof window !== "undefined") {
            window.currentKategoriInteraksi = null;
        }
    }

    // steps = 0;
    // is_confirm = 0;
    proactive_triggered = false; // reset per soal
    if (!skipReset) {
        steps = 0;
        is_confirm = 0;
    }
    // console.log("jumlah opsi dalam fungsi: ", jumlahOpsi);
    $(function () {
        $(".draggable").each(function () {
            var originalPosition = $(this).position();
            $(this).data("originalPosition", originalPosition);
        });

        $(".draggable").draggable({
            revert: "invalid",
            start: function (event, ui) {
                $(this).data(
                    "originalPosition",
                    $(this).data("originalPosition")
                );
            },
        });

        function handleDrop(event, ui, droppableId) {
            var draggableId = ui.draggable.attr("id");
            var droppedText = $("#" + draggableId).text();
            var explanation = $("#" + draggableId).data("explanation");

            var existingText = $(droppableId).data("droppedText");
            var existingDraggableId = $(droppableId).data("draggableId");
            $(droppableId).addClass("hasAnswered");

            if (existingText && existingDraggableId) {
                $(droppableId).removeClass("rightAnswer");
                $(droppableId).removeClass("wrongAnswer");
                const existingItem = $("#" + existingDraggableId);
                if (existingItem.length) {
                    existingItem.draggable("enable").css("opacity", "100");
                    existingItem.removeClass("d-none");
                    existingItem.animate(
                        {
                            top: 0,
                            left: 0,
                        },
                        "slow"
                    );
                }
            }

            $(droppableId).text(droppedText).data("droppedText", droppedText);
            $(droppableId).data("draggableId", draggableId);

            ui.draggable.draggable("disable").css("opacity", "0.0");
            ui.draggable.addClass("d-none");
            var columnName = "Warrant";
            if (droppableId.includes("ground")) {
                columnName = "Ground";
            } else if (droppableId.includes("claim")) {
                columnName = "Claim";
            }

            const selectors = getActiveDropSelectors(noSoal);
            let groundAnswer = $(selectors.groundSelector).data("draggableId");
            let warrantAnswer = $(selectors.warrantSelector).data("draggableId");

            var groundDraggableId = $(selectors.groundSelector).data(
                "draggableId"
            );
            var warrantDraggableId = $(selectors.warrantSelector).data(
                "draggableId"
            );
            var groundPosition = groundDraggableId
                ? $("#" + groundDraggableId).data("posisi")
                : null;
            var warrantPosition = warrantDraggableId
                ? $("#" + warrantDraggableId).data("posisi")
                : null;

            const currentTime = $("#timer").text();
            // saveLog("ground or warrant", draggableId, droppableId, seconds, null, null, groundAnswer, warrantAnswer);
            saveLog(
                "ground or warrant",
                draggableId,
                droppableId,
                seconds,
                null,
                null,
                groundAnswer,
                warrantAnswer,
                null,
                { groundPosition, warrantPosition }
            );

            var correctGround = soals[noSoal].opsi.grounds.find(
                (choice) => {
                    const choiceGround = choice.ground ? choice.ground.trim() : '';
                    const droppedTextTrim = droppedText ? droppedText.trim() : '';
                    return String(choice.is_correct) === "1" && choiceGround === droppedTextTrim;
                }
            );
            var correctWarrant = soals[noSoal].opsi.warrants.find(
                (choice) => {
                    const choiceWarrant = choice.warrant ? choice.warrant.trim() : '';
                    const droppedTextTrim = droppedText ? droppedText.trim() : '';
                    return String(choice.is_correct) === "1" && choiceWarrant === droppedTextTrim;
                }
            );

            var bacaan = soals[noSoal].soal_bacaan || "";
            var buttonHtml = "";

            if (bacaan) {
                var kalimatBacaan = bacaan.split("/");
                buttonHtml = kalimatBacaan
                    .map(
                        (kalimat, index) => `
                    <button type="button" class="choice-button" data-value="${kalimat.trim()}">
                        ${kalimat.trim()}
                    </button>
                `
                    )
                    .join("");
            }

            var viatMapConnection = localStorage.getItem("viatMapConnection");
            var viatMapConfindet = localStorage.getItem("viatMapConfident");

            if (viatMapConnection == "true") {
                Swal.fire({
                    title:
                        `${window.translations["review"]} ` +
                        columnName +
                        ` ${window.translations["bacaan"]}`,
                    html: `<div class="choices-container">${buttonHtml}</div>`,
                    icon: "warning",
                    showConfirmButton: false,
                    customClass: {
                        popup: "large-notification",
                        title: "custom-title-alert",
                    },
                    didOpen: () => {
                        $(".choice-button").on("click", function () {
                            const selectedChoice = $(this).data("value");

                            const currentTime = $("#timer").text();
                            const explanation = selectedChoice;
                            const explanationId = droppableId.includes("ground")
                                ? "groundExplanation"
                                : droppableId.includes("warrant")
                                    ? "warrantExplanation"
                                    : "claimExplanation";
                            const explanationKey =
                                explanationId + "_" + draggableId; // Unique key for each draggable item

                            // Save the selected explanation in localStorage
                            localStorage.setItem(explanationKey, explanation);

                            saveLog(
                                "bacaan warr or gnd",
                                draggableId,
                                droppableId,
                                seconds,
                                explanation,
                                null,
                                groundAnswer,
                                warrantAnswer,
                                null,
                                { groundPosition, warrantPosition }
                            );

                            Swal.close();

                            if (viatMapConfindet == "true") {
                                showConfirmationDialog(
                                    draggableId,
                                    droppableId,
                                    droppedText,
                                    null,
                                    groundAnswer,
                                    warrantAnswer,
                                    { groundPosition, warrantPosition }
                                );
                            }
                        });
                    },
                });
            } else if (
                viatMapConnection == "false" &&
                viatMapConfindet == "true"
            ) {
                showConfirmationDialog(
                    draggableId,
                    droppableId,
                    droppedText,
                    null,
                    groundAnswer,
                    warrantAnswer,
                    { groundPosition, warrantPosition }
                );
            }

            saveDraftJawabanByNoSoal(noSoal);
        }

        function showConfirmationDialog(
            draggableId,
            droppableId,
            droppedText,
            explanation,
            groundAnswer,
            warrantAnswer,
            positions
        ) {
            Swal.fire({
                title: `${window.translations["swal confident"]}?`,
                text: `${window.translations["swal conf text"]}?`,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: `${window.translations["yes"]}`,
                cancelButtonText: `${window.translations["no"]}`,
                customClass: {
                    popup: "large-notification",
                },
            }).then((result) => {
                const currentTime = $("#timer").text();
                if (result.isConfirmed) {
                    saveLog(
                        "confident sure",
                        draggableId,
                        droppableId,
                        currentTime,
                        explanation,
                        "true",
                        groundAnswer,
                        warrantAnswer,
                        null,
                        {
                            groundPosition: positions.groundPosition,
                            warrantPosition: positions.warrantPosition,
                        }
                    );

                    if (droppableId.includes("ground")) {
                        $(droppableId).addClass("highlight-correct-ground");
                    } else if (droppableId.includes("warrant")) {
                        $(droppableId).addClass("highlight-correct-warrant");
                    }
                } else {
                    saveLog(
                        "confident not sure",
                        draggableId,
                        droppableId,
                        currentTime,
                        explanation,
                        "false",
                        groundAnswer,
                        warrantAnswer,
                        null,
                        {
                            groundPosition: positions.groundPosition,
                            warrantPosition: positions.warrantPosition,
                        }
                    );
                    // $(droppableId).trigger('click');
                    if (droppableId.includes("ground")) {
                        $(droppableId).addClass("highlight-correct-ground");
                    } else if (droppableId.includes("warrant")) {
                        $(droppableId).addClass("highlight-correct-warrant");
                    }
                }
            });
        }

        const activeDropSelectors = getActiveDropSelectors(noSoal);
        const dropPlaceholderText =
            (window.translations && window.translations["drop here"]) ||
            "Drop here";

        function restoreDroppedChoice(dropSelector) {
            const $dropZone = $(dropSelector);
            const existingText = $dropZone.data("droppedText");
            if (!existingText) {
                return;
            }

            const draggableId = $dropZone.data("draggableId");
            const $item = $("#" + draggableId);

            $dropZone
                .removeClass("hasAnswered")
                .removeClass("rightAnswer")
                .removeClass("wrongAnswer")
                .removeClass("highlight-correct-ground")
                .removeClass("highlight-correct-warrant");

            if ($item.length) {
                $item.draggable("enable").css("opacity", "100");
                $item.removeClass("d-none");
                $item.animate(
                    {
                        top: 0,
                        left: 0,
                    },
                    "slow"
                );
            }

            $dropZone
                .text(dropPlaceholderText)
                .data("droppedText", null)
                .data("draggableId", null);

            const groundAnswer = $(activeDropSelectors.groundSelector).data(
                "draggableId"
            );
            const warrantAnswer = $(activeDropSelectors.warrantSelector).data(
                "draggableId"
            );

            saveLog(
                "remove",
                draggableId,
                dropSelector,
                seconds,
                null,
                null,
                groundAnswer,
                warrantAnswer
            );

            saveDraftJawabanByNoSoal(noSoal);
        }

        const clickableDropZones = [
            activeDropSelectors.groundSelector,
            activeDropSelectors.warrantSelector,
        ];

        if (activeDropSelectors.claimSelector) {
            clickableDropZones.push(activeDropSelectors.claimSelector);
        }

        clickableDropZones.forEach((selector) => {
            $(selector)
                .off("click.viatMapReturn")
                .on("click.viatMapReturn", function () {
                    if (soals[noSoal].jawaban && soals[noSoal].jawaban.confirm === "true") {
                        return;
                    }
                    restoreDroppedChoice(selector);
                });
        });

        $("#ground_droppable").droppable({
            accept: ".ground-choice",
            drop: function (event, ui) {
                handleDrop(event, ui, "#ground_droppable");
            },
        });

        $("#warrant_droppable").droppable({
            accept: ".warrant-choice",
            drop: function (event, ui) {
                handleDrop(event, ui, "#warrant_droppable");
            },
        });

        // Droppables untuk format adaptive (normal dan ideal)
        $(`#ground_zone_${idSoal}`).droppable({
            accept: ".claim-choice, .ground-choice, .warrant-choice",
            drop: function (event, ui) {
                handleDrop(event, ui, `#ground_zone_${idSoal}`);
            },
        });

        $(`#warrant_zone_${idSoal}`).droppable({
            accept: ".claim-choice, .ground-choice, .warrant-choice",
            drop: function (event, ui) {
                handleDrop(event, ui, `#warrant_zone_${idSoal}`);
            },
        });

        $(`#claim_zone_${idSoal}`).droppable({
            accept: ".claim-choice, .ground-choice, .warrant-choice",
            drop: function (event, ui) {
                handleDrop(event, ui, `#claim_zone_${idSoal}`);
            },
        });

        if (!skipReset) {
            seconds = Number.isFinite(restoredSeconds) && restoredSeconds >= 0
                ? restoredSeconds
                : 0;
            const hours = String(Math.floor(seconds / 3600)).padStart(2, "0");
            const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, "0");
            const secs = String(seconds % 60).padStart(2, "0");
            $("#timer").text(`${hours}:${minutes}:${secs}`);
            startTimer();
            shouldRestoreTimerFromStateOnFirstOpen = false;
        }

        // When adaptive re-renders (skipReset=true) restore the exact in-progress
        // drop zone state captured just before re-render, NOT the localStorage answer.
        const _preserve = skipReset ? _adaptivePreserveState : null;
        const draftJawaban = _preserve ? null : getDraftJawabanBySoal(soals[noSoal]);
        const savedJawaban = _preserve ? null : getSavedJawabanBySoal(soals[noSoal]);
        const selectors = activeDropSelectors;

        if (_preserve) {
            const restoreZone = function (selector, state) {
                if (!state || !state.text || !state.id) return;
                $(selector)
                    .text(state.text)
                    .data("droppedText", state.text)
                    .data("draggableId", state.id)
                    .addClass("hasAnswered");
                const $choice = $("#" + state.id);
                if ($choice.length) {
                    if ($choice.data("ui-draggable")) { $choice.draggable("disable"); }
                    $choice.css("opacity", "0.0").addClass("d-none");
                }
            };
            restoreZone(selectors.groundSelector, _preserve.ground);
            restoreZone(selectors.warrantSelector, _preserve.warrant);
            if (selectors.claimSelector) { restoreZone(selectors.claimSelector, _preserve.claim); }
            _adaptivePreserveState = null;
        } else if (draftJawaban) {
            const parsedJawaban = JSON.parse(draftJawaban);
            parsedJawaban.forEach((jawaban) => {
                const posisi = jawaban.posisi;
                const answer = jawaban.answer;
                const choiceId = jawaban.choiceId;
                if (posisi === "ground") {
                    $(selectors.groundSelector)
                        .text(answer)
                        .data("droppedText", answer)
                        .data("draggableId", choiceId);
                } else if (posisi === "warrant") {
                    $(selectors.warrantSelector)
                        .text(answer)
                        .data("droppedText", answer)
                        .data("draggableId", choiceId);
                } else if (posisi === "claim" && selectors.claimSelector) {
                    $(selectors.claimSelector)
                        .text(answer)
                        .data("droppedText", answer)
                        .data("draggableId", choiceId);
                }

                const $choice = $("#" + choiceId);
                if ($choice.length) {
                    if ($choice.data("ui-draggable")) {
                        $choice.draggable("disable");
                    }
                    $choice.css("opacity", "0.0");
                    $choice.addClass("d-none");
                }
            });
        } else if (savedJawaban) {
            const parsedJawaban = JSON.parse(savedJawaban);
            parsedJawaban.forEach((jawaban) => {
                const posisi = jawaban.posisi;
                const answer = jawaban.answer;
                const choiceId = jawaban.choiceId;
                if (posisi === "ground") {
                    $(selectors.groundSelector)
                        .text(answer)
                        .data("droppedText", answer)
                        .data("draggableId", choiceId);
                } else if (posisi === "warrant") {
                    $(selectors.warrantSelector)
                        .text(answer)
                        .data("droppedText", answer)
                        .data("draggableId", choiceId);
                } else if (posisi === "claim" && selectors.claimSelector) {
                    $(selectors.claimSelector)
                        .text(answer)
                        .data("droppedText", answer)
                        .data("draggableId", choiceId);
                }

                const $choice = $("#" + choiceId);
                if ($choice.length) {
                    if ($choice.data("ui-draggable")) {
                        $choice.draggable("disable");
                    }
                    $choice.css("opacity", "0.0");
                    $choice.addClass("d-none");
                }
            });
        } else if (soals[noSoal].jawaban.confirm === "true") {
            const groundText = $("#" + soals[noSoal].jawaban.ground).text();
            const groundChoiceId = soals[noSoal].jawaban.ground;

            $(selectors.groundSelector)
                .text(groundText)
                .data("droppedText", groundText)
                .data("draggableId", groundChoiceId)
                .addClass("highlight-correct-ground");
            const $groundChoice = $("#" + groundChoiceId);
            if ($groundChoice.length) {
                if ($groundChoice.data("ui-draggable")) {
                    $groundChoice.draggable("disable");
                }
                $groundChoice.css("opacity", "0.0");
                $groundChoice.addClass("d-none");
            }

            const warrantText = $("#" + soals[noSoal].jawaban.warrant).text();
            const warrantChoiceId = soals[noSoal].jawaban.warrant;

            $(selectors.warrantSelector)
                .text(warrantText)
                .data("droppedText", warrantText)
                .data("draggableId", warrantChoiceId)
                .addClass("highlight-correct-warrant");
            const $warrantChoice = $("#" + warrantChoiceId);
            if ($warrantChoice.length) {
                if ($warrantChoice.data("ui-draggable")) {
                    $warrantChoice.draggable("disable");
                }
                $warrantChoice.css("opacity", "0.0");
                $warrantChoice.addClass("d-none");
            }
        }

        if ($("#timer").length === 0) {
            const timerElement = $("<div>", {
                id: "timer",
                style: "position:fixed; top: 8px; right: 20px; font-size: 1rem;",
            });
            $("#headerSoal").append(timerElement);
            if (!skipReset) {
                const hours = String(Math.floor(seconds / 3600)).padStart(2, "0");
                const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, "0");
                const secs = String(seconds % 60).padStart(2, "0");
                $("#timer").text(`${hours}:${minutes}:${secs}`);
            }
        } else if (!skipReset) {
            const hours = String(Math.floor(seconds / 3600)).padStart(2, "0");
            const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, "0");
            const secs = String(seconds % 60).padStart(2, "0");
            $("#timer").text(`${hours}:${minutes}:${secs}`);
        }
    });

    let isiSoal = soals[noSoal].claim;
    let isiOpsi = soals[noSoal].opsi;
    let idSoal = soals[noSoal].id_latihan;
    let formatType = soals[noSoal].format_type || 'default';
    let isAdaptive = opsiAL == 1 || opsiAL == true || opsiAL == '1';

    // Keep last adaptive decision after refresh by restoring from persisted state.
    if (!skipReset && isAdaptive) {
        const restoredOpsi = getAdaptiveOptionFromPersistedState(
            formatType,
            restoredAdaptiveState
        );

        if (Number.isFinite(restoredOpsi) && restoredOpsi > 0) {
            adaptiveAppliedOptionBySoal[idSoal] = restoredOpsi;
            if (typeof restoredAdaptiveState.hasil_kategori !== "undefined") {
                hasil_kategori = restoredAdaptiveState.hasil_kategori;
            }
            if (typeof restoredAdaptiveState.hasil_poin !== "undefined") {
                hasil_poin = restoredAdaptiveState.hasil_poin;
            }
        } else if (formatType === "default") {
            adaptiveAppliedOptionBySoal[idSoal] = 3;
        } else if (formatType === "normal" || formatType === "ideal") {
            adaptiveAppliedOptionBySoal[idSoal] = 5;
        }
    }

    if (formatType === 'ideal') {
        isiSoal = '';
    }

    let gambarSoal = "";
    if (soals[noSoal].file_media != null) {
        gambarSoal +=
            '<p><img src="' + soals[noSoal].file_media + '" width="100%"></p>';
    }

    $("#headerSoal").html(
        `${window.translations["argument sentence"]} ` +
        (noSoal + 1) +
        ` ${window.translations["of"]} ` +
        soals.length
    );
    $("#contentSoal").html(gambarSoal + isiSoal);

    // Default jumlah opsi: default=3, normal/ideal starts from 5.
    if (!isAdaptive && formatType === "default") {
        jumlahOpsi = 3;
        adaptiveAppliedOptionBySoal[idSoal] = 3;
    }

    if (typeof jumlahOpsi === "undefined") {
        if (isAdaptive && formatType === "default") {
            jumlahOpsi = adaptiveAppliedOptionBySoal[idSoal] || 3;
        } else if (isAdaptive && (formatType === "normal" || formatType === "ideal")) {
            jumlahOpsi = adaptiveAppliedOptionBySoal[idSoal] || 5;
        } else {
            jumlahOpsi = (formatType === "normal" || formatType === "ideal") ? 5 : 3;
        }
    }

    // Hard lock for normal/ideal on fresh open (not adaptive internal re-render):
    // use persisted adaptive decision to avoid random fallback between 5 and 4.
    if (
        !skipReset &&
        isAdaptive &&
        (formatType === "normal" || formatType === "ideal")
    ) {
        const persistedOpsi = getAdaptiveOptionFromPersistedState(
            formatType,
            restoredAdaptiveState
        );

        if (Number.isFinite(persistedOpsi) && persistedOpsi > 0) {
            jumlahOpsi = persistedOpsi;
            adaptiveAppliedOptionBySoal[idSoal] = persistedOpsi;
        }
    }

    // Format default atau format normal/ideal tanpa adaptive
    let groundChoices = [];
    let warrantChoices = [];
    if (formatType === 'default' || !isAdaptive) {
        const preferredDefaultChoiceIds = getPreferredDefaultChoiceIds(noSoal, skipReset);
        isiOpsi.grounds = ensureAtLeastOneCorrectChoice(isiOpsi.grounds, function (choice) {
            return choice.ground;
        });
        isiOpsi.warrants = ensureAtLeastOneCorrectChoice(isiOpsi.warrants, function (choice) {
            return choice.warrant;
        });
        groundChoices = buildDefaultAdaptiveChoices(
            isiOpsi.grounds,
            preferredDefaultChoiceIds.groundId,
            jumlahOpsi,
            function (choice) {
                return choice.ground;
            }
        );
        warrantChoices = buildDefaultAdaptiveChoices(
            isiOpsi.warrants,
            preferredDefaultChoiceIds.warrantId,
            jumlahOpsi,
            function (choice) {
                return choice.warrant;
            }
        );
    }

    // opsisoal baru
    let opsiSoal = '<div class="list-group" id="opsiSoalContainer">';

    if (formatType === 'default') {
        // Format default: drag-and-drop
        opsiSoal += '<div class="list-group-item border-0 py-0">';
        opsiSoal += '<div class="row">';

        opsiSoal +=
            '<div class="col-5 text-center d-flex flex-column align-items-center">';
        // Menambahkan panah (arrow-up) di sini seperti pada kode 1
        opsiSoal +=
            '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">' +
            '<i class="bx bx-chevron-up" style="margin-left: auto; margin-right: -0.5em;"></i>' +
            '<div class="box-arrow-up" style="margin-left: auto; margin-right: -0.3em;"></div>' +
            "</div>";
        opsiSoal += '<label class="fw-bold">Ground</label>';
        opsiSoal += `<div class="droppable mt-1 mb-3" id="ground_droppable"> ${window.translations["drop here"]} </div>`;
        opsiSoal += groundChoices.map((choice, index) => {

            const letter = String.fromCharCode(65 + index);
            const posisi = `${letter}1_ground`;

            return `
            <div class="draggable ground-choice"
            id="ground_choice_${choice.id}"
            data-posisi="${posisi}"
            data-explanation="${choice.feed}">
            ${choice.ground}
            </div>`;
        })
            .join("");
        opsiSoal += "</div>";

        opsiSoal +=
            '<div class="col-2 text-center d-flex flex-column align-items-center justify-content-center">';
        // Menambahkan panah (arrow-left) di sini seperti pada kode 1
        opsiSoal +=
            '<div class="arrow-left" style="height: 100px; display: flex; align-items: center; justify-content: center; margin-top: -200px;">' +
            '<i class="bx bx-chevron-left" style="margin-left: -0.5em;"></i>' +
            '<div class="box-arrow-left"></div>' +
            "</div>";
        opsiSoal += "</div>";

        opsiSoal +=
            '<div class="col-5 d-flex flex-column align-items-center text-center mt-3">';
        // Menambahkan panah (arrow-up) di sini untuk Warrant, seperti pada kode 1
        opsiSoal +=
            '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">' +
            "</div>";
        opsiSoal +=
            '<label class="fw-bold" style="margin-top: 20px;">Warrant</label>'; // Menambahkan margin-top di sini
        opsiSoal += `<div class="droppable mt-1 mb-3" id="warrant_droppable"> ${window.translations["drop here"]} </div>`;
        opsiSoal += warrantChoices.map((choice, index) => {

            const letter = String.fromCharCode(65 + index);
            const posisi = `${letter}2_warrant`;

            return `
                <div class="draggable warrant-choice"
                id="warrant_choice_${choice.id}"
                data-posisi="${posisi}"
                data-explanation="${choice.feed}">
                ${choice.warrant}
                </div>`;
        })
            .join("");
        opsiSoal += "</div>";
        opsiSoal += "</div>";
        opsiSoal += "</div>";
    } else if (formatType === 'normal') {
        // Format normal dengan adaptive: drop zone + dynamic opsi draggable (5 -> 4 by adaptive rule)
        const preferredAdaptiveChoiceIds = getPreferredAdaptiveChoiceIds(noSoal, skipReset);
        const allNormalOptions = [];
        isiOpsi.grounds.forEach((choice) => {
            allNormalOptions.push({
                id: choice.id,
                text: choice.ground,
                type: "ground",
                label: "Ground",
                isCorrect: isChoiceMarkedCorrect(choice, function (item) {
                    return item.ground;
                }),
            });
        });
        isiOpsi.warrants.forEach((choice) => {
            allNormalOptions.push({
                id: choice.id,
                text: choice.warrant,
                type: "warrant",
                label: "Warrant",
                isCorrect: isChoiceMarkedCorrect(choice, function (item) {
                    return item.warrant;
                }),
            });
        });

        const displayOptions = buildAdaptiveDisplayOptions(
            allNormalOptions,
            preferredAdaptiveChoiceIds,
            ["ground", "warrant"],
            jumlahOpsi
        );

        // Drop zones untuk format normal (ground + warrant) dengan gaya viat_map
        opsiSoal += '<div class="list-group-item border-0 py-0">';
        opsiSoal += '<div class="row">';

        opsiSoal += '<div class="col-5 text-center d-flex flex-column align-items-center">';
        opsiSoal += '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">' +
            '<i class="bx bx-chevron-up" style="margin-left: auto; margin-right: -0.5em;"></i>' +
            '<div class="box-arrow-up" style="margin-left: auto; margin-right: -0.3em;"></div>' +
            '</div>';
        opsiSoal += '<label class="fw-bold">Ground</label>';
        opsiSoal += `<div class="droppable mt-1 mb-3" id="ground_zone_${idSoal}"> ${window.translations["drop here"]} </div>`;
        opsiSoal += '</div>';

        opsiSoal += '<div class="col-2 text-center d-flex flex-column align-items-center justify-content-center">';
        opsiSoal += '<div class="arrow-left" style="height: 100px; display: flex; align-items: center; justify-content: center; margin-top: -100px;">' +
            '<i class="bx bx-chevron-left" style="margin-left: -0.5em;"></i>' +
            '<div class="box-arrow-left"></div>' +
            '</div>';
        opsiSoal += '</div>';

        opsiSoal += '<div class="col-5 d-flex flex-column align-items-center text-center mt-3">';
        opsiSoal += '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">' +
            '</div>';
        opsiSoal += '<label class="fw-bold" style="margin-top: 20px;">Warrant</label>';
        opsiSoal += `<div class="droppable mt-1 mb-3" id="warrant_zone_${idSoal}"> ${window.translations["drop here"]} </div>`;
        opsiSoal += '</div>';

        opsiSoal += '</div></div>';

        // Pilihan draggable mengikuti jumlahOpsi
        opsiSoal += '<div class="mt-3" style="display: flex; flex-direction: column; align-items: center; width: 100%; max-width: 620px; margin: auto;">';
        displayOptions.forEach((option, idx) => {
            const classType = option.type === 'ground' ? 'ground-choice' : 'warrant-choice';
            opsiSoal += `
                <div class="draggable viat-option-card ${classType}" id="${option.type}_choice_${option.id}" data-option-index="${idx}" data-posisi="${option.type}_${option.id}" data-explanation="${option.label}">
                    <span>${option.text}</span>
                </div>
            `;
        });
        opsiSoal += '</div>';
    } else if (formatType === 'ideal') {
        // Format ideal dengan adaptive: 3 drop zones + dynamic opsi draggable (5 -> 4 by adaptive rule)
        const claims = isiOpsi.claims || [];
        const preferredAdaptiveChoiceIds = getPreferredAdaptiveChoiceIds(noSoal, skipReset);
        const allIdealOptions = [];
        claims.forEach((choice) => {
            allIdealOptions.push({
                id: choice.id,
                text: choice.claim,
                type: "claim",
                label: "Claim",
                isCorrect: isChoiceMarkedCorrect(choice, function (item) {
                    return item.claim;
                }),
            });
        });
        isiOpsi.grounds.forEach((choice) => {
            allIdealOptions.push({
                id: choice.id,
                text: choice.ground,
                type: "ground",
                label: "Ground",
                isCorrect: isChoiceMarkedCorrect(choice, function (item) {
                    return item.ground;
                }),
            });
        });
        isiOpsi.warrants.forEach((choice) => {
            allIdealOptions.push({
                id: choice.id,
                text: choice.warrant,
                type: "warrant",
                label: "Warrant",
                isCorrect: isChoiceMarkedCorrect(choice, function (item) {
                    return item.warrant;
                }),
            });
        });

        const displayOptions = buildAdaptiveDisplayOptions(
            allIdealOptions,
            preferredAdaptiveChoiceIds,
            ["claim", "ground", "warrant"],
            jumlahOpsi
        );

        // Drop zones untuk ideal (claim + ground + warrant) dengan gaya viat_map
        opsiSoal += '<div class="list-group-item border-0 py-0">';
        opsiSoal += '<div class="row">';

        // Claim drop zone (top center)
        opsiSoal += '<div class="col-12 text-center d-flex flex-column align-items-center mb-3">';
        opsiSoal += '<label class="fw-bold">Claim</label>';
        opsiSoal += `<div class="droppable mt-1 mb-3" id="claim_zone_${idSoal}"> ${window.translations["drop here"]} </div>`;
        opsiSoal += '</div>';

        // Ground drop zone (left)
        opsiSoal += '<div class="col-5 text-center d-flex flex-column align-items-center">';
        opsiSoal += '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;">' +
            '<i class="bx bx-chevron-up" style="margin-left: auto; margin-right: -0.5em;"></i>' +
            '<div class="box-arrow-up" style="margin-left: auto; margin-right: -0.3em;"></div>' +
            '</div>';
        opsiSoal += '<label class="fw-bold">Ground</label>';
        opsiSoal += `<div class="droppable mt-1 mb-3" id="ground_zone_${idSoal}"> ${window.translations["drop here"]} </div>`;
        opsiSoal += '</div>';

        opsiSoal += '<div class="col-2 text-center d-flex flex-column align-items-center justify-content-center">';
        opsiSoal += '<div class="arrow-left" style="height: 100px; display: flex; align-items: center; justify-content: center; margin-top: -100px;">' +
            '<i class="bx bx-chevron-left" style="margin-left: -0.5em;"></i>' +
            '<div class="box-arrow-left"></div>' +
            '</div>';
        opsiSoal += '</div>';

        // Warrant drop zone (right)
        opsiSoal += '<div class="col-5 d-flex flex-column align-items-center text-center mt-3">';
        opsiSoal += '<div class="arrow-up flex-column relative" style="display: flex; align-items: center; width: 100%;"></div>';
        opsiSoal += '<label class="fw-bold" style="margin-top: 20px;">Warrant</label>';
        opsiSoal += `<div class="droppable mt-1 mb-3" id="warrant_zone_${idSoal}"> ${window.translations["drop here"]} </div>`;
        opsiSoal += '</div>';

        opsiSoal += '</div></div>';

        // Pilihan draggable mengikuti jumlahOpsi
        opsiSoal += '<div class="mt-3" style="display: flex; flex-direction: column; align-items: center; width: 100%; max-width: 620px; margin: auto;">';
        displayOptions.forEach((option, idx) => {
            const classType = option.type === 'ground' ? 'ground-choice' : option.type === 'warrant' ? 'warrant-choice' : 'claim-choice';
            opsiSoal += `
                <div class="draggable viat-option-card ${classType}" id="${option.type}_choice_${option.id}" data-option-index="${idx}" data-posisi="${option.type}_${option.id}" data-explanation="${option.label}">
                    <span>${option.text}</span>
                </div>
            `;
        });
        opsiSoal += '</div>';
    }

    $("#opsiSoal").html(opsiSoal);

    // end opsisoal baru

    // Drag-drop for all formats
    $(".draggable").each(function () {
        var originalPosition = $(this).position();
        $(this).data("originalPosition", originalPosition);
    });

    $(".draggable").draggable({
        revert: "invalid",
        start: function (event, ui) {
            $(this).data("originalPosition", $(this).data("originalPosition"));
        },
    });

    if (soals[noSoal].jawaban && soals[noSoal].jawaban.confirm === "true") {
        $(".draggable").draggable("disable");
    }

    soalAktif = noSoal;
    if (soalAktif == totalSoal - 1) {
        $("#tombolNext").hide();
    } else {
        $("#tombolNext").show();
    }

    if (soalAktif == 0) {
        $("#tombolPrev").hide();
    } else {
        $("#tombolPrev").show();
    }

    const onLastQuestion = soalAktif == totalSoal - 1;
    const allConfirmed = isAllSoalConfirmed();
    const isConfirmed = soals[noSoal].jawaban && soals[noSoal].jawaban.confirm === "true";
    const analysisEnabled = localStorage.getItem("viatMapAnalysis") === "true";

    $("#tombolSelesai")
        .text(
            analysisEnabled
                ? (window.translations["Finish & Continue"] || "Finish & Reflect")
                : (window.translations["finish"] || "Finish")
        )
        .addClass("d-none")
        .hide();

    if (isConfirmed) {
        $("#tombolConfirm").addClass("d-none").hide();
    } else {
        $("#tombolConfirm").removeClass("d-none").show();
    }

    if (onLastQuestion && allConfirmed) {
        $("#tombolConfirm").addClass("d-none").hide();
        $("#tombolSelesai").removeClass("d-none").show();
    }

    if (analysisEnabled && isConfirmed) {
        $("#tombolStatistik")
            .attr("href", "#")
            .off("click")
            .on("click", function (event) {
                event.preventDefault();
                openMonitoringOverlay(noSoal);
            })
            .show();
    } else {
        $("#tombolStatistik").off("click").hide();
    }

    showNavigator();
}

function confirmJawaban() {
    var noSoal = soalAktif;
    const selectors = getActiveDropSelectors(noSoal);
    var groundText = $(selectors.groundSelector).data("droppedText");
    var warrantText = $(selectors.warrantSelector).data("droppedText");
    var claimAnswer = selectors.claimSelector
        ? $(selectors.claimSelector).data("droppedText")
        : null;

    var groundDraggableId = $(selectors.groundSelector).data("draggableId");
    var warrantDraggableId = $(selectors.warrantSelector).data("draggableId");
    var groundAnswer = groundDraggableId || "";
    var warrantAnswer = warrantDraggableId || "";
    var claimDraggableId = selectors.claimSelector
        ? $(selectors.claimSelector).data("draggableId")
        : null;
    var groundPosition = groundDraggableId
        ? $("#" + groundDraggableId).data("posisi")
        : null;
    var warrantPosition = warrantDraggableId
        ? $("#" + warrantDraggableId).data("posisi")
        : null;

    if (!groundText || !warrantText || (selectors.claimSelector && !claimAnswer)) {
        Swal.fire({
            title: `${window.translations["swal incomplete"]}`,
            text: `${window.translations["swal incomplete text"]}.`,
            icon: "warning",
            confirmButtonText: "OK",
            customClass: {
                popup: "large-notification",
            },
        });
        return false;
    }

    // Retrieve the explanations from localStorage
    var groundExplanation = localStorage.getItem(
        "groundExplanation_" + groundDraggableId
    );
    var warrantExplanation = localStorage.getItem(
        "warrantExplanation_" + warrantDraggableId
    );

    var correctGround = soals[noSoal].opsi.grounds.find((choice) => {
        if (selectors.useAdaptiveZones) {
            // Adaptive: match by text (with trim for whitespace)
            const choiceGround = choice.ground ? choice.ground.trim() : '';
            const answerGround = groundText ? groundText.trim() : '';
            return String(choice.is_correct) === "1" && choiceGround.trim().toLowerCase() === answerGround.trim().toLowerCase();
        } else {
            // Non-adaptive: match by draggable ID
            return String(choice.is_correct) === "1" &&
                "ground_choice_" + choice.id ===
                $(selectors.groundSelector).data("draggableId");
        }
    });

    var correctWarrant = soals[noSoal].opsi.warrants.find((choice) => {
        if (selectors.useAdaptiveZones) {
            // Adaptive: match by text (with trim for whitespace)
            const choiceWarrant = choice.warrant ? choice.warrant.trim() : '';
            const answerWarrant = warrantText ? warrantText.trim() : '';
            return String(choice.is_correct) === "1" && choiceWarrant === answerWarrant;
        } else {
            // Non-adaptive: match by draggable ID
            return String(choice.is_correct) === "1" &&
                "warrant_choice_" + choice.id ===
                $(selectors.warrantSelector).data("draggableId");
        }
    });

    var correctClaim = null;
    if (selectors.claimSelector) {
        correctClaim = soals[noSoal].opsi.claims.find((choice) => {
            if (selectors.useAdaptiveZones) {
                // Adaptive: match by text (with trim for whitespace)
                const choiceClaim = choice.claim ? choice.claim.trim() : '';
                const answerClaim = claimAnswer ? claimAnswer.trim() : '';
                return String(choice.is_correct) === "1" && choiceClaim === answerClaim;
            } else {
                // Non-adaptive: match by draggable ID
                return String(choice.is_correct) === "1" && choice.claim === claimAnswer;
            }
        });
    }

    var groundDraggableId = $(selectors.groundSelector).data("draggableId");
    var warrantDraggableId = $(selectors.warrantSelector).data("draggableId");

    const isCorrect = selectors.claimSelector
        ? correctClaim && correctGround && correctWarrant
        : correctGround && correctWarrant;

    if (isCorrect) {
        Swal.fire({
            title: `${window.translations["swal correct"]}!`,
            text: `${window.translations["swal correct text"]}.`,
            icon: "success",
            confirmButtonText:
                soalAktif == totalSoal - 1
                    ? "OK"
                    : `${window.translations["next"]}`,
            customClass: {
                popup: "large-notification",
                confirmButton: "custom-confirmBtn-alert",
            },
        }).then((result) => {
            const currentTime = $("#timer").text();
            if (result.isConfirmed || result.isDismissed) {
                const explanationsArray = [
                    groundExplanation,
                    warrantExplanation,
                ];
                const selectedChoice =
                    soalAktif == totalSoal - 1 ? "ok" : "next";
                // Save log; when confirmed, decide next step inside the callback
                // so the DB is updated before any navigation occurs.
                saveLog(
                    "confirm true",
                    groundDraggableId,
                    warrantDraggableId,
                    seconds,
                    explanationsArray,
                    true,
                    groundAnswer,
                    warrantAnswer,
                    true,
                    { groundPosition, warrantPosition },
                    function () {
                        soals[noSoal].jawaban = {
                            ground: groundDraggableId,
                            warrant: warrantDraggableId,
                            confirm: "true",
                        };
                        saveJawaban(true);
                        clearDraftJawabanBySoal(soals[noSoal]);
                        var analysisEnabled = localStorage.getItem("viatMapAnalysis");
                        if (analysisEnabled === "true") {
                            if (soalAktif === totalSoal - 1) {
                                saveResult(); // save result before leaving on last soal
                            }

                            $("#tombolConfirm").addClass("d-none").hide();
                            $("#tombolStatistik")
                                .attr("href", "#")
                                .off("click")
                                .on("click", function (event) {
                                    event.preventDefault();
                                    openMonitoringOverlay(noSoal);
                                })
                                .show();
                            showNavigator();
                            openMonitoringOverlay(soalAktif);
                        } else {
                            if (soalAktif < totalSoal - 1) {
                                next();
                            } else {
                                const currentFormat = (soals[soalAktif] && soals[soalAktif].format_type)
                                    ? String(soals[soalAktif].format_type).toLowerCase()
                                    : "default";

                                if (adaptiveLearning == 1 && currentFormat === "default") {
                                    window.location.reload();
                                    return;
                                }

                                saveResult();
                                $("#tombolConfirm").addClass("d-none");
                                $("#tombolSelesai").removeClass("d-none").show();
                            }
                        }
                    }
                );
            }
        });

        $(selectors.groundSelector).addClass("rightAnswer");
        $(selectors.warrantSelector).addClass("rightAnswer");
        if (selectors.claimSelector) {
            $(selectors.claimSelector).addClass("rightAnswer");
        }
        return false;
    } else {
        const dropHereText = window.translations["drop here"] || "Drop here";
        const resetDroppedBox = function (selector) {
            if (!selector) return;

            const draggableId = $(selector).data("draggableId");
            if (draggableId) {
                const item = $("#" + draggableId);
                if (item.length) {
                    item.draggable("enable").css("opacity", "100");
                    item.removeClass("d-none");
                    item.animate(
                        {
                            top: 0,
                            left: 0,
                        },
                        "slow"
                    );
                }
            }

            $(selector)
                .removeClass("hasAnswered rightAnswer wrongAnswer")
                .text(dropHereText)
                .data("droppedText", null)
                .data("draggableId", null);
        };

        const resetAllDroppedBoxes = function () {
            resetDroppedBox(selectors.groundSelector);
            resetDroppedBox(selectors.warrantSelector);
            if (selectors.claimSelector) {
                resetDroppedBox(selectors.claimSelector);
            }
        };

        var feedbackMessages = [];

        if (!correctGround) {
            var groundExplanation = $("#" + groundDraggableId).data(
                "explanation"
            );
            feedbackMessages.push(groundExplanation);
            $(selectors.groundSelector).addClass("wrongAnswer");
        } else {
            $(selectors.groundSelector).addClass("wrongAnswer");
        }

        if (!correctWarrant) {
            var warrantExplanation = $("#" + warrantDraggableId).data(
                "explanation"
            );
            feedbackMessages.push(warrantExplanation);
            $(selectors.warrantSelector).addClass("wrongAnswer");
        } else {
            $(selectors.warrantSelector).addClass("wrongAnswer");
        }

        if (selectors.claimSelector) {
            if (!correctClaim) {
                var claimExplanation = $("#" + claimDraggableId).data(
                    "explanation"
                );
                feedbackMessages.push(claimExplanation);
                $(selectors.claimSelector).addClass("wrongAnswer");
            } else {
                $(selectors.claimSelector).addClass("wrongAnswer");
            }
        }

        var viatMapFeedback = localStorage.getItem("viatMapFeedback");

        if (viatMapFeedback === "true") {
            Swal.fire({
                title: `${window.translations["swal wrong"]}!`,
                html: feedbackMessages.join("<br>"),
                icon: "error",
                confirmButtonText: "OK",
                customClass: {
                    popup: "large-notification",
                },
            }).then((result) => {
                saveLog(
                    "confirm false",
                    groundDraggableId,
                    warrantDraggableId,
                    seconds,
                    null,
                    "false",
                    groundAnswer,
                    warrantAnswer,

                    { groundPosition, warrantPosition }
                );
            });
        } else {
            saveLog(
                "confirm false",
                groundDraggableId,
                warrantDraggableId,
                seconds,
                null,
                "false",
                groundAnswer,
                warrantAnswer,
                null,
                { groundPosition, warrantPosition }
            );
        }
    }

    return false;
}

function prev() {
    if (soalAktif > 0) {
        if (isSoalConfirmed(soalAktif)) {
            persistCurrentQuestionState(soalAktif);
        } else {
            resetUnsubmittedQuestionState(soalAktif);
        }
        soalAktif--;
        buka(soalAktif);
    }
}

function next() {
    if (soalAktif < totalSoal - 1) {
        if (isSoalConfirmed(soalAktif)) {
            persistCurrentQuestionState(soalAktif);
        } else {
            resetUnsubmittedQuestionState(soalAktif);
        }
        soalAktif++;
        buka(soalAktif);

        // hapus chat-content
        $("#chat-content").empty();
    }
}

function bukakan(noSoal) {
    if (noSoal === soalAktif) {
        persistCurrentQuestionState(soalAktif);
        const sel = getActiveDropSelectors(soalAktif);
        _adaptivePreserveState = {
            ground: { text: $(sel.groundSelector).data("droppedText") || null, id: $(sel.groundSelector).data("draggableId") || null },
            warrant: { text: $(sel.warrantSelector).data("droppedText") || null, id: $(sel.warrantSelector).data("draggableId") || null },
            claim: sel.claimSelector
                ? { text: $(sel.claimSelector).data("droppedText") || null, id: $(sel.claimSelector).data("draggableId") || null }
                : null,
        };
        const persistedState = readAdaptiveStateBySoal(soals[soalAktif]) || {};
        const currentJumlahOpsi = parseInt(adaptiveAppliedOptionBySoal[soals[soalAktif].id_latihan], 10);
        const persistedLockedJumlahOpsi = parseInt(persistedState.lockedJumlahOpsi, 10);
        const adaptiveEnabled = isAdaptiveEnabled();
        const formatType = soals[soalAktif].format_type || "default";
        const lockedJumlahOpsi = !adaptiveEnabled && formatType === "default"
            ? 3
            : (Number.isFinite(persistedLockedJumlahOpsi)
                ? persistedLockedJumlahOpsi
                : (Number.isFinite(currentJumlahOpsi)
                    ? currentJumlahOpsi
                    : getAdaptiveOptionFromPersistedState(
                        formatType,
                        persistedState
                    )));
        buka(noSoal, lockedJumlahOpsi, true);
        return;
    } else {
        const leavingIndex = soals[soalAktif] ? soalAktif : noSoal;
        if (isSoalConfirmed(leavingIndex)) {
            persistCurrentQuestionState(leavingIndex);
        } else {
            resetUnsubmittedQuestionState(leavingIndex);
        }
    }
    buka(noSoal);
}

function saveLog(
    action,
    draggableId,
    droppableId,
    timer,
    explanation,
    confirmed,
    groundAnswer,
    warrantAnswer,
    isConfirm,
    positions,
    onSuccess
) {
    const noSoal = soalAktif;
    const idPeserta = idUjianPeserta;
    const idSoal = soals[noSoal].id_latihan;
    const droppedText = $("#" + draggableId).text();

    if (action.includes("confident") && confirmed === null) {
        confirmed = "false";
    }

    if (action === "confirm true" || action === "confirm false") {
        is_confirm++;
        // console.log("confirm sekarang:", is_confirm);
    }

    if (action === "ground or warrant" || action === "remove") {
        steps++;
        // console.log("Steps sekarang:", steps);
    }

    // Keep category sync independent from adaptive option reduction.
    syncInteractionCategory(true);

    if (opsiAdaptive == 1) {
        getIdUjianPeserta(idSoal);
    }

    const positionGround = positions ? positions.groundPosition : null;
    const positionWarrant = positions ? positions.warrantPosition : null;

    let action_type = null;
    if (action === "ground or warrant") {
        if (droppableId && droppableId.includes("ground")) {
            action_type = "drop_ground";
        } else if (droppableId && droppableId.includes("warrant")) {
            action_type = "drop_warrant";
        } else if (droppableId && droppableId.includes("claim")) {
            action_type = "drop_claim";
        }
    } else if (action === "remove") {
        action_type = "remove";
    } else if (action === "confirm true" || action === "confirm false") {
        action_type = "confirm";
    } else if (action === "confident sure" || action === "confident not sure") {
        action_type = "confident";
    } else if (action === "claim_selected" || action === "ground_selected" || action === "warrant_selected") {
        action_type = action; // from selectViatMapOption
    }

    const data = {
        noSoal: noSoal + 1,
        idUjianPeserta: idPeserta,
        idSoal: idSoal,
        action: action,
        action_type: action_type,
        draggableId: draggableId,
        droppableId: droppableId,
        timer: timer,
        text: droppedText,
        explanation: explanation || "",
        confirmed: confirmed || "",
        is_confirm: isConfirm ? 1 : 0,
        groundAnswer: groundAnswer || "",
        warrantAnswer: warrantAnswer || "",
        position_ground: positionGround,
        position_warrant: positionWarrant,
        confident: localStorage.getItem("viatMapConfident"),
    };

    $.ajax({
        type: "POST",
        url: base_url + "peserta/ujian/saveLog",
        data: data,
        beforeSend: function () {
            // console.log("menyimpan log...");
        },
        success: function (res) {
            if (typeof onSuccess === 'function') {
                onSuccess(res);
            }
        },
        // error: function (xhr) {
        //     console.log(xhr);

        error: function () {
            // console.log("Error occurred while saving log.");
        }
    });
}

function saveJawaban(forceSave = false) {
    const noSoal = soalAktif;
    const idPeserta = idUjianPeserta;
    const idSoal = soals[noSoal].claim_id;

    // Do not overwrite already confirmed answers when navigating.
    // Confirm button action can still update by calling saveJawaban(true).
    if (
        !forceSave &&
        soals[noSoal].jawaban &&
        soals[noSoal].jawaban.confirm === "true"
    ) {
        return;
    }

    const selectors = getActiveDropSelectors(noSoal);
    const groundJawaban = $(selectors.groundSelector).text();
    const warrantJawaban = $(selectors.warrantSelector).text();
    const claimJawaban = selectors.claimSelector
        ? $(selectors.claimSelector).text()
        : null;
    const groundChoiceId = $(selectors.groundSelector).data("draggableId");
    const warrantChoiceId = $(selectors.warrantSelector).data("draggableId");
    const claimChoiceId = selectors.claimSelector
        ? $(selectors.claimSelector).data("draggableId")
        : null;

    const jawaban = [];

    if (groundJawaban && groundJawaban !== "Drop here") {
        jawaban.push({
            idSoal: idSoal,
            idSiswa: idSiswa,
            posisi: "ground",
            answer: groundJawaban,
            choiceId: groundChoiceId,
        });
    }

    if (warrantJawaban && warrantJawaban !== "Drop here") {
        jawaban.push({
            idSoal: idSoal,
            posisi: "warrant",
            idSiswa: idSiswa,
            answer: warrantJawaban,
            choiceId: warrantChoiceId,
        });
    }

    if (selectors.claimSelector && claimJawaban && claimJawaban !== "Drop here") {
        jawaban.push({
            idSoal: idSoal,
            posisi: "claim",
            idSiswa: idSiswa,
            answer: claimJawaban,
            choiceId: claimChoiceId,
        });
    }

    const data = {
        noSoal: noSoal + 1,
        idUjianPeserta: idUjianPeserta,
        idSoal: idSoal,
        jawaban: jawaban,
        hasil_kategori: hasil_kategori,
        hasil_poin: hasil_poin,
    };

    localStorage.setItem(
        getJawabanStorageKey(soals[noSoal]),
        JSON.stringify(jawaban)
    );
    writeAdaptiveStateBySoal(soals[noSoal], {
        seconds: parseInt(seconds || 0, 10),
        steps: parseInt(steps || 0, 10),
        jumlahOpsi: adaptiveAppliedOptionBySoal[soals[noSoal].id_latihan],
        hasil_kategori: hasil_kategori,
        hasil_poin: hasil_poin,
    });
    showNavigator();

    $.ajax({
        type: "POST",
        url: base_url + "peserta/ujian/saveViatMap",
        data: data,
        beforeSend: function () {
            // console.log("menyimpan...");
        },
        success: function (res) {
            res.data.forEach((jawaban) => {
                if (jawaban.posisi === "ground") {
                    $(selectors.groundSelector).text(jawaban.answer);
                } else if (jawaban.posisi === "warrant") {
                    $(selectors.warrantSelector).text(jawaban.answer);
                }
            });
        },
        // error: function (xhr) {
        //     console.log(xhr);
        // },
        error: function () {
        }
    });
}

function saveResult() {
    const noSoal = soalAktif;
    const idPeserta = idUjianPeserta;
    const idLesson = soals[noSoal].id_lesson;

    const data = {
        noSoal: noSoal + 1,
        idUjianPeserta: idUjianPeserta,
        idLesson: idLesson,
    };

    $.ajax({
        type: "POST",
        url: base_url + "peserta/ujian/saveResult",
        data: data,
        beforeSend: function () {
            // console.log("menyimpan...");
        },
        success: function (res) {
            // console.log("data result", res);
            showNavigator();
        },
        // error: function (xhr) {
        //     console.log(xhr);
        // },
        error: function () {
        }
    });
}

function clearLocalStorageAndResetUI() {
    localStorage.removeItem(getJawabanStorageKey(soals[soalAktif]));
    $("#ground_droppable")
        .text("Drop here")
        .data("droppedText", null)
        .data("draggableId", null);
    $("#warrant_droppable")
        .text("Drop here")
        .data("droppedText", null)
        .data("draggableId", null);
    $(".draggable").each(function () {
        $(this).draggable("enable").css("opacity", "1");
        var originalPosition = $(this).data("originalPosition");
        $(this).animate(
            {
                top: 0,
                left: 0,
            },
            "slow"
        );
    });
}

function clearAllStorage() {
    for (let i = 0; i < soals.length; i++) {
        localStorage.removeItem(
            "jawabans_" + soals[i].claim_id + "_peserta_" + idUjianPeserta
        );
    }

    Object.keys(localStorage).forEach((key) => {
        // Check if the key contains "groundExplanation" or "warrantExplanation"
        if (
            key.includes("groundExplanation") ||
            key.includes("warrantExplanation")
        ) {
            localStorage.removeItem(key); // Remove the item from localStorage
        }
    });

    localStorage.removeItem("viatMapConfident");
    localStorage.removeItem("viatMapFeedback");
    localStorage.removeItem("viatMapConnection");
    localStorage.removeItem("viatMapAnalysis");

    for (let i = 0; i < soals.length; i++) {
        sessionStorage.removeItem(getAdaptiveStateStorageKey(soals[i]));
        sessionStorage.removeItem(getDraftJawabanStorageKey(soals[i]));
    }
    localStorage.removeItem("viatMapAnalysis");
}

function selesai(showConfirm = false) {
    var analysisEnabled = localStorage.getItem("viatMapAnalysis");

    if (showConfirm && analysisEnabled === "true" && !isAllSoalConfirmed()) {
        Swal.fire({
            title: window.translations["swal incomplete"] || "Belum Semua Soal Dijawab",
            text: window.translations["swal incomplete text"] || "Selesaikan semua soal terlebih dahulu sebelum Finish & Reflect.",
            icon: "warning",
            confirmButtonText: "OK",
            customClass: {
                popup: "large-notification",
            },
        });
        return false;
    }

    var selesaiUrl = base_url + "peserta/ujian/selesai/" + idUjianPeserta
        + (analysisEnabled === "true" ? "?analysis=true" : "");

    if (showConfirm) {
        var swalTitle = analysisEnabled === "true"
            ? (window.translations["finish continue title"] || "Selesai & Lanjut ke Student Reflection")
            : (window.translations["swal confident"] || "Yakin");
        var swalText = analysisEnabled === "true"
            ? (window.translations["finish continue text"] || "Ujian akan berakhir. Jawaban dan percobaan jawaban Anda telah disimpan. Anda akan diarahkan ke halaman Student Reflection.")
            : (window.translations["swal conf text"] + "?");

        Swal.fire({
            title: swalTitle,
            text: swalText,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: `${window.translations["yes"]}`,
            cancelButtonText: `${window.translations["cancel"]}`,
            customClass: {
                popup: "large-notification",
                confirmButton: "custom-confirmBtn-alert",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                if (analysisEnabled !== "true") {
                    clearAllStorage();
                }
                window.location.href = selesaiUrl;
            }
        });
    } else {
        // saveJawaban();
        if (analysisEnabled !== "true") {
            clearAllStorage();
        }
        window.location.href = selesaiUrl;
    }

    return false;
}

$("#sidebar-toggle").on("click", function () {
    toggleSidebar();
});

function load_detikan() {
    let waktu_harus_selesai = sisaWaktu;
    let sisa_waktu =
        new Date().getTime() + 1000 * parseInt(waktu_harus_selesai);
    $("#countdown")
        .countdown(sisa_waktu, function (event) {
            var totalHours = event.offset.totalDays * 24 + event.offset.hours;
            $(this).html(event.strftime(totalHours + ":%M:%S"));
        })
        .on("finish.countdown", function () {
            swalTimeout();
        });
}

function swalTimeout() {
    Swal.fire({
        title: `Warning!`,
        html: `Waktu Habis`,
        icon: "warning",
        showConfirmButton: true,
        customClass: {
            popup: "large-notification",
            title: "custom-title-alert",
        },
    }).then((result) => {
        selesai();
    });
}

function selectViatMapOption(noSoal, idUjianPeserta, idSoal, type, optionId, optionText, optionIndex) {
    // Update drop zone sesuai tipe (claim, ground, atau warrant)
    const zoneId = type === 'ground' ? `ground_zone_${idSoal}` :
        type === 'warrant' ? `warrant_zone_${idSoal}` :
            `claim_zone_${idSoal}`;
    const zone = document.getElementById(zoneId);
    if (zone) {
        zone.innerHTML = `<p class="mb-0">${optionText}</p>`;
    }

    // Hide selected card
    let cardElement = document.getElementById(`opt_${noSoal}_${optionIndex}`);
    if (!cardElement) {
        cardElement = document.querySelector(`#opsiSoalContainer .draggable[data-option-index="${optionIndex}"]`);
    }
    if (cardElement) {
        cardElement.style.opacity = '0.3';
        cardElement.style.pointerEvents = 'none';
    }

    // Update dataSoal untuk viatmap tracking
    if (type === 'ground') {
        soals[noSoal].jawaban.ground = optionId;
    } else if (type === 'warrant') {
        soals[noSoal].jawaban.warrant = optionId;
    } else if (type === 'claim') {
        soals[noSoal].jawaban.claim = optionId;
    }

    // Save log to viatmap sistem
    const currentTime = $("#timer").text();
    saveLog(
        type === 'claim' ? 'claim_selected' : type === 'ground' ? 'ground_selected' : 'warrant_selected',
        optionId,
        zoneId,
        currentTime,
        optionText,
        null,
        soals[noSoal].jawaban.ground,
        soals[noSoal].jawaban.warrant
    );
}
