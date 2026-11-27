
@extends('layouts.app')

@section('title', 'New Sale')
@section('page-title', 'POS Checkout')

@section('content')

<div class="page-heading">
    <div class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#4776ff;">
        POINT OF SALE / CHECKOUT TERMINAL
    </div>
    <h1>New Transaction</h1>
    <p>Choose a product, assign a customer, and process the sale.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <strong><i class="bi bi-exclamation-circle me-2"></i>Unable to process transaction:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($products->isEmpty())
    <div class="content-card text-center py-5">
        <div class="empty-icon mb-3"><i class="bi bi-box-seam"></i></div>
        <h5 class="fw-bold">No products available for sale</h5>
        <p class="text-secondary small">Add products or replenish inventory before processing a transaction.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary rounded-3 px-4">
            <i class="bi bi-box-seam me-2"></i>Go to Inventory
        </a>
    </div>
@else

<form action="{{ route('sales.store') }}" method="POST" id="saleForm">
    @csrf

    <div class="row g-4">

        <div class="col-12 col-lg-8">

            <div class="content-card mb-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="checkout-icon"><i class="bi bi-pc-display"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Select Product</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">Choose an item from your available inventory.</p>
                    </div>
                </div>

                <label for="product_id" class="form-label fw-semibold">
                    Product <span class="text-danger">*</span>
                </label>

                <select name="product_id" id="product_id"
                        class="form-select checkout-input @error('product_id') is-invalid @enderror" required>
                    <option value="">Select a product...</option>

                    @foreach ($products as $product)
                        @if ($product->stock_quantity > 0)
                            <option value="{{ $product->id }}"
                                    data-price="{{ $product->price }}"
                                    data-stock="{{ $product->stock_quantity }}"
                                    data-name="{{ $product->name }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} — ₱{{ number_format($product->price, 2) }}
                                ({{ $product->stock_quantity }} available)
                            </option>
                        @endif
                    @endforeach
                </select>
                @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <div id="productPreview" class="product-preview mt-4" style="display:none;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <div class="text-secondary text-uppercase fw-bold mb-1" style="font-size:9px;letter-spacing:1px;">Selected Item</div>
                            <div class="fw-bold" id="selectedProductName">Product</div>
                            <div class="text-secondary mt-1" style="font-size:11px;">
                                Unit price: <span class="fw-semibold text-dark" id="selectedProductPrice">₱0.00</span>
                            </div>
                        </div>

                        <div class="text-end">
                            <div class="text-secondary mb-1" style="font-size:10px;">Available Stock</div>
                            <span class="stock-indicator" id="selectedProductStock">0 units</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-card mb-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="checkout-icon"><i class="bi bi-person"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Customer Information</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">Select a registered customer or process as a walk-in.</p>
                    </div>
                </div>

                <label for="customer_id" class="form-label fw-semibold">Customer</label>
                <select name="customer_id" id="customer_id" class="form-select checkout-input">
                    <option value="">Walk-in Customer</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}"
                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->full_name }}
                            @if ($customer->email)
                                — {{ $customer->email }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('customer_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="content-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="checkout-icon"><i class="bi bi-boxes"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Order Quantity</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">Enter the number of units to sell.</p>
                    </div>
                </div>

                <div class="row align-items-end g-3">
                    <div class="col-12 col-md-6">
                        <label for="quantity" class="form-label fw-semibold">
                            Quantity <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="quantity" id="quantity"
                               class="form-control checkout-input @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity', 1) }}" min="1" step="1" required>
                        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="quantity-hint" id="quantityHint">
                            <i class="bi bi-info-circle me-2"></i>Select a product to check available stock.
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-12 col-lg-4">
            <div class="checkout-summary">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <div class="text-uppercase fw-bold mb-1" style="font-size:9px;letter-spacing:2px;color:#aab5d1;">BYTEZONE POS</div>
                        <h5 class="fw-bold mb-0 text-white">Order Summary</h5>
                    </div>
                    <div class="summary-receipt-icon"><i class="bi bi-receipt"></i></div>
                </div>

                <div class="summary-line">
                    <span>Product</span>
                    <strong id="summaryProduct">Not selected</strong>
                </div>

                <div class="summary-line">
                    <span>Unit Price</span>
                    <strong id="summaryPrice">₱0.00</strong>
                </div>

                <div class="summary-line">
                    <span>Quantity</span>
                    <strong id="summaryQuantity">1</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-white-50" style="font-size:12px;">Estimated Total</span>
                    <span class="summary-total" id="summaryTotal">₱0.00</span>
                </div>

                <div class="summary-notice mb-4">
                    <i class="bi bi-shield-check me-2"></i>
                    Inventory will be updated after the transaction is successfully processed.
                </div>

                <button type="submit" class="btn btn-checkout w-100" id="checkoutButton">
                    <i class="bi bi-check2-circle me-2"></i>Complete Sale
                </button>

                <a href="{{ route('sales.index') }}" class="btn btn-outline-light w-100 mt-2 rounded-3">
                    Cancel Transaction
                </a>

                <div class="text-center text-white-50 mt-4" style="font-size:10px;">
                    BYTEZONE • POINT OF SALE SYSTEM
                </div>
            </div>
        </div>

    </div>
</form>

@endif

<style>
    .checkout-icon {
        width:44px;height:44px;display:grid;place-items:center;
        border-radius:12px;background:#edf2ff;color:#4776ff;font-size:19px;flex-shrink:0;
    }
    .checkout-input {
        min-height:47px;border:1px solid #e3e6ee;border-radius:9px;font-size:13px;
    }
    .checkout-input:focus {
        border-color:#7595ff;box-shadow:0 0 0 3px rgba(71,118,255,.10);
    }
    .form-label { font-size:12px;color:#30364a; }
    .product-preview {
        padding:17px;border:1px solid #e8ecf7;border-radius:12px;background:#f8f9ff;
    }
    .stock-indicator {
        display:inline-block;padding:6px 10px;border-radius:20px;
        background:#eafaf3;color:#168657;font-size:11px;font-weight:700;
    }
    .quantity-hint {
        padding:13px;background:#f6f7fb;border-radius:9px;
        color:#747b8d;font-size:11px;min-height:47px;display:flex;align-items:center;
    }
    .checkout-summary {
        position:sticky;top:20px;padding:25px;border-radius:17px;
        background:linear-gradient(145deg,#171e35,#252f50);
        box-shadow:0 12px 30px rgba(20,30,60,.14);
    }
    .summary-receipt-icon {
        width:43px;height:43px;display:grid;place-items:center;
        border-radius:12px;background:rgba(255,255,255,.1);
        color:#91adff;font-size:19px;
    }
    .summary-line {
        display:flex;justify-content:space-between;gap:12px;
        padding:13px 0;border-bottom:1px solid rgba(255,255,255,.09);
        color:#aab5d1;font-size:12px;
    }
    .summary-line strong {
        color:white;text-align:right;max-width:65%;overflow-wrap:anywhere;
    }
    .summary-divider { border-top:1px dashed rgba(255,255,255,.2);margin:20px 0; }
    .summary-total { color:#91adff;font-size:25px;font-weight:800; }
    .summary-notice {
        padding:12px;border-radius:9px;background:rgba(255,255,255,.07);
        color:#c1cbe0;font-size:10px;line-height:1.6;
    }
    .btn-checkout {
        padding:13px;border-radius:9px;background:#4776ff;color:white;
        font-size:13px;font-weight:700;border:0;transition:.2s;
    }
    .btn-checkout:hover { background:#3564ec;color:white;transform:translateY(-1px); }
    .btn-checkout:disabled { opacity:.65;cursor:not-allowed; }
    .empty-icon { color:#9aabd8;font-size:38px; }
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const productSelect = document.getElementById('product_id');
    if (!productSelect) return;

    const quantityInput = document.getElementById('quantity');
    const productPreview = document.getElementById('productPreview');
    const productName = document.getElementById('selectedProductName');
    const productPrice = document.getElementById('selectedProductPrice');
    const productStock = document.getElementById('selectedProductStock');
    const quantityHint = document.getElementById('quantityHint');

    const summaryProduct = document.getElementById('summaryProduct');
    const summaryPrice = document.getElementById('summaryPrice');
    const summaryQuantity = document.getElementById('summaryQuantity');
    const summaryTotal = document.getElementById('summaryTotal');

    let currentPrice = 0;
    let currentStock = 0;

    function money(value) {
        return '₱' + Number(value).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function updateSummary() {
        const selected = productSelect.options[productSelect.selectedIndex];
        const quantity = Math.max(1, parseInt(quantityInput.value) || 1);

        if (!selected || !selected.value) {
            productPreview.style.display = 'none';
            summaryProduct.textContent = 'Not selected';
            summaryPrice.textContent = money(0);
            summaryQuantity.textContent = quantity;
            summaryTotal.textContent = money(0);
            quantityHint.innerHTML = '<i class="bi bi-info-circle me-2"></i>Select a product to check available stock.';
            return;
        }

        currentPrice = parseFloat(selected.dataset.price) || 0;
        currentStock = parseInt(selected.dataset.stock) || 0;

        const name = selected.dataset.name || selected.textContent.trim();
        const total = currentPrice * quantity;

        productPreview.style.display = 'block';
        productName.textContent = name;
        productPrice.textContent = money(currentPrice);
        productStock.textContent = currentStock + ' units';

        summaryProduct.textContent = name;
        summaryPrice.textContent = money(currentPrice);
        summaryQuantity.textContent = quantity;
        summaryTotal.textContent = money(total);

        if (quantity > currentStock) {
            quantityHint.innerHTML = '<i class="bi bi-exclamation-triangle me-2 text-danger"></i>Quantity exceeds available stock (' + currentStock + ').';
            quantityHint.style.color = '#c0394b';
        } else {
            quantityHint.innerHTML = '<i class="bi bi-check-circle me-2 text-success"></i>' + (currentStock - quantity) + ' unit(s) will remain after this sale.';
            quantityHint.style.color = '#168657';
        }
    }

    productSelect.addEventListener('change', updateSummary);
    quantityInput.addEventListener('input', updateSummary);

    document.getElementById('saleForm').addEventListener('submit', function (event) {
        const selected = productSelect.value;
        const quantity = parseInt(quantityInput.value) || 0;

        if (!selected) {
            event.preventDefault();
            alert('Please select a product.');
            return;
        }

        if (quantity < 1 || quantity > currentStock) {
            event.preventDefault();
            alert('Please enter a valid quantity within the available stock.');
        }
    });

    updateSummary();
});
</script>
@endpush
