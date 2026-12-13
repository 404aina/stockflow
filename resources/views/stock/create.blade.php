<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>StockFlow | Stock Movement</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<x-navbar />

<div class="container py-5" style="max-width: 700px;">

    <h2>Stock Management</h2>
    <p class="text-muted mb-4">
        Record incoming or outgoing inventory.
    </p>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('stock.store') }}" method="POST">
                @csrf
                
                <input type="hidden"
                        name="request_id"
                        value="{{ old('request_id', $requestId) }}">

                <div class="mb-3">
                    <label class="form-label">Select Product</label>

                    <select name="product_id" class="form-select" required>
                        <option value="">-- Choose Product --</option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                @selected(old('product_id') == $product->id)>
                                {{ $product->name }}
                                (Available: {{ $product->quantity }})
                            </option>
                        @endforeach
                    </select>

                    @error('product_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Movement Type</label>

                    <select name="type" class="form-select" required>
                        <option value="IN" @selected(old('type') === 'IN')>
                            Stock In (Receive)
                        </option>

                        <option value="OUT" @selected(old('type') === 'OUT')>
                            Stock Out (Remove)
                        </option>
                    </select>

                    @error('type')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>

                    <input type="number"
                           name="quantity"
                           class="form-control"
                           min="1"
                           step="1"
                           value="{{ old('quantity') }}"
                           required>

                    @error('quantity')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes (Optional)</label>

                    <textarea name="notes"
                              class="form-control"
                              rows="3"
                              maxlength="1000">{{ old('notes') }}</textarea>

                    @error('notes')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Save Movement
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