<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StockFlow | Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<x-navbar />

<div class="container py-5" style="max-width: 700px;">

    <h2>Add New Product</h2>
    <p class="text-muted mb-4">Enter the product details below.</p>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('products.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku"
                           class="form-control"
                           value="{{ old('sku') }}" required>
                    @error('sku')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category"
                           class="form-control"
                           value="{{ old('category') }}" required>
                    @error('category')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (RM)</label>
                    <input type="number" name="price"
                           class="form-control"
                           step="0.01" min="0"
                           value="{{ old('price') }}" required>
                    @error('price')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Minimum Stock</label>
                    <input type="number" name="min_stock"
                           class="form-control"
                           min="0" value="{{ old('min_stock', 5) }}"
                           required>
                    @error('min_stock')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Save Product
                    </button>

                    <a href="{{ route('products.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>