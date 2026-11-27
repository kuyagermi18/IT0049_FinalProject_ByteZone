
@extends('layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customer Management')

@section('content')

<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="text-uppercase fw-bold mb-2"
             style="font-size:10px;letter-spacing:2px;color:#4776ff;">
            CUSTOMER RELATIONSHIP MANAGEMENT
        </div>
        <h1>Customers</h1>
        <p>Manage your BYTEZONE customer directory and contact information.</p>
    </div>

    <a href="{{ route('customers.create') }}"
       class="btn btn-primary rounded-3 px-4 py-2">
        <i class="bi bi-person-plus me-2"></i>Add Customer
    </a>
</div>

{{-- Customer Summary --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="customer-stat-icon" style="background:#edf2ff;color:#4776ff;">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">Total Customers</div>
                    <div class="fw-bold fs-4">{{ $customers->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="customer-stat-icon" style="background:#eafaf3;color:#18a66a;">
                    <i class="bi bi-envelope-check"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">With Email Address</div>
                    <div class="fw-bold fs-4">
                        {{ $customers->whereNotNull('email')->filter(fn($customer) => trim($customer->email) !== '')->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Customer Directory --}}
<div class="content-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Customer Directory</h5>
            <p class="text-secondary mb-0" style="font-size:12px;">
                View and manage registered customers.
            </p>
        </div>

        <div class="position-relative" style="width:100%;max-width:280px;">
            <i class="bi bi-search position-absolute"
               style="left:13px;top:50%;transform:translateY(-50%);color:#9298a8;"></i>

            <input type="text"
                   id="customerSearch"
                   class="form-control rounded-3 ps-5"
                   placeholder="Search customers..."
                   style="font-size:12px;min-height:42px;">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle customer-table mb-0">
            <thead>
                <tr>
                    <th>CUSTOMER</th>
                    <th>EMAIL ADDRESS</th>
                    <th>PHONE NUMBER</th>
                    <th>DATE REGISTERED</th>
                    <th class="text-end">ACTIONS</th>
                </tr>
            </thead>

            <tbody id="customerTableBody">

                @forelse ($customers as $customer)
                    <tr class="customer-row">

                        {{-- Customer --}}
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="customer-avatar">
                                    {{ strtoupper(substr(trim($customer->full_name), 0, 1)) }}
                                </div>

                                <div>
                                    <div class="fw-semibold text-dark customer-name">
                                        {{ $customer->full_name }}
                                    </div>
                                    <div class="text-secondary" style="font-size:11px;">
                                        Customer #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Email --}}
                        <td>
                            @if ($customer->email)
                                <span class="text-secondary customer-email">
                                    <i class="bi bi-envelope me-1"></i>
                                    {{ $customer->email }}
                                </span>
                            @else
                                <span class="text-secondary fst-italic">Not provided</span>
                            @endif
                        </td>

                        {{-- Phone --}}
                        <td>
                            @if ($customer->phone)
                                <span class="text-secondary customer-phone">
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $customer->phone }}
                                </span>
                            @else
                                <span class="text-secondary fst-italic">Not provided</span>
                            @endif
                        </td>

                        {{-- Registration Date --}}
                        <td>
                            <span class="text-secondary" style="font-size:12px;">
                                {{ $customer->created_at->format('M d, Y') }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="d-flex justify-content-end gap-2">

                                <a href="{{ route('customers.show', $customer) }}"
                                   class="action-btn action-view"
                                   title="View Customer">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('customers.edit', $customer) }}"
                                   class="action-btn action-edit"
                                   title="Edit Customer">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('customers.destroy', $customer) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn action-delete"
                                            title="Delete Customer">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-icon mb-3">
                                <i class="bi bi-people"></i>
                            </div>
                            <h6 class="fw-bold">No customers yet</h6>
                            <p class="text-secondary small mb-3">
                                Start building your customer directory.
                            </p>
                            <a href="{{ route('customers.create') }}"
                               class="btn btn-primary btn-sm rounded-3 px-3">
                                <i class="bi bi-person-plus me-1"></i>Add Customer
                            </a>
                        </td>
                    </tr>
                @endforelse

                <tr id="noCustomerResults" style="display:none;">
                    <td colspan="5" class="text-center py-4 text-secondary">
                        <i class="bi bi-search me-2"></i>No matching customers found.
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
        <span class="text-secondary" style="font-size:11px;">
            Showing {{ $customers->count() }} customer(s)
        </span>

        <span class="text-secondary" style="font-size:11px;">
            BYTEZONE CUSTOMER DIRECTORY
        </span>
    </div>

</div>

<style>
    .customer-stat-icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .customer-table thead th {
        padding: 14px 12px;
        color: #9298a8;
        background: #f8f9fc;
        border-bottom: 1px solid #eaebf1;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .customer-table tbody td {
        padding: 15px 12px;
        border-bottom: 1px solid #f0f1f5;
        font-size: 12px;
        white-space: nowrap;
    }

    .customer-table tbody tr:last-child td {
        border-bottom: none;
    }

    .customer-row:hover {
        background: #fafbff;
    }

    .customer-avatar {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 12px;
        color: #4776ff;
        background: #edf2ff;
        font-size: 15px;
        font-weight: 700;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        display: inline-grid;
        place-items: center;
        border: 1px solid #e9eaf0;
        border-radius: 8px;
        background: white;
        font-size: 13px;
        text-decoration: none;
        transition: .2s ease;
        cursor: pointer;
    }

    .action-view { color: #4776ff; }
    .action-edit { color: #d18a27; }
    .action-delete { color: #dc4b5a; }

    .action-view:hover {
        background: #edf2ff;
        border-color: #d5e0ff;
    }

    .action-edit:hover {
        background: #fff6e9;
        border-color: #f5dfb9;
    }

    .action-delete:hover {
        background: #fff0f1;
        border-color: #f4cbd0;
    }

    .empty-icon {
        color: #9aabd8;
        font-size: 35px;
    }
</style>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('customerSearch');
        const customerRows = document.querySelectorAll('.customer-row');
        const noResults = document.getElementById('noCustomerResults');

        searchInput.addEventListener('input', function () {
            const searchValue = this.value.toLowerCase().trim();
            let visibleCount = 0;

            customerRows.forEach(function (row) {
                const searchableText = [
                    row.querySelector('.customer-name')?.textContent || '',
                    row.querySelector('.customer-email')?.textContent || '',
                    row.querySelector('.customer-phone')?.textContent || ''
                ].join(' ').toLowerCase();

                const matches = searchableText.includes(searchValue);

                row.style.display = matches ? '' : 'none';

                if (matches) {
                    visibleCount++;
                }
            });

            noResults.style.display =
                visibleCount === 0 && customerRows.length > 0 ? '' : 'none';
        });
    });
</script>
@endpush
