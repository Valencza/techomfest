@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .pt-root { font-family: 'Inter', sans-serif; }

    /* Sticky timer bar */
    .pt-timer-bar {
        position: sticky; top: 0; z-index: 100;
        display: flex; align-items: center; justify-content: space-between;
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 12px; padding: 12px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 12px rgba(83,74,183,.08);
    }
    .pt-timer-label { font-size: 13px; font-weight: 600; color: #9d99c4; }
    #timer {
        font-size: 28px; font-weight: 800; color: #534ab7;
        font-variant-numeric: tabular-nums; letter-spacing: -1px;
        font-family: 'Inter', sans-serif;
    }
    #timer.text-danger { color: #dc2626 !important; }

    /* Question card */
    .pt-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 14px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.06);
        margin-bottom: 16px;
    }
    .pt-card-header {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 20px; background: #faf9ff;
        border-bottom: 1px solid #f0edfb;
    }
    .pt-soal-num {
        font-size: 13px; font-weight: 700; color: #16143a;
    }
    .pt-poin-badge {
        display: inline-flex; align-items: center;
        background: #ede9ff; color: #534ab7;
        border-radius: 6px; padding: 2px 9px;
        font-size: 12px; font-weight: 700;
    }
    .pt-poin-badge.warn { background: #fef9c3; color: #a16207; }
    .pt-status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        border-radius: 100px; padding: 3px 10px;
        font-size: 11.5px; font-weight: 600; margin-left: auto;
    }
    .pt-status-done    { background: #dcfce7; color: #15803d; }
    .pt-status-pending { background: #f3f4f6; color: #6b7280; }

    .pt-card-body { padding: 18px 20px; }
    .pt-question {
        font-size: 15px; color: #16143a; line-height: 1.7;
        font-weight: 500; margin-bottom: 16px;
    }

    /* Option labels */
    .opsi-label {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 11px 14px; border: 1.5px solid #e2dff5;
        border-radius: 10px; cursor: pointer;
        transition: all .15s; margin-bottom: 8px;
        font-size: 14px; color: #374151; font-family: 'Inter', sans-serif;
    }
    .opsi-label:last-child { margin-bottom: 0; }
    .opsi-label:hover { border-color: #534ab7; background: #f8f7ff; }
    .opsi-label.border-success { border-color: #22c55e !important; background: #f0fdf4 !important; color: #15803d; }
    .opsi-label input[type="radio"] {
        accent-color: #534ab7; width: 16px; height: 16px;
        flex-shrink: 0; margin-top: 2px; cursor: pointer;
    }

    /* Submit button */
    .pt-submit-wrap { display: flex; justify-content: flex-end; margin-bottom: 28px; }
    .pt-btn-submit {
        display: inline-flex; align-items: center; gap: 8px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 12px; padding: 13px 32px;
        font-family: 'Inter', sans-serif; font-size:15px; font-weight: 700;
        cursor: pointer; transition: all .2s;
    }
    .pt-btn-submit:hover { background: #3f36a0; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(83,74,183,.28); }

    /* Modals */
    .pt-modal .modal-content { border-radius: 16px; border: 1px solid #ebe8f8; font-family: 'Inter', sans-serif; }
    .pt-modal .modal-header { background: #faf9ff; border-bottom: 1px solid #f0edfb; border-radius: 16px 16px 0 0; padding: 16px 22px; }
    .pt-modal .modal-title { font-size: 16px; font-weight: 700; color: #16143a; }
    .pt-modal .modal-body { padding: 20px 22px; font-size: 14px; color: #6b7280; line-height: 1.7; }
    .pt-modal .modal-footer { background: #faf9ff; border-top: 1px solid #f0edfb; border-radius: 0 0 16px 16px; padding: 14px 22px; }
    .pt-modal-danger .modal-header { background: #fef2f2; border-color: #fecaca; }
    .pt-modal-danger .modal-title { color: #dc2626; }
    .pt-btn-cancel { display:inline-flex; align-items:center; background:#fff; color:#6b7280; border:1.5px solid #e2dff5; border-radius:9px; padding:9px 18px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600; cursor:pointer; transition:all .2s; }
    .pt-btn-cancel:hover { border-color:#9ca3af; background:#f9fafb; }
    .pt-btn-confirm { display:inline-flex; align-items:center; gap:6px; background:#534ab7; color:#fff; border:none; border-radius:9px; padding:9px 20px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600; cursor:pointer; transition:all .2s; }
    .pt-btn-confirm:hover { background:#3f36a0; }
    .pt-btn-danger { display:inline-flex; align-items:center; background:#dc2626; color:#fff; border:none; border-radius:9px; padding:9px 20px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600; cursor:pointer; transition:all .2s; }
    .pt-btn-danger:hover { background:#b91c1c; }
</style>

<div class="pt-root">

    {{-- Timer bar --}}
    <div class="pt-timer-bar">
        <span class="pt-timer-label">{{ __('Sisa Waktu') }}</span>
        <span id="timer">{{ gmdate('i:s', $durasiDetik) }}</span>
    </div>

    <form id="form-test" method="POST" action="{{ route('peserta.test.submit', $sesi->id) }}">
        @csrf
        <input type="hidden" name="timeout" id="input-timeout" value="0">

        @foreach ($soals as $soal)
            @php $sudahDijawab = isset($jawabanSebelumnya[$soal->id]) && $jawabanSebelumnya[$soal->id]; @endphp
            <div class="pt-card" id="soal-{{ $soal->id }}">
                <div class="pt-card-header">
                    <span class="pt-soal-num">{{ __('Soal') }} {{ $soal->urutan }}</span>
                    <span class="pt-poin-badge {{ $soal->bobot == 1 ? '' : 'warn' }}">
                        {{ __('Poin') }} {{ $soal->bobot }}
                    </span>
                    <span class="pt-status-badge {{ $sudahDijawab ? 'pt-status-done' : 'pt-status-pending' }}"
                          id="status-{{ $soal->id }}">
                        <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                        {{ $sudahDijawab ? __('Sudah dijawab') : __('Belum dijawab') }}
                    </span>
                </div>
                <div class="pt-card-body">
                    <p class="pt-question">{{ $soal->pertanyaan }}</p>
                    <div>
                        @foreach ($soal->opsiJawabans as $opsi)
                            @php $dipilih = isset($jawabanSebelumnya[$soal->id]) && $jawabanSebelumnya[$soal->id] == $opsi->id; @endphp
                            <label class="opsi-label {{ $dipilih ? 'border-success' : '' }}"
                                   id="label-{{ $soal->id }}-{{ $opsi->id }}"
                                   style="cursor:pointer;">
                                <input type="radio"
                                       name="jawaban[{{ $soal->id }}]"
                                       value="{{ $opsi->id }}"
                                       class="form-check-input flex-shrink-0"
                                       {{ $dipilih ? 'checked' : '' }}
                                       onchange="tandaiDijawab({{ $soal->id }}, {{ $opsi->id }})">
                                <span>{{ $opsi->teks_opsi }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <div class="pt-submit-wrap">
            <button type="button" class="pt-btn-submit" onclick="konfirmasiSubmit()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {{ __('Kumpulkan Jawaban') }}
            </button>
        </div>
    </form>

    {{-- Modal Konfirmasi --}}
    <div class="modal fade pt-modal" id="modalSubmit" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Kumpulkan Jawaban?') }}</h5>
                </div>
                <div class="modal-body">
                    {{ __('Pastikan semua soal sudah dijawab. Jawaban tidak bisa diubah setelah dikumpulkan.') }}
                </div>
                <div class="modal-footer" style="gap:8px">
                    <button type="button" class="pt-btn-cancel" data-bs-dismiss="modal">{{ __('cancel') }}</button>
                    <button type="button" class="pt-btn-confirm" onclick="submitForm(false)">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        {{ __('Ya, Kumpulkan') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Timeout --}}
    <div class="modal fade pt-modal pt-modal-danger" id="modalTimeout" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Waktu Habis!') }}</h5>
                </div>
                <div class="modal-body">
                    {{ __('Waktu pengerjaan telah habis. Jawaban yang sudah kamu isi akan disimpan otomatis.') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="pt-btn-danger" onclick="submitForm(true)">{{ __('OK') }}</button>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@section('js')
<script>
    let sisaDetik      = {{ $durasiDetik }};
    const timerEl      = document.getElementById('timer');
    const inputTimeout = document.getElementById('input-timeout');

    const timerInterval = setInterval(function () {
        sisaDetik--;
        const menit = Math.floor(sisaDetik / 60).toString().padStart(2, '0');
        const detik = (sisaDetik % 60).toString().padStart(2, '0');
        timerEl.textContent = menit + ':' + detik;
        if (sisaDetik <= 60) { timerEl.classList.remove('text-primary'); timerEl.classList.add('text-danger'); }
        if (sisaDetik <= 0) { clearInterval(timerInterval); autoSubmit(); }
    }, 1000);

    function autoSubmit() {
        const modalSubmit = bootstrap.Modal.getInstance(document.getElementById('modalSubmit'));
        if (modalSubmit) modalSubmit.hide();
        const modalTimeout = new bootstrap.Modal(document.getElementById('modalTimeout'));
        modalTimeout.show();
    }

    function konfirmasiSubmit() {
        const modal = new bootstrap.Modal(document.getElementById('modalSubmit'));
        modal.show();
    }

    function submitForm(isTimeout) {
        clearInterval(timerInterval);
        inputTimeout.value = isTimeout ? '1' : '0';
        document.getElementById('form-test').submit();
    }

    const idSesi    = {{ $sesi->id }};
    const saveUrl   = '{{ route('peserta.test.saveJawaban') }}';
    const csrfToken = '{{ csrf_token() }}';

    function tandaiDijawab(soalId, opsiId) {
        const soalCard = document.getElementById('soal-' + soalId);
        soalCard.querySelectorAll('.opsi-label').forEach(function (label) {
            label.classList.remove('border-success');
        });
        const selectedLabel = document.getElementById('label-' + soalId + '-' + opsiId);
        if (selectedLabel) selectedLabel.classList.add('border-success');
        const badge = document.getElementById('status-' + soalId);
        if (badge) {
            badge.innerHTML = '<svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg> Sudah dijawab';
            badge.className = 'pt-status-badge pt-status-done';
        }
        fetch(saveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ id_sesi: idSesi, id_soal: soalId, id_opsi: opsiId })
        }).catch(function (err) { console.error('Gagal menyimpan jawaban:', err); });
    }
</script>
@endsection