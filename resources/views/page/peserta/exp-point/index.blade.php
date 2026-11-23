@extends('layouts.app')
@section('content')
    <section class="section">
        @foreach ($ujianData as $i => $ujian)
            <div class="battle-exam-notif">
                <div class="alert alert-dismissible fade show d-flex justify-content-between align-items-center"
                    role="alert">
                    <div>⚔️ Battle Exam dimulai dalam: <strong id="countdown" class="battle-countdown"></strong></div>
                    <a href="{{ route('peserta.ujian.index') }}" id="join-battle" class="btn btn-sm">Join Now</a>
                    <button type="button" class="close-btn" data-bs-dismiss="alert" aria-label="Close"><i
                            class='bx bx-x'></i></button>
                </div>
            </div>
        @endforeach
        <section class="section-body">
            <div class="white-box">
                <div class="row justify-content-center">
                    <!-- Bagian Avatar dan Status -->
                    <div class="col-lg-3 text-center mx-auto">
                        <div class="avatar-container mt-5 mb-4" data-bs-toggle="modal" data-bs-target="#avatarChange">
                            @php
                                $avatarSrc = asset('assets/img/avatar-1.png');
                                if (!empty($profile)) {
                                    if ($profile->avatar_id && !$profile->custom_avatar) {
                                        $avatarSrc = asset('assets/img/' . $profile->avatar->avatar_picture);
                                    } elseif (!$profile->avatar_id && $profile->custom_avatar) {
                                        $avatarSrc = asset('assets/img/' . $profile->custom_avatar);
                                    }
                                }
                            @endphp

                            <img src="{{ $avatarSrc }}" class="rounded-circle"
                                style="width: 100%; height: 100%; object-fit: cover;">

                            <!-- Frame -->
                            <img id="frameOverlay"
                                src="{{ $profile->frame ? asset('assets/img/' . $profile->frame->frame_picture) : '' }}"
                                class="position-absolute top-0 start-0 {{ !$profile->frame ? 'd-none' : '' }}"
                                style="width: 100%; height: 100%; pointer-events: none;">

                            <div class="edit-icon">
                                <i class='bx bx-edit'></i>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="title-box">
                                <h4>{{ !empty($profile) ? $profile->level->title->title_name : 'Level Title' }}</h4>
                            </div>
                        </div>
                        <div class="badge-circles my-2">
                            @foreach ($badges as $badge)
                                <div class="help-button">
                                    <img src="{{ asset('assets/img/' . $badge->badge_picture) }}" alt="Badge"
                                        class="rounded-circle"
                                        style="{{ $userBadges->contains('badge_id', $badge->id) ? '' : 'filter: grayscale(100%)' }}">
                                    <span class="tooltip">{{ $badge->badge_name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-9">
                        <div class="profile-card">
                            <div class="d-flex justify-content-between justify-items-center">
                                <h3 class="fw-bold mb-1 text-capitalize" style="color: rgba(0, 0, 0, 0.743);">
                                    {{ $user->nama }}</h3>
                                <span class="purple-box"
                                    style="color: rgba(0, 0, 0, 0.743);">{{ !empty($profile) ? $profile->level->level_name : 'Level ' }}
                                </span>
                            </div>
                            <p style="color: rgba(0, 0, 0, 0.743);">
                                @if (empty($profile))
                                    {{ __('gamification.profile null') }}
                                @elseif (!$nextLevel && $remainingXp > $profile->level->require_xp)
                                    {{ __('gamification.highest level') }}
                                @elseif (!$nextLevel)
                                    {{ $profile->level->require_xp - $remainingXp . ' ' . __('gamification.xp until complete') }}
                                @else
                                    {{ $profile->level->require_xp - $remainingXp . ' ' . __('gamification.xp until level') . ' ' . $nextLevel->level_name }}
                                @endif

                            </p>
                            {{-- XP Point Bar --}}
                            <div class="xp-bar-container">
                                <div class="xp-bar"
                                    style="width: {{ !empty($profile) ? (round($remainingXp) / $profile->level->require_xp) * 100 : 0 }}%; max-width: 100%;">
                                </div>
                                <span class="xp-text"><b>
                                        @if (!empty($profile))
                                            @if ($profile->title_id == 1)
                                                {{ $profile->current_xp }}/
                                                {{ $profile->title->required_xp }}
                                            @else
                                                {{ $remainingXp }}/{{ $profile->level->require_xp }}
                                            @endif
                                        @else
                                            0/0
                                        @endif
                                    </b></span>
                                <span class="xp-label"><b>XP Point</b></span>
                            </div>

                            {{-- Star Bar --}}
                            <div class="xp-bar-container">
                                <div class="xp-bar"
                                    style="width: {{ !empty($profile) ? (round($profile->star) / $starForBadge) * 100 : 0 }}%; max-width: 100%;">
                                </div>
                                <span class="xp-text"><b>
                                        @if (!empty($profile) || !empty($starForBadge))
                                            {{ $profile->star }}/{{ $starForBadge }}
                                        @else
                                            0/0
                                        @endif
                                    </b></span>
                                <span class="xp-label"><b>Star</b></span>
                            </div>

                            <div class="level-task my-4">
                                <div class="level-section">
                                    <div class="level-container gap-2">
                                        <select name="tab-pills" id="tab-pills" class="purple-box"
                                            onchange="changeContent()">
                                            <option value="achievement-history">Achievement History</option>
                                            <option value="mission">Mission</option>
                                            <option value="task">Task</option>
                                        </select>
                                    </div>

                                    {{-- Achievement History --}}
                                    @include('page.peserta.exp-point.achievement-histories-page', [
                                        'achievements' => $achievements,
                                        'achievementHistories' => $achievementHistories,
                                    ])

                                    {{-- Mission --}}
                                    @include('page.peserta.exp-point.mission-page', [
                                        'missions' => $missions,
                                    ])

                                    {{-- Task --}}
                                    @include('page.peserta.exp-point.task-page', [
                                        'tasks' => $tasks,
                                    ])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>

    {{-- Change Avatar --}}
    @include('page.peserta.exp-point.change-avatar-page', ['avatars' => $avatars, 'profile' => $profile])

    <link rel="stylesheet" href="{{ asset('assets/css/exp_point/style_index.css') }}">
    <script src="{{ asset('assets/js/peserta/battleExamCountdown.js') }}"></script>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            const countdownContainer = $('.battle-countdown');
            const ujian = {!! json_encode($ujianData) !!}

            battleExamCountdown(countdownContainer, ujian);
            changeContent();
        });

        function changeContent() {
            $(".content-container").each((index, item) => {
                $(item).addClass("d-none");
            });

            const tabPills = $('#tab-pills').val();
            $('#' + tabPills + '-container').removeClass('d-none');
        }
    </script>
@endsection
