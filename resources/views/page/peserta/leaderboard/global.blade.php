@extends('layouts.app')
@section('content')
    <section class="section">
        <section class="section-body">
            <div class="battle-exam-notif {{ count($battleExam) === 0 ? 'd-none' : '' }}">
                <div class="alert alert-dismissible fade show" role="alert">
                    <strong>{{ __("gamification.top 5 alert") }}!</strong> {{ __("gamification.ikuti alert") }} <a href="\peserta\ujian\">Battle Exam</a> {{ __("gamification.earn point alert") }}
                    <button type="button" class="close-btn" data-bs-dismiss="alert" aria-label="Close"><i
                            class='bx bx-x bx-sm'></i></button>
                </div>
            </div>
            <div class="leaderboard-all d-flex gap-3">
                <div class="sidebar-leaderboard text-center mx-auto col-lg-3">
                    <div class="box top1">
                        <div class="leader-avatar-img mb-1 mx-auto">
                            <span class="crown">{{ $userRank === 1 ? '👑' : '' }}</span>
                            <img src="{{ asset('assets/img/' . ($profile && $profile->avatar ? $profile->avatar->avatar_picture : 'avatars/avatar-1.png')) }}" alt="Avatar"
                                class="rounded-circle">
                        </div>
                        <br>
                        <span class="medal">
                            @if ($userRank === 1)
                                🥇
                            @elseif ($userRank === 2)
                                🥈
                            @elseif ($userRank === 3)
                                🥉
                            @endif
                        </span>
                        <h3 class="mt-3 text-capitalize">{{ $user->nama }}</h3>
                        <p>{{ __("kelas") }}: <b>{{ $user->level }}</b> </p>
                        <p>{{ __("gamification.total xp") }}: <b>{{ $profile ? $profile->current_xp : 0 }}</b> </p>
                        <p>{{ __("gamification.fastest time") }}: <b>{{ $fastestTime }} SC</b> </p>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="leaderboard card card-body p-0">
                        <header>
                            <div class="d-flex top3-container ms-0 gap-3 mx-auto justify-content-center">
                                <div class="top3-frame">
                                    <p>2</p>
                                    <img src="{{ asset('assets/img/' . ($datas[1]->avatar_picture ? $datas[1]->avatar_picture : 'avatars/avatar-1.png'))}}" alt="">
                                    <p class="mb-1 name">
                                        <span>{{ $datas[1]->nama }}</span> <br>
                                    </p>

                                    <span class="tooltip">Rank 2: <br> {{ $datas[1]->nama }}</span>
                                </div>
                                <div class="top3-frame">
                                    <p>1</p>
                                    <img src="{{ asset('assets/img/' . ($datas[0]->avatar_picture ? $datas[0]->avatar_picture : 'avatars/avatar-1.png')) }}" alt="">
                                    <p class="name">
                                        <span>{{ $datas[0]->nama }}</span>
                                    </p>

                                    <span class="tooltip">Rank 1: <br> {{ $datas[0]->nama }}</span>
                                </div>
                                <div class="top3-frame">
                                    <p>3</p>
                                    <img src="{{ asset('assets/img/' . ($datas[2]->avatar_picture ? $datas[2]->avatar_picture : 'avatars/avatar-1.png')) }}" alt="">
                                    <p class="mb-1 name">
                                        <span>{{ $datas[2]->nama }}</span>
                                    </p>

                                    <span class="tooltip">Rank 3: <br> {{ $datas[2]->nama }}</span>
                                </div>
                            </div>
                            <nav class="nav-leaderboard d-flex justify-content-between px-4">
                                <a style="color: rgba(0, 0, 0, 0.743)">{{ __("gamification.leaderboard") }}</a>
                                <div class="leaderboard-menu">
                                    <a href="/peserta/leaderboard/class">{{ __("kelas") }}</a>
                                    {{-- <a href="/peserta/leaderboard/generation">Generation</a> --}}
                                    <a href="/peserta/leaderboard/global" class="active">Global</a>
                                    {{-- <div class="help-button mx-3">
                                        <i class="fas fa-trophy help-icon"></i>
                                        <span class="tooltip">Your Rank : {{ $myRank}}</span>
                                    </div> --}}
                                </div>
                            </nav>
                        </header>
                        <div class="table-responsive">
                            <div class="userRank-container">
                                <p class="fs-6 ms-2 fw-bold">{{ __("gamification.my rank") }}:</p>
                                <table class="thisUserRank">
                                    <tr>
                                        <td class="rank">{{ $userRank }}</td>
                                        <td class="username">{{ $dataUserRank->nama }}</td>
                                        <td class="xp_point">{{ $dataUserRank->current_xp }}</td>
                                        <td class="xp_point">{{ $dataUserRank->totalStep }}</td>
                                        <td class="xp_point">{{ $dataUserRank->timeTotal }}</td>
                                        <td class="xp_point">{{ $dataUserRank->practiceTotal }}</td>
                                    </tr>
                                </table>
                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th class="rank">Rank</th>
                                        <th class="username">{{ __("nama") }}</th>
                                        <th class="xp_point">{{ __("gamification.xp point") }}</th>
                                        <th class="xp_point">{{ __("gamification.total step") }}</th>
                                        <th class="xp_point">{{ __("gamification.record time") }}</th>
                                        <th class="xp_point">{{ __("gamification.record practice") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($datas as $i => $data)
                                        <tr>
                                            <td class="rank">{{ $i + 1 }}</td>
                                            <td class="username">{{ $data->nama }}</td>
                                            <td class="xp_point">{{ $data->current_xp }}</td>
                                            <td class="xp_point">{{ $data->totalStep }}</td>
                                            <td class="xp_point">{{ $data->timeTotal }}</td>
                                            <td class="xp_point">{{ $data->practiceTotal }}</td>
                                        </tr>
                                    @endforeach
                                    {{-- @foreach ($other as $index => $user)
                                        <tr>
                                            <td class="rank">{{ $index + 1 }}</td>
                                            <td class="username">{{ strtoupper($user->nama) }}</td>
                                            <td class="xp_point">{{ $user->current_xp }} </td>
                                            <td class="xp_point">{{ $user->current_point }} </td>
                                            <td class="xp_point">{{ $user->total_xp_point }} </td>
                                            <td class="xp_point">{{ $user->total_alokasi_waktu }} </td>
                                        </tr>
                                    @endforeach --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <link rel="stylesheet" href="{{ asset('assets/css/leaderboard/style_leaderboard.css') }}">
@endsection
