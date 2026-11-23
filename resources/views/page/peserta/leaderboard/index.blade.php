@extends('layouts.app')
@section('content')
    <section class="section">
        <section class="section-body">
            <div class="leaderboard-all d-flex gap-3">
                <div class="sidebar-leaderboard text-center mx-auto col-lg-3">
                    <div class="box top1">
                        <div class="sidebar-avatar-img mb-1 mx-auto">
                            <span class="crown d-none"><img src="{{ asset('assets/img/leaderboard-accessories/crown.png') }}"
                                    alt=""></span>

                            {{-- User Avatar --}}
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

                            <span class="medal">
                                <span id="medal-1" class="d-none"> <img
                                        src="{{ asset('assets/img/leaderboard-accessories/medal-1.png') }}" alt="">
                                </span>
                                <span id="medal-2" class="d-none"> <img
                                        src="{{ asset('assets/img/leaderboard-accessories/medal-2.png') }}" alt="">
                                </span>
                                <span id="medal-3" class="d-none"> <img
                                        src="{{ asset('assets/img/leaderboard-accessories/medal-3.png') }}" alt="">
                                </span>
                            </span>
                        </div>
                        <h3 class="mt-5 text-capitalize">{{ $user->nama }}</h3>
                        <p class="sidebar-text-content mb-2" id="user-rank">Rank: <b></b></p>
                        {{-- <p class="sidebar-text-content mb-2">{{ __('kelas') }}: <b>{{ $user->level }}</b> </p> --}}
                        <p class="sidebar-text-content mb-2 d-flex justify-content-between" id="user-step">
                            {{ __('gamification.steps') }}: <b></b> </p>
                        <p class="sidebar-text-content mb-2 d-flex justify-content-between" id="user-time">
                            {{ __('gamification.record time') }}: <b></b> </p>
                        <p class="sidebar-text-content mb-2 d-flex justify-content-between" id="user-practice">
                            {{ __('gamification.record practice') }}: <b></b> </p>
                        <p class="sidebar-text-content mb-2 d-flex justify-content-between" id="user-point">
                            <span class="title-point"></span> <b></b>
                        </p>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="leaderboard card card-body p-0">
                        <header>
                            <div class="d-flex top3-container ms-0 gap-3 mx-auto justify-content-center"></div>

                            <div class="nav-leaderboard py-3 px-1 text-center">
                                <div class="container">
                                    <div class="row">
                                        <div
                                            class="col-md-6 d-flex justify-content-center justify-content-md-start mb-3 mb-md-0">
                                            <a style="color: rgba(0, 0, 0, 0.743)">{{ __('gamification.leaderboard') }}</a>
                                        </div>
                                        <div
                                            class="col-md-6 d-flex justify-content-center justify-content-md-end align-items-center leaderboard-menu">
                                            <a href="" id="class" class="active">{{ __('kelas') }}</a>
                                            <a href="" id="global">Global</a>
                                            <a href="" id="generation">Generation</a>
                                            {{-- <div class="help-button mx-3">
                                                <i class="fas fa-trophy help-icon"></i>
                                                <span class="tooltip">Your Rank : {{ $myRank}}</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </header>
                        <div class="table-responsive">
                            <div class="material-container">
                                <p class="fs-6 ms-2 fw-bold">Material:</p>
                                <div class="position-relative">
                                    {!! Form::select('materials', [], old('materials'), [
                                        'class' => 'nav-form this-material',
                                        'required' => 'required',
                                        'id' => 'materials-selected',
                                        'onchange' => 'fetchRankData()',
                                    ]) !!}
                                    <i class="bx bxs-chevron-down position-absolute"
                                        style="right: 15px; top: 50%; transform: translateY(-50%);" id="dropdown-icon"></i>
                                </div>
                            </div>
                            {{-- <div class="userRank-container">
                                    <p class="fs-6 ms-2 fw-bold">{{ __('gamification.my rank') }}:</p>
                                    <table class="thisUserRank">
                                        <tr></tr>
                                    </table>
                                </div> --}}
                            <table id="table-rank">
                                <thead>
                                    <tr>
                                        <th class="rank">Rank</th>
                                        <th class="username">{{ __('nama') }}</th>
                                        <th class="xp_point text-center" id="th-point"></th>
                                        <th class="xp_point">{{ __('gamification.record practice') }}</th>
                                        <th class="xp_point">{{ __('gamification.level') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <link rel="stylesheet" href="{{ asset('assets/css/leaderboard/style_leaderboard.css') }}">
    <script src="{{ asset('assets/js/peserta/leaderboard.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const leaderboardMenu = $(".leaderboard-menu a");
            const dataMaterials = {!! json_encode($materials) !!}

            // Ambil ID menu yang aktif pertama kali dan set ke URL
            const initialActive = leaderboardMenu.filter('.active').attr('id');
            updateURLParam('type', initialActive);
            renderMaterials($(this).attr('id'), dataMaterials);

            leaderboardMenu.on("click", function(e) {
                e.preventDefault(); // biar nggak ada efek default dari anchor tag
                leaderboardMenu.removeClass('active');
                $(this).addClass('active');

                updateURLParam('type', $(this).attr('id'));
                renderMaterials($(this).attr('id'), dataMaterials);
            });
        });
    </script>
@endsection
