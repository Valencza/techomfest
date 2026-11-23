<div class="content-container d-none" id="achievement-history-container">
    {{-- <div class="level-container">
        <div class="purple-box">
            <h6>Achievement History</h6>
        </div>
        <div class="help-button mx-3">
            <i class="fas fa-question-circle help-icon"></i>
            <span class="tooltip">Complete this task to collect valuable XP points and
                improve your skills!</span>
        </div>
    </div> --}}
    @foreach ($achievements as $i => $achievement)
        <div class="achievement-item modal-toggle d-flex" data-bs-toggle="modal"
            data-bs-target="#detailHistory-{{ $i }}"
            style="cursor: pointer">
            <div style="flex: 1;">
                <span><b>{{ $achievement->material->name }}</b></span>
                <br>
                <span>{{ __('test') }}: {{ $achievement->nama_ujian }}</span>
            </div>
        </div>

        <div class="modal fade detailHistory" id="detailHistory-{{ $i }}"
            tabindex="-1" role="dialog" aria-labelledby="avatarChangeTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        {{-- <h5 class="modal-title">Detail Achievement History</h5> --}}
                        <div class="point-info" id="test-info">
                            <div class="btn-point fw-bold"
                                style="color: rgba(0, 0, 0, 0.743)">Detail Achievement
                                History</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="detail achievement-item header d-flex">
                            <div style="flex: 1;">
                                <span><b>Detail Test</b></span>
                            </div>
                            <div class="right-column-container">
                                <div class="right-column"><b>Steps</b></div>
                                <div class="right-column"><b>Times</b></div>
                                <div class="right-column"><b>Trial</b></div>
                                <div class="right-column"><b>XP Point</b></div>
                            </div>
                        </div>

                        @foreach ($achievementHistories->where('ujian_id', $achievement->ujian_id)->where('material_id', $achievement->material_id) as $history)
                            <div class="detail achievement-item d-flex">
                                <div style="flex: 1;">
                                    <div style="flex: 1;">
                                        <span><b>{{ $history->material->name }}</b></span>
                                        <br>
                                        <span>{{ __('test') }}:
                                            {{ $history->nama_ujian }}</span>
                                    </div>
                                </div>
                                <div class="right-column-container">
                                    <div class="right-column">
                                        <b>{{ $history->steps }}</b>
                                    </div>
                                    <div class="right-column">
                                        <b>{{ $history->time_total }}</b>
                                    </div>
                                    <div class="right-column">
                                        <b>#{{ $history->session }}</b>
                                    </div>
                                    <div class="right-column">
                                        <b>{{ $history->xp_point }}</b>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
