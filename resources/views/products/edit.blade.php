
@extends('layouts.app')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')

<div class="page-heading">
    <div class="text-uppercase fw-bold mb-2"
         style="font-size:10px;letter-spacing:2px;color:#4776ff;">
        INVENTORY MANAGEMENT / PRODUCTS
    </div>
    <h1>Edit Product</h1>
    <p>Update product information and inventory details.</p>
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

<form action="{{ route('products.update', $product) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-12 col-lg-8">
            <div class="content-card">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="form-section-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Product Information</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">
                            Modify the details of this product.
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
                        value="{{ old('name', $product->name) }}"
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
                                value="{{ old('price', $product->price) }}"
                                min="0.01"
                                step="0.01"
                                required
                            >
                        </div>

                        @error('price')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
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
                                value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                min="0"
                                step="1"
                                required
                            >

                            <span class="input-group-text modern-addon">Units</span>
                        </div>

                        @error('stock_quantity')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="mt-4 pt-3 border-top">
                    <div class="text-secondary" style="font-size:11px;">
                        <i class="bi bi-info-circle me-1"></i>
                        Product ID: #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                    </div>
                </div>

            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="content-card h-100">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="form-section-icon">
                        <i class="bi bi-image"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Product Image</h5>
                        <p class="text-secondary mb-0" style="font-size:12px;">
                            Update the product photo.
                        </p>
                    </div>
                </div>

                <div class="image-preview-container mb-3">

                    @if ($product->image)
                        <img id="imagePreview"
                             src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}">
                    @else
                        <img id="imagePreview"
                             src=""
                             alt="Product preview"
                             style="display:none;">
                    @endif

                    <div id="imagePlaceholder"
                         class="text-center"
                         style="{{ $product->image ? 'display:none;' : '' }}">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <div class="fw-semibold mt-2">No Image Available</div>
                        <div class="text-secondary mt-1" style="font-size:11px;">
                            Upload a product photo.
                        </div>
                    </div>

                </div>

                <label for="image" class="form-label fw-semibold">
                    Replace Image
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
                    JPG, JPEG, PNG, WEBP. Maximum size: 2MB.
                    Leave empty to keep the current image.
                </div>

                <button type="button"
                        id="resetImage"
                        class="btn btn-sm btn-light border w-100 mt-3"
                        style="display:none;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Restore Current Image
                </button>

            </div>
        </div>

    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">

        <a href="{{ route('products.index') }}"
           class="btn btn-light border rounded-3 px-4 py-2">
            <i class="bi bi-arrow-left me-2"></i>Back to Products
        </a>

        <button type="submit" class="btn btn-primary rounded-3 px-4 py-2">
            <i class="bi bi-check2-circle me-2"></i>Save Changes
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
        const resetButton = document.getElementById('resetImage');

        const originalImage = imagePreview.src;
        const hadOriginalImage = imagePreview.style.display !== 'none';

        let previewUrl = null;

        imageInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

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
            resetButton.style.display = 'block';
        });

        resetButton.addEventListener('click', function () {
            imageInput.value = '';

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (hadOriginalImage) {
                imagePreview.src = originalImage;
                imagePreview.style.display = 'block';
                imagePlaceholder.style.display = 'none';
            } else {
                imagePreview.src = '';
                imagePreview.style.display = 'none';
                imagePlaceholder.style.display = 'block';
            }

            resetButton.style.display = 'none';
        });
    });
</script>
@endpush
