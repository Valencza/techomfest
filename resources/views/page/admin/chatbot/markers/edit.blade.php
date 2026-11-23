@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .sl-root { font-family: 'Inter', sans-serif; }

    .sl-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .sl-title {
        font-size: 26px;
        font-weight: 700;
        color: #16143a;
        letter-spacing: -0.5px;
    }

    .sl-card {
        background: #fff;
        border: 1px solid #ebe8f8;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        padding: 28px;
    }

    .sl-form-group { margin-bottom: 22px; }

    .sl-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #9d99c4;
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: 8px;
    }

    .sl-form-control {
        background: #fff;
        border: 1.5px solid #e2dff5;
        border-radius: 9px;
        padding: 10px 14px;
        font-size: 14px;
        color: #16143a;
        width: 100%;
        transition: all .15s;
    }

    .sl-form-control:focus {
        outline: none;
        border-color: #534ab7;
        box-shadow: 0 0 0 3px rgba(83, 74, 183, 0.15);
    }

    .sl-textarea {
        min-height: 90px;
        resize: vertical;
    }

    .sl-alert-danger {
        background: #fff5f5;
        color: #e11d48;
        border: 1px solid #ffe4e6;
        border-radius: 10px;
        padding: 14px 18px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .sl-btn-save {
        background: #534ab7;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 10px 24px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
    }

    .sl-btn-save:hover { background: #4138a3; }

    .sl-btn-cancel {
        background: transparent;
        color: #9d99c4;
        border: 1.5px solid #e2dff5;
        border-radius: 9px;
        padding: 9px 24px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all .15s;
    }

    .sl-btn-cancel:hover {
        background: #faf9ff;
        color: #6b68a8;
        border-color: #dcd8f3;
    }
</style>

<div class="sl-root">
    <div class="sl-header">
        <div class="sl-title">{{ __('Edit Marker') }}</div>
    </div>

    <div class="sl-card">
        <form action="{{ route('admin.marker.update', $marker->id) }}" method="POST">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="sl-alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="sl-form-group">
                <label for="name">{{ __('Name') }}</label>
                <input type="text" name="name" id="name"
                    class="sl-form-control @error('name') is-invalid @enderror"
                    required value="{{ old('name', $marker->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="sl-form-group">
                <label for="description">{{ __('Description') }}</label>
                <textarea name="description" id="description"
                    class="sl-form-control sl-textarea @error('description') is-invalid @enderror"
                    rows="3">{{ old('description', $marker->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:12px; margin-top: 28px;">
                <button type="submit" class="sl-btn-save">{{ __('Update') }}</button>
                <a href="{{ route('admin.marker.index') }}" class="sl-btn-cancel">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('assets/js/get_translation.js') }}"></script>
@endsection