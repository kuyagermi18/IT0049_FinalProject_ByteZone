
@extends('layouts.app')

@section('title', 'Add Staff')
@section('page-title', 'Add Staff Account')

@section('content')

<div class="page-heading">
    <div class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#4776ff;">
        ACCESS CONTROL / TEAM DIRECTORY
    </div>
    <h1>Add Staff Account</h1>
    <p>Create a new BYTEZONE staff account.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <strong><i class="bi bi-exclamation-circle me-2"></i>Please check the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="content-card mb-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="staff-form-icon"><i class="bi bi-person-badge"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Account Information</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">Enter the staff member's login and profile details.</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" id="username"
                           class="form-control staff-input @error('username') is-invalid @enderror"
                           value="{{ old('username') }}" placeholder="Enter username" maxlength="50" required>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-2">
                    <label for="full_name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" id="full_name"
                           class="form-control staff-input @error('full_name') is-invalid @enderror"
                           value="{{ old('full_name') }}" placeholder="Enter full name" maxlength="100" required>
                    @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="content-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="staff-form-icon"><i class="bi bi-shield-lock"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Security Credentials</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">Set the password for this staff account.</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="password" id="password"
                               class="form-control staff-input @error('password') is-invalid @enderror"
                               placeholder="At least 8 characters" minlength="8" required>
                        <button type="button" class="btn btn-light border password-toggle" data-target="password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    <div class="form-text">Use at least 8 characters.</div>
                </div>

                <div class="mb-2">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control staff-input" placeholder="Re-enter password" minlength="8" required>
                        <button type="button" class="btn btn-light border password-toggle" data-target="password_confirmation">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="content-card h-100">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="staff-form-icon"><i class="bi bi-image"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Staff Avatar</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">Upload a profile photo.</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="avatar-preview mx-auto mb-3" id="avatarPreview">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="fw-semibold" id="previewName">Staff Member</div>
                    <div class="text-secondary mb-4" style="font-size:11px;">New Account</div>
                </div>

                <label for="avatar" class="form-label fw-semibold">Choose Avatar</label>
                <input type="file" name="avatar" id="avatar"
                       class="form-control staff-input @error('avatar') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">
                @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <div class="form-text mt-2">JPG, JPEG, PNG, WEBP. Maximum size: 2MB.</div>

                <button type="button" id="removeAvatar" class="btn btn-sm btn-light border w-100 mt-3" style="display:none;">
                    <i class="bi bi-x-circle me-1"></i>Remove Avatar
                </button>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between gap-3 mt-4">
        <a href="{{ route('staff.index') }}" class="btn btn-light border rounded-3 px-4 py-2">
            <i class="bi bi-arrow-left me-2"></i>Back to Staff
        </a>
        <button type="submit" class="btn btn-primary rounded-3 px-4 py-2">
            <i class="bi bi-person-check me-2"></i>Create Staff Account
        </button>
    </div>
</form>

<style>
    .staff-form-icon { width:44px;height:44px;display:grid;place-items:center;border-radius:12px;background:#edf2ff;color:#4776ff;font-size:19px;flex-shrink:0; }
    .staff-input { min-height:46px;border:1px solid #e3e6ee;border-radius:9px;font-size:13px; }
    .staff-input:focus { border-color:#7595ff;box-shadow:0 0 0 3px rgba(71,118,255,.10); }
    .form-label { font-size:12px;color:#30364a; }
    .form-text { color:#9298a8;font-size:11px; }
    .avatar-preview { width:105px;height:105px;display:grid;place-items:center;overflow:hidden;border-radius:28px;background:linear-gradient(135deg,#4776ff,#8957ff);color:white;font-size:40px;font-weight:700; }
    .avatar-preview img { width:100%;height:100%;object-fit:cover; }
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('full_name');
    const previewName = document.getElementById('previewName');
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatarPreview');
    const removeButton = document.getElementById('removeAvatar');
    let previewUrl = null;

    nameInput.addEventListener('input', function () {
        const name = this.value.trim();
        previewName.textContent = name || 'Staff Member';

        if (!avatarInput.files.length) {
            avatarPreview.textContent = name ? name.charAt(0).toUpperCase() : '';
            if (!name) avatarPreview.innerHTML = '<i class="bi bi-person"></i>';
        }
    });

    avatarInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        if (!['image/jpeg','image/png','image/webp'].includes(file.type)) {
            alert('Please select a JPG, PNG, or WEBP image.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Avatar size must not exceed 2MB.');
            this.value = '';
            return;
        }

        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = URL.createObjectURL(file);

        avatarPreview.innerHTML = '';
        const image = document.createElement('img');
        image.src = previewUrl;
        image.alt = 'Avatar preview';
        avatarPreview.appendChild(image);
        removeButton.style.display = 'block';
    });

    removeButton.addEventListener('click', function () {
        avatarInput.value = '';
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;

        const name = nameInput.value.trim();
        avatarPreview.textContent = name ? name.charAt(0).toUpperCase() : '';
        if (!name) avatarPreview.innerHTML = '<i class="bi bi-person"></i>';
        removeButton.style.display = 'none';
    });

    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', function () {
            const field = document.getElementById(this.dataset.target);
            const isPassword = field.type === 'password';
            field.type = isPassword ? 'text' : 'password';
            this.innerHTML = isPassword ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    });
});
</script>
@endpush
