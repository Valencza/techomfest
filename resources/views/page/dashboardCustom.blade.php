@extends('layouts.app')

@section('content')
    <div class="card">
        <h5 class="card-header">{{ __('Dashboard Custom Cluster') }}</h5>
        <div class="card-body">
            <div class="d-flex gap-4 align-items-center justify-content-start">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="flexCheck1" value="option1">
                    <label class="form-check-label" for="flexCheck1">Jumlah langkah</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="flexCheck2" value="option2">
                    <label class="form-check-label" for="flexCheck2">Waktu</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="flexCheck3" value="option3">
                    <label class="form-check-label" for="flexCheck3">Confident Score</label>
                </div>
            </div>


            <ul class="nav justify-content-center nav-pills mt-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Jumlah langkah vs Waktu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Jumlah langkah vs Confident Score</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Waktu vs Confident Score</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link disabled">Disabled</a>
                </li>
            </ul>

        </div>
    </div>
@endsection
