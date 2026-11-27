
@extends('layouts.app')

@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')

<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="text-uppercase fw-bold mb-2"
             style="font-size:10px;letter-spacing:2px;color:#4776ff;">
            INVENTORY MANAGEMENT / PRODUCTS
        </div>
        <h1>Product Details</h1>
        <p>View complete product information and inventory status.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('products.index') }}"
           class="btn btn-light border rounded-3 px-3 py-2">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>

        <a href="{{ route('products.edit', $product) }}"
           class="btn btn-primary rounded-3 px-3 py-2">
            <i class="bi bi-pencil-square me-2"></i>Edit Product
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- Product Image --}}
    <div class="col-12 col-lg-5">
        <div class="content-card h-100">

            <div class="product-image-display">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}">
                @else
                    <div class="text-center text-secondary">
                        <i class="bi bi-controller" style="font-size:65px;"></i>
                        <p class="mt-2 mb-0 small">No product image available</p>
                    </div>
                @endif
            </div>

            <div class="mt-4">
                <div class="text-secondary text-uppercase fw-bold mb-2"
                     style="font-size:10px;letter-spacing:1.5px;">
                    PRODUCT IDENTIFIER
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">
                        #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                    </span>

                    <span class="badge rounded-pill px-3 py-2"
                          style="background:#edf2ff;color:#4776ff;">
                        Registered Product
                    </span>
                </div>
            </div>

        </div>
    </div>

    {{-- Product Details --}}
    <div class="col-12 col-lg-7">

        <div class="content-card mb-4">

            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <div class="text-uppercase fw-bold mb-2"
                         style="font-size:10px;letter-spacing:1.5px;color:#4776ff;">
                        PRODUCT INFORMATION
                    </div>

                    <h2 class="fw-bold mb-2" style="font-size:25px;letter-spacing:-.7px;">
                        {{ $product->name }}
                    </h2>

                    <p class="text-secondary mb-0" style="font-size:12px;">
                        Product #{{ $product->id }}
                    </p>
                </div>

                @if ($product->stock_quantity > 10)
                    <span class="stock-badge stock-good">
                        <span class="stock-dot"></span>In Stock
                    </span>
                @elseif ($product->stock_quantity > 0)
                    <span class="stock-badge stock-low">
                        <span class="stock-dot"></span>Low Stock
                    </span>
                @else
                    <span class="stock-badge stock-empty">
                        <span class="stock-dot"></span>Out of Stock
                    </span>
                @endif
            </div>

            <div class="detail-divider"></div>

            <div class="row g-3">

                <div class="col-12 col-sm-6">
                    <div class="detail-label">SELLING PRICE</div>
                    <div class="detail-value price-value">
                        ₱{{ number_format($product->price, 2) }}
                    </div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">AVAILABLE STOCK</div>
                    <div class="detail-value">
                        {{ number_format($product->stock_quantity) }}
                        <span class="text-secondary fs-6 fw-normal">units</span>
                    </div>
                </div>

            </div>

        </div>

        {{-- Inventory Status --}}
        <div class="content-card mb-4">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-activity me-2" style="color:#4776ff;"></i>
                Inventory Status
            </h6>

            @php
                $stock = $product->stock_quantity;
                $stockPercentage = min(($stock / 100) * 100, 100);
            @endphp

            <div class="d-flex justify-content-between mb-2">
                <span class="text-secondary" style="font-size:12px;">
                    Current stock level
                </span>
                <span class="fw-semibold" style="font-size:12px;">
                    {{ $stock }} units
                </span>
            </div>

            <div class="progress" style="height:9px;background:#edf0f5;border-radius:20px;">
                <div class="progress-bar"
                     role="progressbar"
                     style="
                        width:{{ $stockPercentage }}%;
                        background:{{ $stock > 10 ? '#18a66a' : ($stock > 0 ? '#e6a23c' : '#dc3545') }};
                        border-radius:20px;
                     "
                     aria-valuenow="{{ $stockPercentage }}"
                     aria-valuemin="0"
                     aria-valuemax="100">
                </div>
            </div>

            <div class="text-secondary mt-2" style="font-size:10px;">
                Visual stock indicator based on a 100-unit reference scale.
            </div>

        </div>

        {{-- Record Information --}}
        <div class="content-card">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-clock-history me-2" style="color:#4776ff;"></i>
                Record Information
            </h6>

            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <div class="detail-label">DATE CREATED</div>
                    <div class="small fw-semibold">
                        {{ $product->created_at->format('F d, Y') }}
                    </div>
                    <div class="text-secondary" style="font-size:11px;">
                        {{ $product->created_at->format('h:i A') }}
                    </div>
                </div>

                <div class="col-12 col-sm-6">
                    <div class="detail-label">LAST UPDATED</div>
                    <div class="small fw-semibold">
                        {{ $product->updated_at->format('F d, Y') }}
                    </div>
                    <div class="text-secondary" style="font-size:11px;">
                        {{ $product->updated_at->format('h:i A') }}
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<style>
    .product-image-display {
        min-height: 320px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 13px;
        background: #f8f9fc;
        border: 1px solid #eaebf1;
    }

    .product-image-display img {
        width: 100%;
        height: 320px;
        object-fit: contain;
        padding: 20px;
    }

    .detail-divider {
        height: 1px;
        background: #eaebf1;
        margin: 20px 0;
    }

    .detail-label {
        color: #9298a8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .detail-value {
        font-size: 23px;
        font-weight: 800;
        color: #202438;
    }

    .price-value {
        color: #4776ff;
    }

    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .stock-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .stock-good {
        color: #168657;
        background: #eafaf3;
    }

    .stock-good .stock-dot { background: #18a66a; }

    .stock-low {
        color: #a76a1b;
        background: #fff4e5;
    }

    .stock-low .stock-dot { background: #e6a23c; }

    .stock-empty {
        color: #c33d4b;
        background: #fff0f1;
    }

    .stock-empty .stock-dot { background: #dc3545; }
</style>

@endsection
