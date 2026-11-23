@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ce-root {
            font-family: 'Inter', sans-serif;
        }

        .ce-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .ce-header-text {
            flex: 1;
            min-width: 200px;
        }

        .ce-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .ce-desc {
            font-size: 14px;
            color: #6b68a8;
            margin: 0;
        }

        .ce-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #3730a3;
            border-radius: 12px;
            padding: 13px 16px;
            font-size: 13.5px;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .ce-alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            border-radius: 12px;
            padding: 13px 16px;
            font-size: 13.5px;
            margin-bottom: 20px;
        }

        .ce-alert-danger {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #dc2626;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 13.5px;
        }

        .ce-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            overflow: hidden;
            margin-bottom: 18px;
            transition: box-shadow .2s;
        }

        .ce-card:hover {
            box-shadow: 0 4px 16px rgba(83, 74, 183, .11);
        }

        .ce-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 20px;
            background: #faf9ff;
            border-bottom: 1px solid #f0edfb;
            flex-wrap: wrap;
        }

        .ce-card-head-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .ce-card-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: #ede9ff;
            color: #534ab7;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ce-card-type {
            font-size: 14.5px;
            font-weight: 700;
            color: #16143a;
        }

        .ce-card-body {
            padding: 20px;
        }

        .ce-fields {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .ce-folder-fields {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 0;
        }

        .ce-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #534ab7;
            margin-bottom: 6px;
        }

        .ce-field .form-control {
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            padding: 8px 12px;
            height: auto;
            transition: border-color .18s, box-shadow .18s;
            width: 100%;
        }

        .ce-field .form-control:focus {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
            outline: none;
        }

        .ce-field-note {
            display: block;
            font-size: 11.5px;
            color: #c0bce0;
            margin-top: 5px;
            line-height: 1.35;
        }

        .ce-badge-active {
            display: inline-flex;
            align-items: center;
            padding: 3px 12px;
            border-radius: 100px;
            font-size: 11.5px;
            font-weight: 700;
            background: #f0fdf4;
            color: #16a34a;
            white-space: nowrap;
        }

        .ce-badge-inactive {
            display: inline-flex;
            align-items: center;
            padding: 3px 12px;
            border-radius: 100px;
            font-size: 11.5px;
            font-weight: 700;
            background: #f4f3fb;
            color: #9d99c4;
            white-space: nowrap;
        }

        .ce-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 6px;
        }

        .ce-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #fff;
            color: #9d99c4;
            border: 1.5px solid #e2dff5;
            border-radius: 10px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
        }

        .ce-btn-cancel:hover {
            background: #f0edfb;
            border-color: #c4bef0;
            color: #534ab7;
        }

        .ce-btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .ce-btn-save:hover {
            background: #3f36a0;
            color: #fff;
        }

        .ce-status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            border: 1.5px solid #e2dff5;
            border-radius: 12px;
            padding: 13px 16px;
            background: #faf9ff;
            margin-bottom: 18px;
        }

        .ce-status-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #16143a;
        }

        @media (max-width: 992px) {
            .ce-folder-fields {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .ce-title {
                font-size: 21px;
            }

            .ce-card-head {
                padding: 12px 16px;
            }

            .ce-card-body {
                padding: 16px;
            }

            .ce-fields,
            .ce-folder-fields {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .ce-status-row {
                align-items: stretch;
            }

            .ce-actions {
                flex-direction: column-reverse;
            }

            .ce-btn-cancel,
            .ce-btn-save {
                width: 100%;
            }
        }
    </style>

    <div class="ce-root">
        <div class="ce-header">
            <div class="ce-header-text">
                <div class="ce-title">Setup Penyimpanan Gambar Wajah</div>
                <p class="ce-desc">Kredensial dan folder tujuan Google Drive untuk hasil deteksi ekspresi wajah</p>
            </div>
        </div>

        <div class="ce-alert">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3730a3" stroke-width="2.2"
                stroke-linecap="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="16" x2="12" y2="12" />
                <line x1="12" y1="8" x2="12.01" y2="8" />
            </svg>
            <div>Simpan kredensial dan folder di bawah dulu, baru tekan tombol hubungkan ke Google Drive.</div>
        </div>

        @if (session('success'))
            <div class="ce-alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="ce-alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="ce-alert-danger">
                <strong>Terjadi kesalahan</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="ce-status-row">
            <div class="ce-status-left">
                Status koneksi:
                @if ($driveSetting->refresh_token)
                    <span class="ce-badge-active">Terhubung</span>
                @else
                    <span class="ce-badge-inactive">Belum terhubung</span>
                @endif
            </div>
            <form method="POST" action="{{ route('admin.camera.storage.connect') }}">
                @csrf
                <button type="submit" class="ce-btn-save">Hubungkan ke Google Drive</button>
            </form>
        </div>

        <form action="{{ route('admin.camera.storage.update') }}" method="POST">
            @csrf

            <div class="ce-card">
                <div class="ce-card-head">
                    <div class="ce-card-head-left">
                        <span class="ce-card-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2L2 19h20L12 2z" />
                            </svg>
                        </span>
                        <div class="ce-card-type">Kredensial Google OAuth</div>
                    </div>
                </div>
                <div class="ce-card-body">
                    <div class="ce-fields">
                        <div class="ce-field">
                            <label>Client ID</label>
                            <input type="text" name="client_id" class="form-control"
                                value="{{ old('client_id', $driveSetting->client_id) }}">
                        </div>
                        <div class="ce-field">
                            <label>Client Secret</label>
                            <input type="text" name="client_secret" class="form-control"
                                value="{{ old('client_secret', $driveSetting->client_secret) }}">
                        </div>
                        <div class="ce-field">
                            <label>Redirect URI</label>
                            <input type="text" name="redirect_uri" class="form-control"
                                value="{{ old('redirect_uri', $driveSetting->redirect_uri) }}">
                            <span class="ce-field-note">Harus sama dengan yang didaftarkan di Google Cloud Console</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ce-card">
                <div class="ce-card-head">
                    <div class="ce-card-head-left">
                        <span class="ce-card-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M23 19a2 2 0 0 1-2 2V8a2 2 0 0 1-2-2h-4l-2-3H9L7 6H3a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2z" />
                                <circle cx="12" cy="13" r="4" />
                            </svg>
                        </span>
                        <div class="ce-card-type">Folder Tujuan per Ekspresi</div>
                    </div>
                </div>

                <div class="ce-card-body">
                    <div class="ce-fields ce-folder-fields">
                        <div class="ce-field">
                            <label>Default Folder</label>
                            <input type="text" name="folder_default" class="form-control"
                                value="{{ old('folder_default', $driveSetting->folder_default) }}">
                        </div>
                        @foreach (['angry', 'disgust', 'fear', 'happy', 'neutral', 'sad', 'surprise'] as $exp)
                            <div class="ce-field">
                                <label>{{ ucfirst($exp) }} Folder</label>
                                <input type="text" name="folder_{{ $exp }}" class="form-control"
                                    value="{{ old('folder_' . $exp, $driveSetting->{'folder_' . $exp}) }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="ce-actions">
                <a href="{{ route('admin.camera.settings.index') }}" class="ce-btn-cancel">Kembali</a>
                <button type="submit" class="ce-btn-save">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const connectForm = document.querySelector(
                'form[action="{{ route('admin.camera.storage.connect') }}"]'
            );

            if (connectForm) {
                connectForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Connect Google Drive?',
                        text: 'You will be redirected to Google to authorize your account.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Continue',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true,
                        confirmButtonColor: '#534ab7'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            connectForm.submit();
                        }
                    });
                });
            }

        });
    </script>
@endpush