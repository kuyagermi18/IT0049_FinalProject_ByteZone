
@extends('layouts.app')

@section('title', 'Transaction Details')
@section('page-title', 'Transaction Details')

@section('content')

<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#4776ff;">
            TRANSACTIONS / RECEIPT
        </div>
        <h1>Transaction Details</h1>
        <p>Review the completed sale and transaction information.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('sales.index') }}" class="btn btn-light border rounded-3 px-3 py-2">
            <i class="bi bi-arrow-left me-2"></i>Sales History
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary rounded-3 px-3 py-2">
            <i class="bi bi-printer me-2"></i>Print Receipt
        </button>
    </div>
</div>

<div class="row g-4">

    <div class="col-12 col-lg-7">
        <div class="content-card receipt-card" id="receipt">

            <div class="text-center receipt-header">
                <div class="receipt-brand-icon mx-auto mb-3">
                    <i class="bi bi-pc-display-horizontal"></i>
                </div>
                <h3 class="fw-bold mb-1">BYTEZONE</h3>
                <div class="text-secondary" style="font-size:10px;letter-spacing:2px;">GAMING & TECH STORE</div>
                <div class="receipt-success mt-3">
                    <i class="bi bi-check-circle-fill me-1"></i>Transaction Completed
                </div>
            </div>

            <div class="receipt-separator"></div>

            <div class="d-flex justify-content-between gap-3 mb-2">
                <span class="text-secondary" style="font-size:11px;">Transaction Number</span>
                <strong style="font-size:12px;">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</strong>
            </div>

            <div class="d-flex justify-content-between gap-3 mb-2">
                <span class="text-secondary" style="font-size:11px;">Date</span>
                <strong style="font-size:12px;">{{ $sale->created_at->format('M d, Y') }}</strong>
            </div>

            <div class="d-flex justify-content-between gap-3 mb-2">
                <span class="text-secondary" style="font-size:11px;">Time</span>
                <strong style="font-size:12px;">{{ $sale->created_at->format('h:i A') }}</strong>
            </div>

            <div class="receipt-separator"></div>

            <div class="text-uppercase fw-bold mb-3" style="font-size:10px;letter-spacing:1.5px;color:#9298a8;">
                Purchased Item
            </div>

            <div class="d-flex justify-content-between gap-3 mb-3">
                <div>
                    <div class="fw-bold" style="font-size:14px;">
                        {{ $sale->product->name ?? 'Product unavailable' }}
                    </div>
                    <div class="text-secondary mt-1" style="font-size:11px;">
                        Product ID: {{ $sale->product_id }}
                    </div>
                    <div class="text-secondary mt-1" style="font-size:11px;">
                        Quantity: {{ $sale->quantity }}
                    </div>
                </div>

                <div class="text-end">
                    <div class="fw-bold" style="font-size:14px;">
                        ₱{{ number_format($sale->total_price, 2) }}
                    </div>
                    <div class="text-secondary mt-1" style="font-size:10px;">Line Total</div>
                </div>
            </div>

            <div class="receipt-separator"></div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-secondary" style="font-size:12px;">Quantity</span>
                <strong style="font-size:12px;">{{ $sale->quantity }} unit(s)</strong>
            </div>

            <div class="d-flex justify-content-between align-items-center receipt-total">
                <span class="fw-bold">TOTAL</span>
                <span>₱{{ number_format($sale->total_price, 2) }}</span>
            </div>

            <div class="receipt-separator"></div>

            <div class="text-center py-2">
                <div class="fw-bold mb-1" style="font-size:12px;">Thank you for shopping at BYTEZONE!</div>
                <div class="text-secondary" style="font-size:10px;">Keep your receipt for transaction reference.</div>
            </div>

        </div>
    </div>

    <div class="col-12 col-lg-5">

        <div class="content-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="sale-detail-icon"><i class="bi bi-person-vcard"></i></div>
                <div>
                    <h5 class="fw-bold mb-1">Customer Details</h5>
                    <p class="text-secondary mb-0" style="font-size:11px;">Customer associated with this transaction.</p>
                </div>
            </div>

            @if ($sale->customer)
                <div class="fw-bold mb-1">{{ $sale->customer->full_name }}</div>
                <div class="text-secondary" style="font-size:12px;">
                    {{ $sale->customer->email ?: 'No email provided' }}
                </div>
                <div class="text-secondary mt-1" style="font-size:12px;">
                    {{ $sale->customer->phone ?: 'No phone provided' }}
                </div>
            @else
                <div class="d-flex align-items-center gap-3">
                    <div class="walkin-icon"><i class="bi bi-person"></i></div>
                    <div>
                        <div class="fw-semibold">Walk-in Customer</div>
                        <div class="text-secondary" style="font-size:11px;">No registered customer selected.</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="content-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="sale-detail-icon"><i class="bi bi-person-badge"></i></div>
                <div>
                    <h5 class="fw-bold mb-1">Processed By</h5>
                    <p class="text-secondary mb-0" style="font-size:11px;">Staff member who recorded the sale.</p>
                </div>
            </div>

            <div class="fw-bold">{{ $sale->staff->full_name ?? 'Unknown Staff' }}</div>
            <div class="text-secondary mt-1" style="font-size:11px;">
                {{ $sale->staff->username ?? 'Staff account unavailable' }}
            </div>
        </div>

        <div class="content-card">
            <h6 class="fw-bold mb-3">
                <i class="bi bi-info-circle me-2" style="color:#4776ff;"></i>
                Transaction Information
            </h6>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-secondary" style="font-size:11px;">Transaction ID</span>
                <strong style="font-size:11px;">#{{ $sale->id }}</strong>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-secondary" style="font-size:11px;">Product Reference</span>
                <strong style="font-size:11px;">#{{ $sale->product_id }}</strong>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-secondary" style="font-size:11px;">Quantity Sold</span>
                <strong style="font-size:11px;">{{ $sale->quantity }}</strong>
            </div>

            <div class="d-flex justify-content-between">
                <span class="text-secondary" style="font-size:11px;">Recorded On</span>
                <strong style="font-size:11px;">{{ $sale->created_at->format('M d, Y') }}</strong>
            </div>

            <div class="alert alert-info mt-4 mb-0" style="font-size:11px;">
                <i class="bi bi-lock me-2"></i>
                Completed sales are read-only. Transaction editing and deletion are disabled.
            </div>
        </div>

    </div>
</div>

<style>
    .receipt-header { padding:10px 0 5px; }
    .receipt-brand-icon {
        width:55px;height:55px;display:grid;place-items:center;
        border-radius:17px;background:#edf2ff;color:#4776ff;font-size:25px;
    }
    .receipt-success {
        display:inline-block;padding:7px 12px;border-radius:20px;
        background:#eafaf3;color:#168657;font-size:10px;font-weight:700;
    }
    .receipt-separator {
        border-top:1px dashed #dfe2eb;margin:22px 0;
    }
    .receipt-total {
        margin-top:18px;padding:17px 0;border-top:1px solid #eaebf1;
        color:#202438;font-size:15px;
    }
    .receipt-total span:last-child { color:#4776ff;font-size:22px;font-weight:800; }
    .sale-detail-icon {
        width:43px;height:43px;display:grid;place-items:center;
        border-radius:12px;background:#edf2ff;color:#4776ff;font-size:18px;
    }
    .walkin-icon {
        width:42px;height:42px;display:grid;place-items:center;
        border-radius:12px;background:#f1f2f6;color:#747b8d;font-size:18px;
    }

    @media print {
        body * { visibility:hidden !important; }
        #receipt, #receipt * { visibility:visible !important; }
        #receipt {
            position:absolute !important;left:0 !important;top:0 !important;
            width:100% !important;max-width:100% !important;
            border:0 !important;box-shadow:none !important;
        }
        .receipt-card { padding:25px !important; }
        @page { size: auto; margin: 12mm; }
    }
</style>

@endsection
