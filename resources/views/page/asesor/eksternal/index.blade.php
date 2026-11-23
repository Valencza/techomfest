@extends('layouts.app')

@section('content')
<div class="card">
    <h5 class="card-header">{{ __("Daftar Hasil Initial Test") }}
    <div class="card-body">
        {!! session('notif') !!}
        
        <a href="{{ route('asesor.eksternal.import') }}" class="btn btn-outline-success mb-2">{{ __('Import Nilai') }}</a>

        <div class="row d-flex justify-content-between">
                <div class="col-auto">
                    {{ $datas->withQueryString()->links() }}
                </div>
                
        <div class="row d-flex justify-content-end">
            <div class="col-auto row align-items-center">
                <div class="col-auto">
                    <label for="">{{ __("pencarian") }}</label>
                </div>
                <div class="col-auto">
                    <form action="" method="get">
                        <div class="col-auto input-group mb-3">
                            <input type="search" name="q" class="form-control" placeholder="{{ __("keyword") }}" value="{{ request('q') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="bx bx-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @php
            $classes = $datas->pluck('level')->unique();
        @endphp

        @foreach ($classes as $i => $class)
            <h5 class="{{ $i > 0 ? 'mt-4' : '' }}">{{ $class }}</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>{{ __("nama") }}</th>
                            <th>{{ __("nim") }}</th>
                            <th>{{ __("email") }}</th>
                            <th>{{ __("nilai initial test") }}</th>
                            <th>{{ __("date") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = $datas->firstItem(); @endphp
                        @foreach ($datas->where('level', $class) as $index => $item)
                            <tr>
                                <td>{{ $no }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->nomor_induk }}</td>
                                <td>{{ $item->email }}</td>
                                <td><strong>{{ number_format($item->inittest) }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') }}</td>
                            </tr>
                            @php $no++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
        
        <div class="d-flex justify-content-center mt-4">
            <nav>
                <ul class="pagination pagination-sm">
                    {{ $datas->links('pagination::bootstrap-4') }}
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection