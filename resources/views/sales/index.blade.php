
@extends('layouts.app')

@section('title', 'Sales History')
@section('page-title', 'Sales History')

@section('content')

<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#4776ff;">
            TRANSACTIONS / SALES RECORDS
        </div>
        <h1>Sales History</h1>
        <p>Monitor completed transactions and review sales records.</p>
    </div>

    <a href="{{ route('sales.create') }}" class="btn btn-primary rounded-3 px-4 py-2">
        <i class="bi bi-cart-plus me-2"></i>New Transaction
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="sales-stat-icon" style="background:#edf2ff;color:#4776ff;">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">Total Transactions</div>
                    <div class="fw-bold fs-4">{{ $sales->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="sales-stat-icon" style="background:#eafaf3;color:#18a66a;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">Total Sales Recorded</div>
                    <div class="fw-bold fs-4">₱{{ number_format($sales->sum('total_price'), 2) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Transaction Records</h5>
            <p class="text-secondary mb-0" style="font-size:12px;">A record of all processed sales.</p>
        </div>

        <div class="position-relative" style="width:100%;max-width:290px;">
            <i class="bi bi-search position-absolute" style="left:13px;top:50%;transform:translateY(-50%);color:#9298a8;"></i>
            <input type="text" id="salesSearch" class="form-control rounded-3 ps-5"
                   placeholder="Search transaction..." style="font-size:12px;min-height:42px;">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle sales-table mb-0">
            <thead>
                <tr>
                    <th>TRANSACTION</th>
                    <th>PRODUCT</th>
                    <th>CUSTOMER</th>
                    <th>STAFF</th>
                    <th>QUANTITY</th>
                    <th>TOTAL</th>
                    <th>DATE</th>
                    <th class="text-end">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr class="sale-row">
                        <td>
                            <span class="transaction-code">
                                #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>

                        <td>
                            <div class="fw-semibold text-dark sale-product">
                                {{ $sale->product->name ?? 'Product unavailable' }}
                            </div>
                            <div class="text-secondary" style="font-size:10px;">
                                Product ID: {{ $sale->product_id }}
                            </div>
                        </td>

                        <td class="sale-customer">
                            {{ $sale->customer->full_name ?? 'Walk-in Customer' }}
                        </td>

                        <td class="sale-staff">
                            {{ $sale->staff->full_name ?? 'Unknown Staff' }}
                        </td>

                        <td>
                            <span class="quantity-pill">{{ $sale->quantity }}</span>
                        </td>

                        <td>
                            <span class="fw-bold text-dark">₱{{ number_format($sale->total_price, 2) }}</span>
                        </td>

                        <td>
                            <div style="font-size:12px;">{{ $sale->created_at->format('M d, Y') }}</div>
                            <div class="text-secondary" style="font-size:10px;">{{ $sale->created_at->format('h:i A') }}</div>
                        </td>

                        <td class="text-end">
                            <a href="{{ route('sales.show', $sale) }}"
                               class="action-btn action-view" title="View Transaction">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="empty-icon mb-3"><i class="bi bi-receipt-cutoff"></i></div>
                            <h6 class="fw-bold">No transactions yet</h6>
                            <p class="text-secondary small mb-3">Your completed sales will appear here.</p>
                            <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm rounded-3 px-3">
                                <i class="bi bi-cart-plus me-1"></i>Start a Sale
                            </a>
                        </td>
                    </tr>
                @endforelse

                <tr id="noSalesResults" style="display:none;">
                    <td colspan="8" class="text-center py-4 text-secondary">
                        <i class="bi bi-search me-2"></i>No matching transactions found.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
        <span class="text-secondary" style="font-size:11px;">{{ $sales->count() }} transaction(s) displayed</span>
        <span class="text-secondary" style="font-size:11px;">BYTEZONE TRANSACTION RECORDS</span>
    </div>
</div>

<style>
    .sales-stat-icon {
        width:46px;height:46px;display:grid;place-items:center;
        border-radius:12px;font-size:20px;flex-shrink:0;
    }
    .sales-table thead th {
        padding:14px 12px;color:#9298a8;background:#f8f9fc;
        border-bottom:1px solid #eaebf1;font-size:10px;font-weight:700;
        letter-spacing:1px;white-space:nowrap;
    }
    .sales-table tbody td {
        padding:15px 12px;border-bottom:1px solid #f0f1f5;
        font-size:12px;white-space:nowrap;
    }
    .sales-table tbody tr:last-child td { border-bottom:none; }
    .sale-row:hover { background:#fafbff; }
    .transaction-code {
        color:#4776ff;background:#edf2ff;padding:6px 9px;
        border-radius:7px;font-size:11px;font-weight:700;
    }
    .quantity-pill {
        display:inline-block;min-width:30px;text-align:center;
        padding:5px 8px;border-radius:7px;background:#f1f2f6;
        color:#42495a;font-weight:700;
    }
    .action-btn {
        width:32px;height:32px;display:inline-grid;place-items:center;
        border:1px solid #e9eaf0;border-radius:8px;background:white;
        color:#4776ff;font-size:13px;text-decoration:none;transition:.2s;
    }
    .action-btn:hover { background:#edf2ff; }
    .empty-icon { color:#9aabd8;font-size:35px; }
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('salesSearch');
    const rows = document.querySelectorAll('.sale-row');
    const noResults = document.getElementById('noSalesResults');

    input.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        let count = 0;

        rows.forEach(row => {
            const match = row.textContent.toLowerCase().includes(query);
            row.style.display = match ? '' : 'none';
            if (match) count++;
        });

        noResults.style.display = count === 0 && rows.length > 0 ? '' : 'none';
    });
});
</script>
@endpush
