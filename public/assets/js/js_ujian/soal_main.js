$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

window.addEventListener("pageshow", function(event) {
    var historyTraversal = event.persisted ||
        (typeof window.performance != "undefined" &&
            window.performance.navigation.type === 2);

    if (historyTraversal) {
        window.location.reload();
    }
});

// function load_detikan(sisaWaktu) {
//     let waktu_harus_selesai = sisaWaktu;
//     let sisa_waktu = new Date().getTime() + (1000 * parseInt(waktu_harus_selesai));
//     $('#countdown').countdown(sisa_waktu, function(event) {
//         var totalHours = event.offset.totalDays * 24 + event.offset.hours;
//         $(this).html(event.strftime(totalHours + ':%M:%S'));
//     }).on('finish.countdown', function() {
//         alert('Waktu telah habis!');
//         selesai();
//     });
// }

function toggleSidebar() {
    if (openingSidebar) {
        $('#sidebar-toggle').html('<i class="bx bx-x"></i>');

        $('#sidebar-toggle')[0].parentElement.classList.replace('justify-content-start', 'justify-content-center');

        $('#countdown').removeClass('h3').addClass('h6');

        $('#layout-menu').animate({ width: '5rem' }, 1, function() {
            $('#layout-menu hr').css('width', '3rem');
            $('#layout-menu p').text('');
            $('#navigatorSoal div').css('grid-template-columns', 'repeat(1, 1fr)');
        });

        $('.layout-page').animate({ 'padding-left': '5rem' }, 1);

        if($('#back-button')){
            $('#back-button').css({
                'width': '1rem',
                'font-size': '.5rem',
            });
            $('#back-button').html('<i class="bx bx-arrow-back"></i>');
        }

        openingSidebar = false;
    } else {
        $('#sidebar-toggle').html('<i class="bx bx-menu"></i>');

        $('#sidebar-toggle')[0].parentElement.classList.replace('justify-content-center', 'justify-content-start');

        $('#countdown').addClass('h3').removeClass('h6');

        $('#layout-menu').animate({ width: '14rem' }, 1, function() {
            $('#layout-menu hr').css('width', '12rem');
            $('#layout-menu p').text('Navigator Questions');
            $('#navigatorSoal div').css('grid-template-columns', 'repeat(4, 1fr)');
        });

        $('.layout-page').animate({ 'padding-left': '14rem' }, 1);

        if($('#back-button')){
            $('#back-button').css({
                'width': '12rem',
                'font-size': '0.9375rem',
            });
            $('#back-button').html('Back');
        }

        openingSidebar = true;
    }
}

function swalCheckAnswerForNext(noSoal, total){
    const idOpsiKiri = $('#opsi_kiri_' + soals[noSoal].claim_id).val();
    const idOpsiKanan = $('#opsi_kanan_' + soals[noSoal].claim_id).val();
    console.log(idOpsiKanan);

    if (idOpsiKanan == '' || idOpsiKiri == ''){
        Swal.fire({
            title: `${window.translations["swal incomplete"]}`,
            text: `${window.translations["swal incomplete text"]}.`,
            icon: 'error',
            confirmButtonText: 'OK',
            customClass: {
                popup: 'large-notification',
                title: 'custom-title-alert'
            }
        });
        return false;
    }
    return true;
}

function swalCheckAnswerForNextScratch(noSoal, total) {
    const currentSoal = soalData[noSoal];

    if (!currentSoal) {
        console.error(`No data found for soal ${noSoal}`);
        return false;
    }

    const idOpsiKiri = currentSoal.ground;
    const idOpsiKanan = currentSoal.warrant;
    const claim = (total === 3) ? currentSoal.claim : null;

    if (idOpsiKanan === '' || idOpsiKiri === '' || (total === 3 && (claim === '' || claim === null))) {
        Swal.fire({
            title: `${window.translations["swal incomplete"]}`,
            text: `${window.translations["swal incomplete text"]}.`,
            icon: 'error',
            confirmButtonText: 'OK',
            customClass: {
                popup: 'large-notification',
                title: 'custom-title-alert'
            }
        });
        return false;
    }

    return true;
}

function swalCheckAnswerSummary(noSoal, showSwal = true) {
    const summary = ($(`#jawaban_soal${noSoal}`).val() || '').trim();

    if (summary === '') {
        if (showSwal) {
            Swal.fire({
                title: window.translations?.["swal incomplete"] ?? "Incomplete",
                text: window.translations?.["swal incomplete text"] ?? "Please fill in the summary first.",
                icon: 'error',
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'large-notification',
                    title: 'custom-title-alert'
                }
            });
        }
        return false;
    }
    return true;
}
