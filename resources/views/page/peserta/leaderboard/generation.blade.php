@extends('layouts.app')
@section('content')
    <section class="section">
        <section class="section-body">
            <div class="leaderboard-all d-flex gap-3">
                <div class="sidebar-leaderboard text-center mx-auto col-lg-3">
                    <div class="box top1 card card-body py-4">
                        <div class="leader-avatar-img mb-1 mx-auto">
                            <span class="crown">👑</span>
                            <img src="{{ asset('assets/img/avatars/avatar-point-120-1.png') }}" alt="Avatar"
                                class="rounded-circle">
                        </div>
                        <br>
                        <span class="medal">🥇</span>
                        <h3>murid 1</h3>
                        <p>Class: <b>3B</b> </p>
                        <p>Total XP + Point: <b>0</b> </p>
                        <p>Fastest Record Time: <b>10</b> </p>
                    </div>
                    {{-- @if ($top1)
                        <div class="box top1">
                            <div class="leader-avatar-img mb-2">
                                <span class="crown">👑</span>
                                <img src="{{ asset('storage/' . $top1->avatar_picture) }}" alt="Avatar"
                                    class="rounded-circle">
                            </div>
                            <br>
                            <span class="medal">🥇</span>
                            <h3>{{ strtoupper($top1->nama) }}</h3>
                            <p>Class: <b>{{ $top1->class }}</b></p>
                            <p>Total XP + Point: <b>{{ $top1->total_xp_point }}</b></p>
                            <p>Fastest Record Time: <b>{{ $top1->total_alokasi_waktu }}</b></p>
                        </div>
                    @endif
                    @if ($top2)
                        <div class="box top2">
                            <span class="medal">🥈</span>
                            <h3>{{ strtoupper($top2->nama) }}</h3>
                            <p>Class: <b>{{ $top2->class }}</b></p>
                            <p>Total XP + Point: <b>{{ $top2->total_xp_point }}</b></p>
                            <p>Fastest Record Time: <b>{{ $top2->total_alokasi_waktu }}</b></p>
                        </div>
                    @endif

                    @if ($top3)
                        <div class="box top3">
                            <span class="medal">🥉</span>
                            <h3>{{ strtoupper($top3->nama) }}</h3>
                            <p>Class: <b>{{ $top3->class }}</b></p>
                            <p>Total XP + Point: <b>{{ $top3->total_xp_point }}</b></p>
                            <p>Fastest Record Time: <b>{{ $top3->total_alokasi_waktu }}</b></p>
                        </div>
                    @endif --}}
                </div>

                <div class="col-lg-9">
                    <div class="leaderboard card card-body p-0">
                        <header>
                            <h1>Leader Board</h1>
                            <nav class="nav-leaderboard">
                                <a href="/peserta/leaderboard/class">Class</a>
                                <a href="/peserta/leaderboard/generation" class="active">Generation</a>
                                <a href="/peserta/leaderboard/global">Global</a>
                                {{-- <div class="help-button mx-3">
                                    <i class="fas fa-trophy help-icon"></i>
                                    <span class="tooltip">Your Rank : {{ $myRank}}</span>
                                </div> --}}
                            </nav>
                        </header>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th class="rank">Rank</th>
                                        <th class="username">Name</th>
                                        <th class="xp_point">XP</th>
                                        <th class="xp_point">Point</th>
                                        <th class="xp_point">Total</th>
                                        <th class="xp_point">Record Time (SC)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="rank">1</td>
                                        <td class="username">murid 1</td>
                                        <td class="xp_point">0</td>
                                        <td class="xp_point">10</td>
                                        <td class="xp_point">15</td>
                                        <td class="xp_point">20</td>
                                    </tr>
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
