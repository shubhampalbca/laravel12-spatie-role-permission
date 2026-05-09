@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-title-box mb-4">
            <div class="edit-mode-indicator">
                <h2 class="fw-800 mb-0">Edit Product</h2>
                <p class="text-muted small mb-0">Modifying: <span class="fw-bold text-dark">{{ $product->name }}</span></p>
            </div>
            <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold" href="{{ route('products.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>

        @if ($errors->any())
        <div class="error-container shadow-sm mb-4 p-3 bg-white border-start border-danger border-5 rounded-4">
            <div class="d-flex align-items-start">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-4 me-3"></i>
                <div>
                    <p class="fw-bold text-danger mb-1">Update Failed</p>
                    <ul class="mb-0 small text-danger">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <div class="card-form border-0 shadow-sm">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8 mb-4">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control" placeholder="Product Name" required>
                    </div>

                    <div class="col-md-4 mb-4">
                        <label for="price" class="form-label">Price ($)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">$</span>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control ps-1" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="detail" class="form-label">Product Details</label>
                        <textarea id="detail" class="form-control" name="detail" style="height:120px" required>{{ old('detail', $product->detail) }}</textarea>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label">Product Image</label>
                        <div class="d-flex align-items-center gap-4 p-3 border rounded-4 bg-light">
                            <div class="preview-box border rounded-3 bg-white overflow-hidden shadow-sm" style="width: 120px; height: 120px; min-width: 120px;">
                                @if($product->image)
                                    <img id="imagePreview" src="{{ asset('images/products/'.$product->image) }}" alt="Current Image" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div id="noImageText" class="h-100 d-flex align-items-center justify-content-center text-muted small">No Image</div>
                                    <img id="imagePreview" src="#" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                @endif
                            </div>

                            <div class="flex-grow-1">
                                <p class="small fw-bold mb-2">Change Image</p>
                                <input type="file" name="image" id="imageInput" class="form-control mb-1">
                                <p class="text-muted small mb-0 mt-2">
                                    <i class="bi bi-info-circle me-1"></i> Leave blank to keep current image.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4 opacity-25">

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small italic">
                        <i class="bi bi-clock-history me-1"></i> 
                        Last edited: {{ $product->updated_at->diffForHumans() }}
                    </span>
                    <button type="submit" class="btn-update shadow-sm">
                        <i class="bi bi-arrow-repeat me-2"></i> Update Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('imageInput').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('noImageText');
            
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            if(placeholder) placeholder.style.display = 'none';
        }
    }
</script>
@endsection