<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>StockFlow | Transaction History</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navigation -->
<x-navbar />

<div class="container py-5">

    <!-- Page title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Transaction History</h2>
            <p class="text-muted">
                Track incoming and outgoing inventory.
            </p>
        </div>

        <a href="{{ route('products.index') }}"
           class="btn btn-outline-secondary">
            Back to Products
        </a>
    </div>

    <!-- Transaction filter -->
    <form action="{{ route('stock.history') }}"
          method="GET"
          class="mb-4">

        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Movement Type</label>

                <select name="type" class="form-select">
                    <option value="ALL" @selected($type === 'ALL')>
                        All Transactions
                    </option>

                    <option value="IN" @selected($type === 'IN')>
                        Stock In
                    </option>

                    <option value="OUT" @selected($type === 'OUT')>
                        Stock Out
                    </option>
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    Apply Filter
                </button>
            </div>
        </div>
    </form>

    <!-- Transaction table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($movements as $movement)
                            <tr>
                                <td>
                                    {{ $movement->created_at->format('d M Y, h:i A') }}
                                </td>

                                <td>
                                    {{ $movement->product->name }}
                                </td>

                                <td>
                                    {{ $movement->product->sku }}
                                </td>

                                <td>
                                    @if($movement->type === 'IN')
                                        <span class="badge bg-success">
                                            Stock In
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Stock Out
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($movement->type === 'IN')
                                        <span class="text-success fw-bold">
                                            +{{ $movement->quantity }}
                                        </span>
                                    @else
                                        <span class="text-danger fw-bold">
                                            -{{ $movement->quantity }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $movement->notes ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    No transactions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">

                <span class="text-muted small">
                    Showing {{ $movements->firstItem() ?? 0 }}
                    to {{ $movements->lastItem() ?? 0 }}
                    of {{ $movements->total() }} transactions
                </span>

                <div class="d-flex gap-2">

                    @if($movements->previousPageUrl())
                        <a href="{{ $movements->previousPageUrl() }}"
                           class="btn btn-outline-secondary btn-sm">
                            Previous
                        </a>
                    @endif

                    @if($movements->nextPageUrl())
                        <a href="{{ $movements->nextPageUrl() }}"
                           class="btn btn-outline-secondary btn-sm">
                            Next
                        </a>
                    @endif

                </div>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>