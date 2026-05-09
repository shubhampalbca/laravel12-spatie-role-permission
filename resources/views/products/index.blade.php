@extends('layouts.app')

@section('content')
<div class="page-title-box mb-4">
    <div>
        <h2 class="fw-800 mb-0">Product Catalog</h2>
        <p class="text-muted small mb-0">Manage system products, inventory, and pricing details.</p>
    </div>
    @can('product-create')
    <a class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm border-0" href="{{ route('products.create') }}"
        style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);">
        <i class="bi bi-plus-lg me-1"></i> New Product
    </a>
    @endcan
</div>

@if(session('success'))
<div class="alert alert-success-custom shadow-sm mb-4 border-0" role="alert">
    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
    <span class="fw-semibold">{{ session('success') }}</span>
</div>
@endif

<div class="table-container shadow-sm border-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th width="60px" class="ps-4">#</th>
                    <th width="100px">Image</th>
                    <th>Product & Detail</th>
                    <th>Price</th>
                    <th width="180px" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td class="ps-4 text-muted fw-bold">#{{ ++$i }}</td>
                    <td>
                        <div class="product-thumb border rounded-3 bg-light overflow-hidden shadow-sm" style="width: 60px; height: 60px;">
                            @if($product->image)
                                <img src="{{ asset('images/products/'.$product->image) }}" alt="img" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted opacity-50">
                                    <i class="bi bi-image fs-4"></i>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark mb-0">{{ $product->name }}</div>
                        <div class="text-muted small lh-sm">{{ Str::limit($product->detail, 50) }}</div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-bold">
                            <span class="text-primary me-1">$</span>{{ number_format($product->price, 2) }}
                        </span>
                    </td>
                    <td class="pe-4">
                        <div class="btn-group-actions justify-content-end gap-2">
                            <a class="btn-action btn-view" href="{{ route('products.show',$product->id) }}" title="View Details">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            @can('product-edit')
                            <a class="btn-action btn-edit" href="{{ route('products.edit',$product->id) }}" title="Edit Product">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            @endcan
                            @can('product-delete')
                            <form action="{{ route('products.destroy',$product->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" title="Delete">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <div class="opacity-25 mb-3">
                            <i class="bi bi-box-seam" style="font-size: 4rem;"></i>
                        </div>
                        <h5 class="fw-bold">Your catalog is empty</h5>
                        <p class="small">Start adding products to see them listed here.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-wrapper mt-4 d-flex justify-content-center">
    {!! $products->links('pagination::bootstrap-5') !!}
</div>
@endsection