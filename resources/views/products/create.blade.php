
@extends('layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add New Product')

@section('content')

<div class="page-heading">
    <div class="text-uppercase fw-bold mb-2"
         style="font-size:10px;letter-spacing:2px;color:#4776ff;">
        INVENTORY MANAGEMENT / PRODUCTS
    </div>
    <h1>Add New Product</h1>
    <p>Add a new item to your BYTEZONE inventory.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <div class="fw-bold mb-2">
            <i class="bi bi-exclamation-circle me-2"></i>
            Please check the following errors:
        </div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="row g-4">

        {{-- Product Information --}}
        <div class="col-12 col-lg-8">
            <div class="content-card">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="form-section-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Product Information</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">
                            Enter the basic details of your product.
                        </p>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="name" class="form-label fw-semibold">
                        Product Name <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control modern-input @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="e.g. Mechanical Gaming Keyboard"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <label for="price" class="form-label fw-semibold">
                            Selling Price <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <span class="input-group-text modern-addon">₱</span>
                            <input
                                type="number"
                                name="price"
                                id="price"
                                class="form-control modern-input @error('price') is-invalid @enderror"
                                value="{{ old('price') }}"
                                placeholder="0.00"
                                min="0.01"
                                step="0.01"
                                required
                            >
                        </div>

                        @error('price')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Enter the product's selling price.</div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="stock_quantity" class="form-label fw-semibold">
                            Stock Quantity <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <input
                                type="number"
                                name="stock_quantity"
                                id="stock_quantity"
                                class="form-control modern-input @error('stock_quantity') is-invalid @enderror"
                                value="{{ old('stock_quantity', 0) }}"
                                placeholder="0"
                                min="0"
                                step="1"
                                required
                            >
                            <span class="input-group-text modern-addon">Units</span>
                        </div>

                        @error('stock_quantity')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Number of available units.</div>
                    </div>

                </div>

            </div>
        </div>

        {{-- Product Image --}}
        <div class="col-12 col-lg-4">
            <div class="content-card h-100">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="form-section-icon">
                        <i class="bi bi-image"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Product Image</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">
                            Upload a product photo.
                        </p>
                    </div>
                </div>

                <div class="image-preview-container mb-3">
                    <img id="imagePreview"
                         src=""
                         alt="Product preview"
                         style="display:none;">

                    <div id="imagePlaceholder" class="text-center">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <div class="fw-semibold mt-2">Image Preview</div>
                        <div class="text-secondary mt-1" style="font-size:11px;">
                            Your product image will appear here.
                        </div>
                    </div>
                </div>

                <label for="image" class="form-label fw-semibold">
                    Choose Image
                </label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    class="form-control modern-input @error('image') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <div class="form-text mt-2">
                    Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 2MB.
                </div>

                <button type="button"
                        id="removeImage"
                        class="btn btn-sm btn-light border w-100 mt-3"
                        style="display:none;">
                    <i class="bi bi-x-circle me-1"></i> Remove Image
                </button>

            </div>
        </div>

    </div>

    {{-- Form Actions --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
        <a href="{{ route('products.index') }}"
           class="btn btn-light border rounded-3 px-4 py-2">
            <i class="bi bi-arrow-left me-2"></i>Back to Products
        </a>

        <button type="submit" class="btn btn-primary rounded-3 px-4 py-2">
            <i class="bi bi-check2-circle me-2"></i>Save Product
        </button>
    </div>

</form>

<style>
    .form-section-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #edf2ff;
        color: #4776ff;
        font-size: 19px;
    }

    .modern-input {
        min-height: 46px;
        border: 1px solid #e3e6ee;
        border-radius: 9px;
        font-size: 13px;
    }

    .modern-input:focus {
        border-color: #7595ff;
        box-shadow: 0 0 0 3px rgba(71,118,255,.10);
    }

    .modern-addon {
        min-height: 46px;
        border-color: #e3e6ee;
        background: #f8f9fc;
        color: #646c80;
        font-size: 13px;
    }

    .form-label {
        font-size: 12px;
        color: #30364a;
    }

    .form-text {
        color: #9298a8;
        font-size: 11px;
    }

    .image-preview-container {
        min-height: 210px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px dashed #cbd3e5;
        border-radius: 12px;
        background: #f8f9fc;
    }

    #imagePreview {
        width: 100%;
        height: 210px;
        object-fit: contain;
        padding: 10px;
    }

    #imagePlaceholder {
        padding: 25px 12px;
        color: #929bb0;
    }

    #imagePlaceholder i {
        font-size: 38px;
        color: #7595ff;
    }
</style>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const imagePlaceholder = document.getElementById('imagePlaceholder');
        const removeButton = document.getElementById('removeImage');

        let previewUrl = null;

        imageInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG, or WEBP image.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Image size must not exceed 2MB.');
                this.value = '';
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);

            imagePreview.src = previewUrl;
            imagePreview.style.display = 'block';
            imagePlaceholder.style.display = 'none';
            removeButton.style.display = 'block';
        });

        removeButton.addEventListener('click', function () {
            imageInput.value = '';

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            imagePreview.src = '';
            imagePreview.style.display = 'none';
            imagePlaceholder.style.display = 'block';
            removeButton.style.display = 'none';
        });
    });
</script>
@endpush
