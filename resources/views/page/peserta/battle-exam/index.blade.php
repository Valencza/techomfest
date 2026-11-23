@extends('layouts.app')
@section('content')
    <section class="section">
        <section class="section-body">
            <div class="white-box" style="height: 75vh">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <p class="fs-5">Battle Exam</p>

                        @foreach ($battleExam_material as $battleExam)
                            <div class="battle-row d-flex justify-content-between mb-2">
                                <p class="mb-0">{{ $battleExam->name }}</p>
                                <button
                                    onclick="showViatMapConfirmation('{{ URL::to('peserta/ujian/viatmap/' . ($battleExam->ujian_peserta ? $battleExam->ujian_peserta->id : '')) }}')"
                                    class="btn btn-start-battle btn-sm"
                                    {{ is_null($battleExam->ujian_peserta) || $battleExam->ujian_peserta->status === 2 ? 'disabled' : '' }}>
                                    Start
                                </button>


                                {{-- <button class="btn btn-sm">Start</button> --}}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </section>

    <link rel="stylesheet" href="{{ asset('assets/css/exp_point/style_index.css') }}">
    <script src="{{ asset('assets/js/peserta/battleExamCountdown.js') }}"></script>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            const countdownContainer = $('.right-col')
            const battleExam = {!! json_encode($battleExam_material) !!}
            console.log(battleExam);
            battleExamCountdown(countdownContainer, battleExam);

            let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";
            initialize(getLocalization);
        })

        function showViatMapConfirmation(url) {
            Swal.fire({
                title: `${window.translations["viat map confirm"]}`,
                html: `
                        <form id="viatMapForm" action="${url}" method="get" target="_blank">
                            <div class="checkbox-container">
                                <label><input type="checkbox" name="confident" id="confident"> ${window.translations['confident']} </label>
                                <label><input type="checkbox" name="feedback" id="feedback"> Feedback</label>
                                <label><input type="checkbox" name="connection" id="connection"> ${window.translations['connection']} </label>
                            </div>
                        </form>
                    `,
                showCancelButton: true,
                confirmButtonText: `${window.translations["submit"]}`,
                cancelButtonText: `${window.translations["cancel"]}`,
                didOpen: () => {
                    // $('#confident, #feedback, #connection').on('change', function() {
                    //     if (this.id === 'connection') {
                    //         if ($('#connection').prop('checked')) {
                    //             $('#confident').prop('disabled', false);
                    //         } else {
                    //             $('#confident').prop('checked', false)
                    //             $('#confident').prop('disabled', true);
                    //         }
                    //     }
                    // });
                },
                preConfirm: () => {
                    const form = document.getElementById('viatMapForm');
                    const confident = form.querySelector('input[name="confident"]').checked;
                    const feedback = form.querySelector('input[name="feedback"]').checked;
                    const connection = form.querySelector('input[name="connection"]').checked;

                    localStorage.setItem('viatMapConfident', confident);
                    localStorage.setItem('viatMapFeedback', feedback);
                    localStorage.setItem('viatMapConnection', connection);

                    form.submit();
                }
            });

        }
    </script>
@endsection
