
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-welcome">
    <div class="welcome-content">
        <div class="welcome-eyebrow">
            <span class="welcome-dot"></span>
            BYTEZONE MANAGEMENT SYSTEM
        </div>

        <h1>Welcome back, {{ auth()->user()->full_name ?? auth()->user()->username }}!</h1>

        <p>
            Your store operations, inventory, and transactions are all in one place.
            What would you like to manage today?
        </p>

        <div class="welcome-actions">
            <a href="{{ route('sales.create') }}" class="btn welcome-primary">
                <i class="bi bi-cart-plus me-2"></i>Start New Sale
            </a>

            <a href="{{ route('products.index') }}" class="btn welcome-secondary">
                <i class="bi bi-box-seam me-2"></i>View Inventory
            </a>
        </div>
    </div>

    <div class="welcome-logo">
        <img src="{{ asset('images/bytezone-logo.png') }}" alt="BYTEZONE Logo">
    </div>
</div>

<div class="dashboard-section-heading">
    <div>
        <div class="section-eyebrow">WORKSPACE</div>
        <h4>Store Management</h4>
        <p>Access your store's essential management modules.</p>
    </div>
</div>

<div class="row g-3">

    <div class="col-12 col-md-6 col-xl-4">
        <a href="{{ route('products.index') }}" class="module-card">
            <div class="module-card-top">
                <div class="module-icon module-blue">
                    <i class="bi bi-box-seam"></i>
                </div>
                <span class="module-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </div>
            <div class="module-card-body">
                <h5>Product Inventory</h5>
                <p>Manage your products, prices, stock quantities, and product images.</p>
            </div>
            <div class="module-card-footer">
                <span>MANAGE PRODUCTS</span>
                <i class="bi bi-chevron-right"></i>
            </div>
        </a>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <a href="{{ route('customers.index') }}" class="module-card">
            <div class="module-card-top">
                <div class="module-icon module-purple">
                    <i class="bi bi-people"></i>
                </div>
                <span class="module-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </div>
            <div class="module-card-body">
                <h5>Customer Management</h5>
                <p>View and maintain your customer directory and contact information.</p>
            </div>
            <div class="module-card-footer">
                <span>MANAGE CUSTOMERS</span>
                <i class="bi bi-chevron-right"></i>
            </div>
        </a>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <a href="{{ route('staff.index') }}" class="module-card">
            <div class="module-card-top">
                <div class="module-icon module-cyan">
                    <i class="bi bi-person-badge"></i>
                </div>
                <span class="module-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </div>
            <div class="module-card-body">
                <h5>Staff Accounts</h5>
                <p>Create and maintain staff accounts and their login credentials.</p>
            </div>
            <div class="module-card-footer">
                <span>MANAGE STAFF</span>
                <i class="bi bi-chevron-right"></i>
            </div>
        </a>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <a href="{{ route('sales.create') }}" class="module-card module-featured">
            <div class="module-card-top">
                <div class="module-icon module-green">
                    <i class="bi bi-cart-check"></i>
                </div>
                <span class="module-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </div>
            <div class="module-card-body">
                <h5>Point of Sale</h5>
                <p>Process customer purchases, select products, and complete transactions.</p>
            </div>
            <div class="module-card-footer">
                <span>OPEN POS TERMINAL</span>
                <i class="bi bi-chevron-right"></i>
            </div>
        </a>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <a href="{{ route('sales.index') }}" class="module-card">
            <div class="module-card-top">
                <div class="module-icon module-orange">
                    <i class="bi bi-receipt"></i>
                </div>
                <span class="module-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </div>
            <div class="module-card-body">
                <h5>Sales History</h5>
                <p>Review recorded transactions, purchase details, and sales receipts.</p>
            </div>
            <div class="module-card-footer">
                <span>VIEW TRANSACTIONS</span>
                <i class="bi bi-chevron-right"></i>
            </div>
        </a>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <div class="module-card module-information">
            <div class="module-card-top">
                <div class="module-icon module-dark">
                    <i class="bi bi-shield-check"></i>
                </div>
                <span class="system-status">
                    <span></span> SYSTEM READY
                </span>
            </div>
            <div class="module-card-body">
                <h5>System Workspace</h5>
                <p>Your BYTEZONE management workspace is ready for daily store operations.</p>
            </div>
            <div class="module-card-footer">
                <span>BYTEZONE SYSTEM</span>
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
    </div>

</div>

<div class="dashboard-bottom mt-4">
    <div class="bottom-brand">
        <img src="{{ asset('images/bytezone-logo.png') }}" alt="BYTEZONE">
    </div>

    <div class="bottom-copy">
        <div class="fw-bold">BYTEZONE Management System</div>
        <div>Computer Shop Management System</div>
    </div>

    <div class="bottom-version">
        <i class="bi bi-cpu me-1"></i> STORE WORKSPACE
    </div>
</div>

<style>
    .dashboard-welcome {
        position:relative;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:30px;
        min-height:275px;
        overflow:hidden;
        padding:35px 40px;
        margin-bottom:35px;
        border-radius:18px;
        background:
            linear-gradient(100deg,rgba(8,15,34,.97),rgba(12,27,59,.91),rgba(15,38,83,.76)),
            url('https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=1600&q=85');
        background-size:cover;
        background-position:center;
        box-shadow:0 12px 30px rgba(17,31,65,.13);
    }

    .welcome-content {
        position:relative;
        z-index:2;
        max-width:600px;
    }

    .welcome-eyebrow {
        display:flex;
        align-items:center;
        gap:9px;
        margin-bottom:15px;
        color:#91b2ff;
        font-size:10px;
        font-weight:800;
        letter-spacing:2px;
    }

    .welcome-dot {
        width:7px;
        height:7px;
        border-radius:50%;
        background:#4e91ff;
        box-shadow:0 0 12px #4e91ff;
    }

    .welcome-content h1 {
        margin:0 0 12px;
        color:white;
        font-size:clamp(24px,3vw,35px);
        font-weight:900;
        letter-spacing:-1px;
    }

    .welcome-content p {
        max-width:510px;
        margin-bottom:22px;
        color:#b8c6e3;
        font-size:12px;
        line-height:1.8;
    }

    .welcome-actions {
        display:flex;
        flex-wrap:wrap;
        gap:10px;
    }

    .welcome-primary {
        padding:11px 17px;
        border-radius:8px;
        background:#4776ff;
        color:white;
        font-size:11px;
        font-weight:700;
    }

    .welcome-primary:hover {
        background:#3564eb;
        color:white;
    }

    .welcome-secondary {
        padding:11px 17px;
        border:1px solid rgba(255,255,255,.25);
        border-radius:8px;
        color:white;
        font-size:11px;
        font-weight:700;
        background:rgba(255,255,255,.06);
    }

    .welcome-secondary:hover {
        background:rgba(255,255,255,.13);
        color:white;
    }

    .welcome-logo {
        position:relative;
        z-index:1;
        display:flex;
        align-items:center;
        justify-content:center;
        width:280px;
        flex-shrink:0;
    }

    .welcome-logo img {
        display:block;
        width:100%;
        max-width:280px;
        height:175px;
        object-fit:contain;
        filter:drop-shadow(0 8px 25px rgba(0,0,0,.3));
    }

    .dashboard-section-heading {
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
        margin-bottom:18px;
    }

    .section-eyebrow {
        margin-bottom:5px;
        color:#4776ff;
        font-size:9px;
        font-weight:800;
        letter-spacing:2px;
    }

    .dashboard-section-heading h4 {
        margin:0 0 5px;
        color:#202438;
        font-size:19px;
        font-weight:800;
    }

    .dashboard-section-heading p {
        margin:0;
        color:#9298a8;
        font-size:11px;
    }

    .module-card {
        display:flex;
        flex-direction:column;
        height:100%;
        min-height:220px;
        padding:21px;
        border:1px solid #eaecf2;
        border-radius:14px;
        background:#fff;
        color:inherit;
        text-decoration:none;
        transition:transform .2s,box-shadow .2s,border-color .2s;
    }

    .module-card:hover {
        transform:translateY(-4px);
        border-color:#d7e1ff;
        box-shadow:0 12px 30px rgba(32,54,100,.08);
        color:inherit;
    }

    .module-card-top {
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:22px;
    }

    .module-icon {
        width:46px;
        height:46px;
        display:grid;
        place-items:center;
        border-radius:12px;
        font-size:20px;
    }

    .module-blue { background:#edf2ff;color:#4776ff; }
    .module-purple { background:#f1edff;color:#8058db; }
    .module-cyan { background:#e9faff;color:#1498b8; }
    .module-green { background:#eafaf3;color:#18a66a; }
    .module-orange { background:#fff4e8;color:#df9137; }
    .module-dark { background:#edf0f6;color:#394866; }

    .module-arrow {
        color:#a4adbf;
        font-size:16px;
        transition:.2s;
    }

    .module-card:hover .module-arrow {
        color:#4776ff;
        transform:translate(2px,-2px);
    }

    .module-card-body { flex:1; }

    .module-card-body h5 {
        margin-bottom:8px;
        color:#252b3e;
        font-size:14px;
        font-weight:800;
    }

    .module-card-body p {
        margin:0;
        color:#8b93a5;
        font-size:11px;
        line-height:1.8;
    }

    .module-card-footer {
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding-top:15px;
        margin-top:17px;
        border-top:1px solid #f0f1f5;
        color:#4776ff;
        font-size:9px;
        font-weight:800;
        letter-spacing:1px;
    }

    .module-featured {
        border-color:#dce5ff;
        background:linear-gradient(145deg,#fff,#f7f9ff);
    }

    .system-status {
        display:flex;
        align-items:center;
        gap:6px;
        color:#168657;
        font-size:9px;
        font-weight:800;
    }

    .system-status span {
        width:6px;
        height:6px;
        border-radius:50%;
        background:#18a66a;
    }

    .dashboard-bottom {
        display:flex;
        align-items:center;
        gap:15px;
        padding:17px 20px;
        border:1px solid #eaecf2;
        border-radius:12px;
        background:#fff;
    }

    .bottom-brand img {
        width:90px;
        height:48px;
        object-fit:contain;
        border-radius:6px;
        background:#080d1b;
    }

    .bottom-copy {
        flex:1;
        color:#333b50;
        font-size:11px;
    }

    .bottom-copy div:last-child {
        margin-top:4px;
        color:#9298a8;
        font-size:10px;
    }

    .bottom-version {
        color:#9298a8;
        font-size:9px;
        font-weight:700;
        letter-spacing:1px;
    }

    @media (max-width: 900px) {
        .welcome-logo { width:200px; }
        .welcome-logo img { height:140px; }
    }

    @media (max-width: 650px) {
        .dashboard-welcome {
            min-height:auto;
            padding:28px 23px;
        }

        .welcome-logo { display:none; }

        .welcome-content h1 { font-size:26px; }

        .dashboard-bottom {
            flex-wrap:wrap;
        }

        .bottom-version {
            width:100%;
            padding-top:10px;
            border-top:1px solid #f0f1f5;
        }
    }
</style>

@endsection
