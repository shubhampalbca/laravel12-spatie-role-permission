@extends('layouts.app')

@section('content')
<div class="show-container">
    <div class="page-title-box mb-4">
        <div>
            <h2 class="fw-800">Product Insights</h2>
            <p class="text-muted small mb-0">Full configuration and status for <strong>Ref: #{{ $product->id }}</strong></p>
        </div>
        <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold shadow-sm" href="{{ route('products.index') }}">
            <i class="bi bi-arrow-left me-1"></i> Return to Catalog
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="product-show-image-bg d-flex align-items-center justify-content-center p-4 bg-light" style="min-height: 400px;">
                    @if($product->image)
                    <img src="{{ asset('images/products/'.$product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded-4 shadow-sm" style="max-height: 350px; object-fit: contain;">
                    @else
                    <div class="text-center opacity-25">
                        <i class="bi bi-image" style="font-size: 6rem;"></i>
                        <p class="fw-bold">No Preview Available</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="mb-4 d-flex justify-content-between align-items-start">
                    <div>
                        <span class="badge bg-soft-primary text-primary px-3 py-2 rounded-pill mb-2">Product Details</span>
                        <h1 class="fw-800 text-dark">{{ $product->name }}</h1>
                    </div>
                    <div class="price-tag-large">
                        <span class="h2 fw-900 text-indigo mb-0">${{ number_format($product->price, 2) }}</span>
                    </div>
                </div>

                <hr class="opacity-25">

                <div class="product-description-box mb-5">
                    <h6 class="text-uppercase fw-800 text-muted small letter-spacing-1 mb-3">About this product</h6>
                    <p class="text-muted lh-lg" style="font-size: 1.05rem;">
                        {{ $product->detail }}
                    </p>
                </div>

                <div class="row g-3 mt-auto">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 bg-light">
                            <small class="text-muted d-block text-uppercase fw-700 x-small">Created On</small>
                            <span class="fw-bold text-dark">{{ $product->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 bg-light">
                            <small class="text-muted d-block text-uppercase fw-700 x-small">Last Sync / Update</small>
                            <span class="fw-bold text-dark">{{ $product->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>

                @can('product-edit')
                <div class="mt-4 pt-4 border-top">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-indigo w-100 py-3 rounded-4 fw-bold shadow-sm">
                        <i class="bi bi-pencil-square me-2"></i> Modify Product Configuration
                    </a>
                </div>
                @endcan
            </div>
        </div>
    </div>
</div>

<style>
    .bg-soft-primary {
        background-color: #eef2ff;
    }

    .text-indigo {
        color: #6366f1;
    }

    .btn-indigo {
        background-color: #6366f1;
        color: white;
        border: none;
        transition: 0.3s;
    }

    .btn-indigo:hover {
        background-color: #4f46e5;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
    }

    .fw-800 {
        font-weight: 800;
    }

    .fw-900 {
        font-weight: 900;
    }

    .letter-spacing-1 {
        letter-spacing: 1px;
    }

    .x-small {
        font-size: 0.65rem;
    }
</style>
@endsection