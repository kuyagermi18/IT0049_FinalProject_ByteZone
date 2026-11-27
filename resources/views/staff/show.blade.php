
@extends('layouts.app')

@section('title', 'Staff Details')
@section('page-title', 'Staff Details')

@section('content')

<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#4776ff;">
            ACCESS CONTROL / TEAM DIRECTORY
        </div>
        <h1>Staff Profile</h1>
        <p>View staff account information and profile details.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('staff.index') }}" class="btn btn-light border rounded-3 px-3 py-2">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>

        <a href="{{ route('staff.edit', $staff) }}" class="btn btn-primary rounded-3 px-3 py-2">
            <i class="bi bi-pencil-square me-2"></i>Edit Staff
        </a>
    </div>
</div>

<div class="row g-4">

    <div class="col-12 col-lg-4">
        <div class="content-card text-center h-100">

            <div class="staff-profile-large mx-auto mb-3">
                @if ($staff->avatar)
                    <img src="{{ asset('storage/' . $staff->avatar) }}" alt="{{ $staff->full_name }}">
                @else
                    {{ strtoupper(substr(trim($staff->full_name), 0, 1)) }}
                @endif
            </div>

            <h4 class="fw-bold mb-1">{{ $staff->full_name }}</h4>
            <p class="text-secondary mb-3" style="font-size:12px;">
                @{{ $staff->username }}
            </p>

            @if ($staff->id === auth()->id())
                <span class="staff-profile-badge" style="background:#edf2ff;color:#4776ff;">
                    <i class="bi bi-person-check me-1"></i>Your Account
                </span>
            @else
                <span class="staff-profile-badge" style="background:#eafaf3;color:#168657;">
                    <i class="bi bi-check-circle me-1"></i>Active Staff
                </span>
            @endif

            <div class="border-top mt-4 pt-4 text-start">
                <div class="text-uppercase fw-bold mb-3"
                     style="font-size:10px;letter-spacing:1.5px;color:#9298a8;">
                    ACCOUNT OVERVIEW
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary" style="font-size:12px;">Staff ID</span>
                    <span class="fw-semibold" style="font-size:12px;">
                        #{{ str_pad($staff->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-secondary" style="font-size:12px;">Username</span>
                    <span class="fw-semibold" style="font-size:12px;">{{ $staff->username }}</span>
                </div>
            </div>

        </div>
    </div>

    <div class="col-12 col-lg-8">

        <div class="content-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="staff-form-icon"><i class="bi bi-person-vcard"></i></div>
                <div>
                    <h5 class="fw-bold mb-1">Account Information</h5>
                    <p class="text-secondary mb-0" style="font-size:12px;">
                        Registered staff account details.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-sm-6">
                    <div class="detail-label">FULL NAME</div>
                    <div class="detail-value">{{ $staff->full_name }}</div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">USERNAME</div>
                    <div class="detail-value">{{ $staff->username }}</div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">STAFF ID</div>
                    <div class="detail-value">#{{ str_pad($staff->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">ACCOUNT STATUS</div>
                    <div class="detail-value" style="color:#168657;">Active</div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <h6 class="fw-bold mb-4">
                <i class="bi bi-clock-history me-2" style="color:#4776ff;"></i>
                Account Activity
            </h6>

            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <div class="detail-label">ACCOUNT CREATED</div>
                    <div class="fw-semibold" style="font-size:13px;">
                        {{ $staff->created_at->format('F d, Y') }}
                    </div>
                    <div class="text-secondary" style="font-size:11px;">
                        {{ $staff->created_at->format('h:i A') }}
                    </div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">LAST UPDATED</div>
                    <div class="fw-semibold" style="font-size:13px;">
                        {{ $staff->updated_at->format('F d, Y') }}
                    </div>
                    <div class="text-secondary" style="font-size:11px;">
                        {{ $staff->updated_at->format('h:i A') }}
                    </div>
                </div>
            </div>

            <div class="alert alert-info mt-4 mb-0" style="font-size:12px;">
                <i class="bi bi-info-circle me-2"></i>
                Password information is hidden for account security.
            </div>
        </div>

    </div>
</div>

<style>
    .staff-profile-large {
        width:120px;height:120px;display:grid;place-items:center;overflow:hidden;
        border-radius:32px;background:linear-gradient(135deg,#4776ff,#8957ff);
        color:white;font-size:48px;font-weight:800;
        box-shadow:0 10px 25px rgba(71,118,255,.2);
    }
    .staff-profile-large img { width:100%;height:100%;object-fit:cover; }
    .staff-profile-badge {
        display:inline-block;padding:7px 13px;border-radius:20px;
        font-size:10px;font-weight:600;
    }
    .staff-form-icon {
        width:44px;height:44px;display:grid;place-items:center;
        border-radius:12px;background:#edf2ff;color:#4776ff;font-size:19px;
    }
    .detail-label {
        color:#9298a8;font-size:10px;font-weight:700;
        letter-spacing:1px;margin-bottom:8px;
    }
    .detail-value { color:#202438;font-size:13px;font-weight:600; }
</style>

@endsection
