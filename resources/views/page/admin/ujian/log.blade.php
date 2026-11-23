@extends('layouts.app')

@section('content')
<div class="card">
    <h5 class="card-header text-uppercase">{{ __("overlapping analysis") }}</h5>
    <div class="card-body">
        <div class="table-responsive mt-2">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="50%">{{ __("nama") }}</th>
                        <th width="20%">{{ __("duration") }}</th>
                        <th width="20%">{{ __("mistake") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @if ($dataLog->isNotEmpty())
                        @foreach ($dataLog as $item)
                            <tr>
                                <td>{{ $no }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->duration_hms ?? '00:00:00' }}</td>
                                <td>{{ $item->mistake_count }}</td>
                            </tr>
                            @php
                                $no++;
                            @endphp
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">{{ __("no data found") }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <br>
            @if($dataLogBack !== null && $data !== null)
            <!-- <a href="{{ route('admin.ujian.soal.analys', [$data->id, $dataLogBack->id_material]) }}" class="btn btn-outline-primary">{{ __("back") }}</a> -->
            <a href="{{ route('admin.ujian.soal.analys', [$data->id, $dataLogBack->id_material]) }}?kelas={{ $kelas }}&session={{ $session }}" class="btn btn-outline-primary">{{ __("back") }}</a>
            @else
            <a href="javascript:history.back()" class="btn btn-outline-primary">Back</a>
            @endif
        </div>
    </div>
</div>
@endsection
