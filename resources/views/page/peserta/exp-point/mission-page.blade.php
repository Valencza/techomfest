<div class="content-container d-none" id="mission-container">
    {{-- <div class="level-container">
        <div class="purple-box">
            <h6>{{ __('gamification.mission') }}</h6>
        </div>
        <div class="help-button mx-3">
            <i class="fas fa-question-circle help-icon"></i>
            <span class="tooltip">Complete this task to collect valuable XP points and
                improve your skills!</span>
        </div>
    </div> --}}
    @foreach ($missions as $mission)
        <div class="achievement-item">
            <div class="row align-items-center">
                <div class="col-8">
                    <span><b>{{ $mission->mission_description }}</b></span>
                    <br>
                    <span>{{ __('material') }}: {{ $mission->material->name }}</span>
                </div>
                <div class="col-4">
                    <form action="{{ route('peserta.exp-point.claimed') }}" method="post">
                        @csrf
                        <input type="text" name="id" value="mission-{{ $mission->user_mission }}" hidden>
                        @if ($mission->achieved === 0)
                            <button class="btn-claim" type="button" disabled>Keep Going!</button>
                        @elseif ($mission->achieved === 1 && $mission->is_claimed === 0)
                            <button class="btn-claim" type="submit">{{ __('claim') }} Now!</button>
                        @else
                            <button class="btn-claim claimed" type="button">Completed!</button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
