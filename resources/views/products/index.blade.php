
@extends('layouts.app')

@section('title', 'Products')
@section('page-title', 'Product Inventory')

@section('content')

<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="text-uppercase fw-bold mb-2"
             style="font-size:10px;letter-spacing:2px;color:#4776ff;">
            INVENTORY MANAGEMENT
        </div>

        <h1>Products</h1>
        <p>Manage your gaming and tech product inventory.</p>
    </div>

    <a href="{{ route('products.create') }}"
       class="btn btn-primary rounded-3 px-4 py-2">
        <i class="bi bi-plus-lg me-2"></i>Add Product
    </a>
</div>

{{-- Inventory Summary --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-sm-4">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="product-stat-icon" style="background:#edf2ff;color:#4776ff;">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">Total Products</div>
                    <div class="fw-bold fs-4">{{ $products->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-4">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="product-stat-icon" style="background:#eafaf3;color:#18a66a;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">In Stock</div>
                    <div class="fw-bold fs-4">
                        {{ $products->where('stock_quantity', '>', 10)->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-4">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="product-stat-icon" style="background:#fff2e8;color:#e58a36;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">Low / Out of Stock</div>
                    <div class="fw-bold fs-4">
                        {{ $products->where('stock_quantity', '<=', 10)->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Product Inventory Table --}}
<div class="content-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Inventory List</h5>
            <p class="text-secondary mb-0" style="font-size:12px;">
                View and manage all registered products.
            </p>
        </div>

        <div class="position-relative" style="width:100%;max-width:280px;">
            <i class="bi bi-search position-absolute"
               style="left:13px;top:50%;transform:translateY(-50%);color:#9298a8;"></i>

            <input type="text"
                   id="productSearch"
                   class="form-control rounded-3 ps-5"
                   placeholder="Search products..."
                   style="font-size:12px;min-height:42px;">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle product-table mb-0">
            <thead>
                <tr>
                    <th>PRODUCT</th>
                    <th>PRICE</th>
                    <th>STOCK</th>
                    <th>DATE ADDED</th>
                    <th class="text-end">ACTIONS</th>
                </tr>
            </thead>

            <tbody id="productTableBody">

                @forelse ($products as $product)
                    <tr class="product-row">

                        {{-- Product information --}}
                        <td>
                            <div class="d-flex align-items-center gap-3">

                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="product-thumbnail">
                                @else
                                    <div class="product-placeholder">
                                        <i class="bi bi-controller"></i>
                                    </div>
                                @endif

                                <div>
                                    <div class="fw-semibold text-dark product-name">
                                        {{ $product->name }}
                                    </div>
                                    <div class="text-secondary" style="font-size:11px;">
                                        Product #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>

                            </div>
                        </td>

                        {{-- Price --}}
                        <td>
                            <span class="fw-semibold text-dark">
                                ₱{{ number_format($product->price, 2) }}
                            </span>
                        </td>

                        {{-- Stock status --}}
                        <td>
                            @if ($product->stock_quantity > 10)
                                <span class="stock-badge stock-good">
                                    <span class="stock-dot"></span>
                                    {{ $product->stock_quantity }} Available
                                </span>
                            @elseif ($product->stock_quantity > 0)
                                <span class="stock-badge stock-low">
                                    <span class="stock-dot"></span>
                                    {{ $product->stock_quantity }} Remaining
                                </span>
                            @else
                                <span class="stock-badge stock-empty">
                                    <span class="stock-dot"></span>
                                    Out of Stock
                                </span>
                            @endif
                        </td>

                        {{-- Date --}}
                        <td>
                            <span class="text-secondary" style="font-size:12px;">
                                {{ $product->created_at->format('M d, Y') }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="d-flex justify-content-end gap-2">

                                <a href="{{ route('products.show', $product) }}"
                                   class="action-btn action-view"
                                   title="View Product">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('products.edit', $product) }}"
                                   class="action-btn action-edit"
                                   title="Edit Product">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete {{ addslashes($product->name) }}?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn action-delete"
                                            title="Delete Product">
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
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <h6 class="fw-bold">No products yet</h6>
                            <p class="text-secondary small mb-3">
                                Start building your inventory by adding your first product.
                            </p>
                            <a href="{{ route('products.create') }}"
                               class="btn btn-primary btn-sm rounded-3 px-3">
                                <i class="bi bi-plus-lg me-1"></i>Add Product
                            </a>
                        </td>
                    </tr>
                @endforelse

                <tr id="noSearchResults" style="display:none;">
                    <td colspan="5" class="text-center py-4 text-secondary">
                        <i class="bi bi-search me-2"></i>No matching products found.
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
        <span class="text-secondary" style="font-size:11px;">
            Showing {{ $products->count() }} product(s)
        </span>

        <span class="text-secondary" style="font-size:11px;">
            BYTEZONE INVENTORY SYSTEM
        </span>
    </div>

</div>

<style>
    .product-stat-icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .product-table thead th {
        padding: 14px 12px;
        color: #9298a8;
        background: #f8f9fc;
        border-bottom: 1px solid #eaebf1;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .product-table tbody td {
        padding: 15px 12px;
        border-bottom: 1px solid #f0f1f5;
        font-size: 12px;
    }

    .product-table tbody tr:last-child td {
        border-bottom: none;
    }

    .product-row:hover {
        background: #fafbff;
    }

    .product-thumbnail,
    .product-placeholder {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #eaebf1;
    }

    .product-placeholder {
        display: grid;
        place-items: center;
        color: #8296d8;
        background: #edf2ff;
        font-size: 21px;
    }

    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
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
        const searchInput = document.getElementById('productSearch');
        const productRows = document.querySelectorAll('.product-row');
        const noResults = document.getElementById('noSearchResults');

        searchInput.addEventListener('input', function () {
            const searchValue = this.value.toLowerCase().trim();
            let visibleCount = 0;

            productRows.forEach(function (row) {
                const productName = row.querySelector('.product-name').textContent.toLowerCase();
                const matches = productName.includes(searchValue);

                row.style.display = matches ? '' : 'none';

                if (matches) {
                    visibleCount++;
                }
            });

            noResults.style.display =
                visibleCount === 0 && productRows.length > 0 ? '' : 'none';
        });
    });
</script>
@endpush
