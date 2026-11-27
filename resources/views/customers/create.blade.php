
@extends('layouts.app')

@section('title', 'Add Customer')
@section('page-title', 'Add Customer')

@section('content')

<div class="page-heading">
    <div class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#4776ff;">
        CUSTOMER MANAGEMENT / DIRECTORY
    </div>
    <h1>Add New Customer</h1>
    <p>Register a new customer in the BYTEZONE directory.</p>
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

<form action="{{ route('customers.store') }}" method="POST">
    @csrf

    <div class="row g-4">

        <div class="col-12 col-lg-8">
            <div class="content-card">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="customer-form-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Customer Information</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">
                            Enter the customer's personal and contact details.
                        </p>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="full_name" class="form-label fw-semibold">
                        Full Name <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        name="full_name"
                        id="full_name"
                        class="form-control customer-input @error('full_name') is-invalid @enderror"
                        value="{{ old('full_name') }}"
                        placeholder="Enter customer's full name"
                        maxlength="100"
                        required
                    >
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control customer-input @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="customer@example.com"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Optional. Must be unique if provided.</div>
                </div>

                <div class="mb-2">
                    <label for="phone" class="form-label fw-semibold">Phone Number</label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control customer-input @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}"
                        placeholder="Enter phone number"
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Optional customer contact number.</div>
                </div>

            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="content-card h-100">
                <div class="text-center py-3">

                    <div class="customer-profile-preview mx-auto mb-3" id="profilePreview">
                        <i class="bi bi-person"></i>
                    </div>

                    <h5 class="fw-bold mb-1" id="previewName">Customer Name</h5>
                    <p class="text-secondary mb-0" style="font-size:12px;">New Customer</p>

                    <div class="border-top mt-4 pt-4 text-start">
                        <div class="text-uppercase fw-bold mb-3"
                             style="font-size:10px;letter-spacing:1.5px;color:#9298a8;">
                            REGISTRATION DETAILS
                        </div>

                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-person text-primary"></i>
                            <span class="text-secondary" style="font-size:12px;">Customer profile</span>
                        </div>

                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-envelope text-primary"></i>
                            <span class="text-secondary" style="font-size:12px;">Contact information</span>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-primary"></i>
                            <span class="text-secondary" style="font-size:12px;">Customer record</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
        <a href="{{ route('customers.index') }}" class="btn btn-light border rounded-3 px-4 py-2">
            <i class="bi bi-arrow-left me-2"></i>Back to Customers
        </a>

        <button type="submit" class="btn btn-primary rounded-3 px-4 py-2">
            <i class="bi bi-person-check me-2"></i>Save Customer
        </button>
    </div>

</form>

<style>
    .customer-form-icon {
        width:44px;height:44px;display:grid;place-items:center;
        border-radius:12px;background:#edf2ff;color:#4776ff;font-size:19px;
    }
    .customer-input { min-height:46px;border:1px solid #e3e6ee;border-radius:9px;font-size:13px; }
    .customer-input:focus { border-color:#7595ff;box-shadow:0 0 0 3px rgba(71,118,255,.10); }
    .form-label { font-size:12px;color:#30364a; }
    .form-text { color:#9298a8;font-size:11px; }
    .customer-profile-preview {
        width:85px;height:85px;display:grid;place-items:center;border-radius:24px;
        background:linear-gradient(135deg,#4776ff,#8957ff);
        color:white;font-size:36px;font-weight:700;
    }
</style>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nameInput = document.getElementById('full_name');
        const previewName = document.getElementById('previewName');
        const profilePreview = document.getElementById('profilePreview');

        nameInput.addEventListener('input', function () {
            const name = this.value.trim();
            previewName.textContent = name || 'Customer Name';

            if (name) {
                profilePreview.textContent = name.charAt(0).toUpperCase();
            } else {
                profilePreview.innerHTML = '<i class="bi bi-person"></i>';
            }
        });
    });
</script>
@endpush
