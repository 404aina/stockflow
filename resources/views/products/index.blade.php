<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>StockFlow | Products</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<!-- Shared Navigation -->
<x-navbar />

<div class="container py-5">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>

            <h2>Product Management</h2>

            <p class="text-muted mb-0">

                @can('manage-inventory')
                    Manage your inventory products.
                @else
                    Browse available inventory products.
                @endcan

            </p>

        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-secondary">

                Dashboard

            </a>

            <a href="{{ route('stock.history') }}"
               class="btn btn-outline-dark">

                Transaction History

            </a>

            <!-- Administrator Only -->
            @can('manage-inventory')

                <a href="{{ route('stock.create') }}"
                   class="btn btn-primary">

                    Stock In / Out

                </a>

                <a href="{{ route('products.create') }}"
                   class="btn btn-success">

                    + Add Product

                </a>

            @endcan

        </div>

    </div>

    <!-- Success and Error Messages -->
    <x-alerts />

    <!-- Demo Mode Notice -->
    @cannot('manage-inventory')

        <div class="alert alert-info" role="alert">

            <strong>Demo Mode</strong>

            <p class="mb-0">
                You are exploring StockFlow with read-only access.
                Product and stock modifications are disabled.
            </p>

        </div>

    @endcannot

    <!-- Search Products -->
    <form action="{{ route('products.index') }}"
          method="GET"
          class="mb-4">

        <div class="row g-2">

            <div class="col-md-8">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search by name, SKU or category"
                       aria-label="Search products"
                       maxlength="100"
                       value="{{ $search }}">

            </div>

            <div class="col-md-auto">

                <button type="submit"
                        class="btn btn-primary">

                    Search

                </button>

            </div>

            <div class="col-md-auto">

                <a href="{{ route('products.index') }}"
                   class="btn btn-outline-secondary">

                    Clear

                </a>

            </div>

        </div>

    </form>

    <!-- Product Table -->
    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>SKU</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price (RM)</th>
                            <th>Stock</th>
                            <th>Status</th>

                            @can('manage-inventory')
                                <th>Actions</th>
                            @endcan

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>

                                <!-- Product SKU -->
                                <td>
                                    {{ $product->sku }}
                                </td>

                                <!-- Product Name -->
                                <td>
                                    {{ $product->name }}
                                </td>

                                <!-- Category -->
                                <td>
                                    {{ $product->category }}
                                </td>

                                <!-- Price -->
                                <td>
                                    {{ number_format($product->price, 2) }}
                                </td>

                                <!-- Quantity -->
                                <td>
                                    {{ number_format($product->quantity) }}
                                </td>

                                <!-- Stock Status -->
                                <td>

                                    @if($product->quantity == 0)

                                        <span class="badge bg-danger">
                                            Out of Stock
                                        </span>

                                    @elseif($product->quantity <= $product->min_stock)

                                        <span class="badge bg-warning text-dark">
                                            Low Stock
                                        </span>

                                    @else

                                        <span class="badge bg-success">
                                            In Stock
                                        </span>

                                    @endif

                                </td>

                                <!-- Administrator Actions -->
                                @can('manage-inventory')

                                    <td>

                                        <div class="d-flex gap-2">

                                            <!-- Edit Product -->
                                            <a href="{{ route('products.edit', $product) }}"
                                               class="btn btn-outline-primary btn-sm">

                                                Edit

                                            </a>

                                            <!-- Delete Product -->
                                            <form action="{{ route('products.destroy', $product) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this product?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm">

                                                    Delete

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                @endcan

                            </tr>

                        @empty

                            <!-- Empty State -->
                            <tr>

                                <td colspan="{{ auth()->user()->can('manage-inventory') ? 7 : 6 }}"
                                    class="text-center py-5">

                                    @if($search !== '')

                                        <h5>No matching products</h5>

                                        <p class="text-muted">
                                            Try searching with a different name,
                                            SKU or category.
                                        </p>

                                        <a href="{{ route('products.index') }}"
                                           class="btn btn-outline-secondary btn-sm">

                                            Clear Search

                                        </a>

                                    @else

                                        <h5>No products registered yet</h5>

                                        @can('manage-inventory')

                                            <p class="text-muted">
                                                Start by adding your first inventory product.
                                            </p>

                                            <a href="{{ route('products.create') }}"
                                               class="btn btn-success btn-sm">

                                                + Add Product

                                            </a>

                                        @else

                                            <p class="text-muted">
                                                There are currently no products available.
                                            </p>

                                        @endcan

                                    @endif

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <span class="text-muted small">

                    Showing {{ $products->firstItem() ?? 0 }}
                    to {{ $products->lastItem() ?? 0 }}
                    of {{ $products->total() }} products

                </span>

                <div class="d-flex gap-2">

                    @if($products->previousPageUrl())

                        <a href="{{ $products->previousPageUrl() }}"
                           class="btn btn-outline-secondary btn-sm">

                            Previous

                        </a>

                    @endif

                    @if($products->nextPageUrl())

                        <a href="{{ $products->nextPageUrl() }}"
                           class="btn btn-outline-secondary btn-sm">

                            Next

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>