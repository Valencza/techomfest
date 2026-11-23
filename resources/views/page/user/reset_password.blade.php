@extends('layouts.depan')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">{{ __('depan')['reset pass'] }}</span>
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <h5 class="card-header">{{ __('depan')['reset pass'] }} {{ __('user') }}</h5>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @elseif (!empty(session('notif')))
                        {!! session('notif') !!}
                    @endif

                    <form action="/resetPassword" method="POST">
                        @csrf
                        <div class="form-floating mb-2">
                            <input type="password" class="form-control" name="old_password" id="password" required
                                placeholder="{{ __("password")}}">
                            <label for="password">{{ __("depan")["old pass"] }}</label>
                        </div>
                        <div class="form-floating mb-2">
                            <input type="password" class="form-control" name="new_password" id="password" required
                                placeholder="{{ __("password")}}">
                            <label for="password">{{ __("depan")["new pass"] }}</label>
                        </div>
                        <div class="form-floating mb-2">
                            <input type="password" class="form-control" name="new_password_confirmation" id="password"
                                required placeholder="{{ __("password")}}">
                            <label for="password">{{ __("depan")["confirm pass"] }}</label>
                        </div>

                        <button class="w-100 btn btn-lg btn-danger mt-3" type="submit">{{ __("depan")["ubah"] }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
