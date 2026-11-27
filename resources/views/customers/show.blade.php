
@extends('layouts.app')

@section('title', 'Customer Details')
@section('page-title', 'Customer Details')

@section('content')

<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#4776ff;">
            CUSTOMER MANAGEMENT / DIRECTORY
        </div>
        <h1>Customer Profile</h1>
        <p>View customer information and registration details.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('customers.index') }}" class="btn btn-light border rounded-3 px-3 py-2">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>

        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary rounded-3 px-3 py-2">
            <i class="bi bi-pencil-square me-2"></i>Edit Customer
        </a>
    </div>
</div>

<div class="row g-4">

    <div class="col-12 col-lg-4">
        <div class="content-card text-center h-100">

            <div class="customer-profile-large mx-auto mb-3">
                {{ strtoupper(substr(trim($customer->full_name), 0, 1)) }}
            </div>

            <h4 class="fw-bold mb-1">{{ $customer->full_name }}</h4>

            <p class="text-secondary mb-3" style="font-size:12px;">
                Customer #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
            </p>

            <span class="badge rounded-pill px-3 py-2"
                  style="background:#eafaf3;color:#168657;">
                <i class="bi bi-check-circle me-1"></i>Registered Customer
            </span>

            <div class="border-top mt-4 pt-4 text-start">
                <div class="text-uppercase fw-bold mb-3"
                     style="font-size:10px;letter-spacing:1.5px;color:#9298a8;">
                    CUSTOMER CONTACT
                </div>

                <div class="d-flex gap-3 align-items-center mb-3">
                    <div class="contact-icon"><i class="bi bi-envelope"></i></div>
                    <div class="overflow-hidden">
                        <div class="text-secondary" style="font-size:10px;">Email Address</div>
                        <div class="fw-semibold text-break" style="font-size:12px;">
                            {{ $customer->email ?: 'Not provided' }}
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 align-items-center">
                    <div class="contact-icon"><i class="bi bi-telephone"></i></div>
                    <div>
                        <div class="text-secondary" style="font-size:10px;">Phone Number</div>
                        <div class="fw-semibold" style="font-size:12px;">
                            {{ $customer->phone ?: 'Not provided' }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-12 col-lg-8">

        <div class="content-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="customer-form-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Customer Information</h5>
                    <p class="text-secondary mb-0" style="font-size:12px;">
                        Registered customer details.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-sm-6">
                    <div class="detail-label">FULL NAME</div>
                    <div class="detail-value">{{ $customer->full_name }}</div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">CUSTOMER ID</div>
                    <div class="detail-value">
                        #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                    </div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">EMAIL ADDRESS</div>
                    <div class="detail-value text-break">
                        {{ $customer->email ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">PHONE NUMBER</div>
                    <div class="detail-value">
                        {{ $customer->phone ?: 'Not provided' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <h6 class="fw-bold mb-4">
                <i class="bi bi-clock-history me-2" style="color:#4776ff;"></i>
                Registration Information
            </h6>

            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <div class="detail-label">DATE REGISTERED</div>
                    <div class="fw-semibold" style="font-size:13px;">
                        {{ $customer->created_at->format('F d, Y') }}
                    </div>
                    <div class="text-secondary" style="font-size:11px;">
                        {{ $customer->created_at->format('h:i A') }}
                    </div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">LAST UPDATED</div>
                    <div class="fw-semibold" style="font-size:13px;">
                        {{ $customer->updated_at->format('F d, Y') }}
                    </div>
                    <div class="text-secondary" style="font-size:11px;">
                        {{ $customer->updated_at->format('h:i A') }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .customer-profile-large {
        width:110px;height:110px;display:grid;place-items:center;
        border-radius:30px;background:linear-gradient(135deg,#4776ff,#8957ff);
        color:white;font-size:46px;font-weight:800;
        box-shadow:0 10px 25px rgba(71,118,255,.2);
    }
    .customer-form-icon {
        width:44px;height:44px;display:grid;place-items:center;
        border-radius:12px;background:#edf2ff;color:#4776ff;font-size:19px;
    }
    .contact-icon {
        width:38px;height:38px;display:grid;place-items:center;flex-shrink:0;
        border-radius:10px;background:#edf2ff;color:#4776ff;font-size:16px;
    }
    .detail-label {
        color:#9298a8;font-size:10px;font-weight:700;
        letter-spacing:1px;margin-bottom:8px;
    }
    .detail-value {
        color:#202438;font-size:13px;font-weight:600;
    }
</style>

@endsection
