<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.css" />

<div class="modal fade" id="avatarChange" tabindex="-1" role="dialog" aria-labelledby="avatarChangeTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header justify-content-end">
                <div class="point-info">
                    <div class="btn-point fw-bold" style="color: rgba(0, 0, 0, 0.743)">
                        {{ !empty($profile) ? $profile->level->level_name : 'Level ' }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body d-flex" style="padding: 10px">
                <div class="d-flex w-100">
                    <!-- Sidebar Tabs -->
                    <div class="nav flex-column nav-pills me-3 " id="avatar-tab" role="tablist"
                        aria-orientation="vertical" style="min-width: 150px;">
                        <p class="fs-6 fw-bold text-center mb-2">{{ __('gamification.change avatar') }}</p>

                        <button class="nav-avatar-change active" id="tab-default-tab" data-bs-toggle="pill"
                            data-bs-target="#tab-default" type="button" role="tab">
                            Default
                        </button>
                        <button class="nav-avatar-change" id="tab-upload-tab" data-bs-toggle="pill"
                            data-bs-target="#tab-upload" type="button" role="tab">
                            Upload
                        </button>
                        <button class="nav-avatar-change" id="tab-frame-tab" data-bs-toggle="pill"
                            data-bs-target="#tab-frame" type="button" role="tab">
                            Frame
                        </button>
                    </div>
                    <!-- Tab Content -->
                    <div class="tab-content flex-grow-1" id="avatar-tabContent">
                        <!-- Default Avatars -->
                        <div class="tab-pane fade show text-center active" id="tab-default" role="tabpanel">
                            <form
                                action="{{ !empty($profile) ? route('peserta.exp-point.avatarUpdate', $profile->id) : '' }}"
                                method="post" id="avatar-form" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="d-flex flex-wrap justify-content-start">
                                    @php $groupedAvatars = $avatars->groupBy('id_level'); @endphp
                                    @foreach ($groupedAvatars as $level => $avatarsByLevel)
                                        @foreach ($avatarsByLevel as $avatar)
                                            <div class="avatar-modal mx-4 my-2 text-center">
                                                @if (empty($profile) || $avatar->id_level > $profile->level_id)
                                                    <div class="locked-avatar position-relative">
                                                        <img src="{{ asset('assets/img/' . $avatar->avatar_picture) }}"
                                                            alt="Avatar" class="rounded-circle img-fluid">
                                                        <div
                                                            class="lock-icon position-absolute top-50 start-50 translate-middle text-muted">
                                                            <i class="fa fa-lock fa-lg"></i>
                                                        </div>
                                                        <p class="text-center mt-2">{{ $avatar->level->level_name }}</p>
                                                    </div>
                                                @else
                                                    <label for="avatar_{{ $avatar->id }}">
                                                        <img src="{{ asset('assets/img/' . $avatar->avatar_picture) }}"
                                                            alt="Avatar" class="rounded-circle img-fluid">
                                                        <p class="avatar-text text-center mt-2">
                                                            {{ $avatar->level->level_name }}
                                                        </p>
                                                    </label>
                                                    <input type="radio" name="avatar_id"
                                                        id="avatar_{{ $avatar->id }}" value="{{ $avatar->id }}"
                                                        {{ $profile->avatar && $profile->avatar_id === $avatar->id ? 'checked' : '' }}>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>

                                <button type="submit" class="btn-change btn-success">{{ __('save') }}</button>
                            </form>
                        </div>

                        <!-- Upload Avatar -->
                        <div class="tab-pane fade text-center" id="tab-upload" role="tabpanel">
                            <form
                                action="{{ !empty($profile) ? route('peserta.exp-point.avatarUpdate', $profile->id) : '' }}"
                                method="post" id="custom-avatar-form" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="container text-center mt-4">
                                    <div class="row">
                                        <div class="col-12 col-lg-8 justify-items-center text-start my-3">
                                            <span class="">Upload Custom Avatar <i
                                                    class="{{ $profile->level_id < 3 ? 'bx bxs-lock-alt' : '' }}"></i></span>
                                            <input type="file" id="upload" accept="image/*"
                                                class="form-control my-2" required
                                                {{ $profile->level_id < 3 ? 'disabled' : '' }} />
                                            <span
                                                class="text-warning {{ $profile->level_id < 3 ? '' : 'd-none' }}">Custom
                                                Avatar Will Be Available at Level 2</span>
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <div id="upload-demo" style="width: 100%; margin: auto;"></div>
                                            <input type="hidden" name="avatar_custom" id="avatar-input">
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn-change btn-success">{{ __('save') }}</button>
                            </form>
                        </div>

                        <!-- Frame Tab -->
                        <div class="tab-pane fade text-center" id="tab-frame" role="tabpanel">
                            <div class="frame-preview  position-relative d-inline-block"
                                style="width: 150px; height: 150px;">
                                <!-- Avatar -->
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

                                <img id="avatarPreview" src="{{ $avatarSrc }}" class="rounded-circle"
                                    style="width: 100%; height: 100%; object-fit: cover;">

                                <!-- Frame -->
                                <img id="frameOverlay-preview"
                                    src="{{ $profile->frame ? asset('assets/img/' . $profile->frame->frame_picture) : '' }}"
                                    class="position-absolute top-0 start-0 {{ !$profile->frame ? 'd-none' : '' }}"
                                    style="width: 100%; height: 100%; pointer-events: none;">
                                <p class="fw-bold fs-6 m-2">Avatar Frame Preview</p>
                            </div>

                            <form
                                action="{{ !empty($profile) ? route('peserta.exp-point.avatarUpdate', $profile->id) : '' }}"
                                method="post" id="avatar-form" enctype="multipart/form-data" class="">
                                @csrf
                                @method('put')
                                <div class="row mb-3">
                                    <div class="col-3 mb-2">
                                        <!-- Pilihan untuk tidak memilih frame (None) -->
                                        <label for="frame_null">
                                            <!-- Representasi frame kosong (tidak ada frame) dengan border dan placeholder -->
                                            <div class="no-frame d-flex justify-content-center align-items-center"
                                                style="width: 100%; height: 100%; border: 2px solid #ccc; background-color: transparent; border-radius: 10px;">
                                                <i class="bx bx-block" style="font-size: 30px; color: #ccc;"></i> <!-- Ikon untuk frame kosong -->
                                            </div>
                                            <p class="text-center mt-2">No Frame</p>
                                        </label>
                                        <input type="radio" name="selected_frame" id="frame_null" value="null"
                                            {{ $profile->frame && $profile->frame_id === null ? 'checked' : '' }}>
                                    </div>

                                    @foreach ($frames as $frame)
                                        <div class="col-3 mb-2">
                                            @if (empty($profile) || $frame->require_star > $profile->star)
                                                <div class="locked-frame position-relative">
                                                    <img src="{{ asset('assets/img/' . $frame->frame_picture) }}"
                                                        alt="frame" class="img-fluid w-75">
                                                    <div
                                                        class="lock-icon position-absolute top-50 start-50 translate-middle text-muted">
                                                        <i class="fa fa-lock fa-lg"></i>
                                                    </div>
                                                    <p class="text-center mt-2">{{ $frame->require_star }} Star</p>
                                                </div>
                                            @else
                                                <label for="frame_{{ $frame->id }}">
                                                    <img src="{{ asset('assets/img/' . $frame->frame_picture) }}"
                                                        alt="frame" class="img-fluid w-75">
                                                    <p class="text-center mt-2">{{ $frame->require_star }} Star</p>
                                                </label>
                                                <input type="radio" name="selected_frame" id="frame_{{ $frame->id }}"
                                                    value="{{ $frame->id }}"
                                                    {{ $profile->frame && $profile->frame_id === $frame->id ? 'checked' : '' }}>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <button type="submit"
                                    class="btn-change btn-success mt-2">{{ __('save') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.js"></script>
<script>
    let croppieInstance = null;

    document.addEventListener('DOMContentLoaded', function() {
        croppieInstance = new Croppie(document.getElementById('upload-demo'), {
            viewport: {
                width: 200,
                height: 200,
                type: 'circle'
            },
            boundary: {
                width: 200,
                height: 200
            },
            enableExif: true
        });

        document.querySelector('#upload-demo .cr-image').removeAttribute('alt');

        document.getElementById('upload').addEventListener('change', function(event) {
            const reader = new FileReader();
            reader.onload = function(e) {
                croppieInstance.bind({
                    url: e.target.result
                });
            }
            reader.readAsDataURL(event.target.files[0]);
        });

        // Saat form submit, ambil hasil crop dan masukkan ke input hidden
        document.getElementById('custom-avatar-form').addEventListener('submit', function(e) {
            e.preventDefault(); // cegah submit dulu

            croppieInstance.result({
                type: 'base64',
                size: {
                    width: 300,
                    height: 300
                }
            }).then(function(base64) {
                document.getElementById('avatar-input').value = base64;
                e.target.submit();
            });
        });

        document.querySelectorAll('input[name="selected_frame"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const selectedFrameId = this.value;
                const label = document.querySelector(`label[for="${this.id}"]`);
                const selectedFrame = label.querySelector('img').getAttribute(
                    'src');

                const frameOverlay = document.querySelector('img[id="frameOverlay-preview"]');
                frameOverlay.setAttribute('src', selectedFrame);
                frameOverlay.classList.remove('d-none');
            });
        });
    });
</script>
