@extends('layouts.app')

@section('content')
    <div class="card">
        <h5 class="card-header">{{ __('Impor Hasil MARSI') }}</h5>
        <div class="card-body">
            {!! session('notif') !!}

            <a href="{{ route('admin.eksternal.downloadTemplateMarsi') }}" class="btn btn-outline-primary mb-3">
                <i class="bx bx-download"></i> {{ __('Download Template') }}
            </a>

            <div class="mb-3">
                <p>{{ __('Pastikan file Excel/CSV yang diupload memiliki kolom berikut:') }}</p>
                <ul>
                    <li><code>nama</code></li>
                    <li><code>nomor_induk</code></li>
                    <li><code>email</code></li>
                    <li><code>kelas</code></li>
                    <li><code>marsi</code></li>
                </ul>
                <small class="mb-3">{{ __('Jika') }} <code>nomor_induk</code> {{ __('sudah ada, maka nilai') }} <code>marsi</code> {{ __('akan diperbarui secara otomatis.') }}</small>
            </div>

            <form action="{{ route('admin.eksternal.importMarsi.process') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="file" class="form-label">{{ __('Pilih File') }} <span
                            class="text-danger">*</span></label>
                    <input type="file" name="file" id="file"
                        class="form-control @error('file') is-invalid @enderror" accept=".xlsx,.xls,.csv">
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bx bx-upload"></i> {{ __('Import') }}
                </button>
                <a href="{{ route('admin.eksternal.marsi') }}" class="btn btn-secondary">
                    {{ __('Kembali') }}
                </a>
            </form>
        </div>
    </div>
@endsection
