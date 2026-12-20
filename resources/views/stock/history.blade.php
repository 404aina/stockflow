<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>StockFlow | Transaction History</title>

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

            <h2>Transaction History</h2>

            <p class="text-muted mb-0">
                Track incoming and outgoing inventory.
            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('products.index') }}"
               class="btn btn-outline-secondary">

                Back to Products

            </a>

            <!-- Administrator Only -->
            @can('manage-inventory')

                <a href="{{ route('stock.create') }}"
                   class="btn btn-primary">

                    Stock In / Out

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
                You can view and filter transaction history.
                Inventory modifications are disabled.
            </p>

        </div>

    @endcannot

    <!-- Transaction Filter -->
    <form action="{{ route('stock.history') }}"
          method="GET"
          class="mb-4">

        <div class="row g-2 align-items-end">

            <div class="col-md-4">

                <label for="type" class="form-label">
                    Movement Type
                </label>

                <select name="type"
                        id="type"
                        class="form-select">

                    <option value="ALL"
                            @selected($type === 'ALL')>

                        All Transactions

                    </option>

                    <option value="IN"
                            @selected($type === 'IN')>

                        Stock In

                    </option>

                    <option value="OUT"
                            @selected($type === 'OUT')>

                        Stock Out

                    </option>

                </select>

            </div>

            <div class="col-md-auto">

                <button type="submit"
                        class="btn btn-primary">

                    Apply Filter

                </button>

            </div>

            <div class="col-md-auto">

                <a href="{{ route('stock.history') }}"
                   class="btn btn-outline-secondary">

                    Clear

                </a>

            </div>

        </div>

    </form>

    <!-- Transaction Table -->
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

                                <!-- Transaction Date -->
                                <td class="text-nowrap">

                                    {{ $movement->created_at->format('d M Y, h:i A') }}

                                </td>

                                <!-- Product Name -->
                                <td>

                                    {{ $movement->product->name }}

                                </td>

                                <!-- Product SKU -->
                                <td>

                                    {{ $movement->product->sku }}

                                </td>

                                <!-- Movement Type -->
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

                                <!-- Movement Quantity -->
                                <td>

                                    @if($movement->type === 'IN')

                                        <span class="text-success fw-bold">

                                            +{{ number_format($movement->quantity) }}

                                        </span>

                                    @else

                                        <span class="text-danger fw-bold">

                                            -{{ number_format($movement->quantity) }}

                                        </span>

                                    @endif

                                </td>

                                <!-- Transaction Notes -->
                                <td>

                                    {{ $movement->notes ?? '-' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center py-5">

                                    @if($type !== 'ALL')

                                        <h5>No matching transactions</h5>

                                        <p class="text-muted">
                                            Try selecting a different movement type.
                                        </p>

                                        <a href="{{ route('stock.history') }}"
                                           class="btn btn-outline-secondary btn-sm">

                                            Clear Filter

                                        </a>

                                    @else

                                        <h5>No transactions recorded yet</h5>

                                        @can('manage-inventory')

                                            <p class="text-muted">
                                                Record your first stock movement.
                                            </p>

                                            <a href="{{ route('stock.create') }}"
                                               class="btn btn-primary btn-sm">

                                                Stock In / Out

                                            </a>

                                        @else

                                            <p class="text-muted">
                                                There are currently no transactions available.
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

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>