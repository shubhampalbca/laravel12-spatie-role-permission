@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-title-box mb-4">
            <div>
                <h2 class="fw-800 mb-0">Add New Product</h2>
                <p class="text-muted small mb-0">Create a new entry with price and imagery in your catalog.</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold" href="{{ route('products.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>

        @if ($errors->any())
        <div class="error-container shadow-sm mb-4 p-3 bg-white border-start border-danger border-5 rounded-4">
            <div class="d-flex">
                <i class="bi bi-exclamation-circle-fill text-danger fs-4 me-3"></i>
                <div>
                    <p class="fw-bold text-danger mb-1">Please fix the following errors:</p>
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
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-8 mb-4">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Premium Dashboard Template" value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-4 mb-4">
                        <label for="price" class="form-label">Price ($)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3">$</span>
                            <input type="number" step="0.01" name="price" class="form-control ps-1" placeholder="0.00" value="{{ old('price') }}" required>
                        </div>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="detail" class="form-label">Product Details</label>
                        <textarea id="detail" class="form-control" name="detail" style="height:120px" placeholder="Describe the features, specs, or utility...">{{ old('detail') }}</textarea>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label">Product Image</label>
                        <div class="d-flex align-items-start gap-3">
                            <div class="image-upload-wrapper" style="flex: 1;">
                                <input type="file" name="image" class="form-control" id="imageInput" accept="image/*">
                                <small class="text-muted mt-1 d-block">Recommended: Square image (1:1), Max size 2MB</small>
                            </div>
                            <div id="imagePreviewContainer" class="border rounded-3 overflow-hidden d-flex align-items-center justify-content-center bg-light" style="width: 100px; height: 100px; min-width: 100px;">
                                <i class="bi bi-image text-muted fs-3" id="placeholderIcon"></i>
                                <img id="imagePreview" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4 opacity-25">

                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-light px-4 rounded-pill border fw-semibold" onclick="resetPreview()">Reset</button>
                    <button type="submit" class="btn-save">
                        <i class="bi bi-cloud-check me-2"></i> Save Product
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
            const icon = document.getElementById('placeholderIcon');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            icon.style.display = 'none';
        }
    }

    function resetPreview() {
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('placeholderIcon').style.display = 'block';
    }
</script>
@endsection