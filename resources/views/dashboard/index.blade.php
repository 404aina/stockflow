<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>StockFlow | Dashboard</title>

    <!-- Bootstrap for the layout and styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Chart.js for our charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head>

<body class="bg-light">

<!-- Navigation bar -->
<x-navbar />

<div class="container py-5">

    <!-- Heading -->
    <div class="mb-4">
        <h2>Inventory Dashboard</h2>
        <p class="text-muted">
            Overview of your inventory performance.
        </p>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Products</p>
                    <h3>{{ number_format($totalProducts) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Stock Units</p>
                    <h3>{{ number_format($totalStock) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Low Stock Alerts</p>
                    <h3 class="text-danger">
                        {{ number_format($lowStockAlerts) }}
                    </h3>
                    <small class="text-muted">
                        Includes out-of-stock products
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Inventory Value</p>
                    <h3>RM {{ number_format($inventoryValue, 2) }}</h3>
                    <small class="text-muted">Based on selling prices</small>
                </div>
            </div>
        </div>

    </div>

    <!-- Charts -->
    <div class="row g-3 mb-4">

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Stock by Category</h5>
                    <p class="text-muted small">
                        Available units in each category
                    </p>

                    <div style="height: 300px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Product Stock Status</h5>
                    <p class="text-muted small">
                        Number of products by stock status
                    </p>

                    <div style="height: 300px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Low Stock Table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <h5>Products Requiring Attention</h5>
            <p class="text-muted small">
                Products running low or already out of stock
            </p>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Current Stock</th>
                            <th>Minimum Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($outOfStock->concat($lowStock) as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->sku }}</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ $product->min_stock }}</td>

                                <td>
                                    @if($product->quantity == 0)
                                        <span class="badge bg-danger">
                                            Out of Stock
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Low Stock
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    No products currently require attention.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<!-- JavaScript for charts -->
<script>
    // Category chart data from Laravel
    const categoryLabels = {{ \Illuminate\Support\Js::from($categoryStock->keys()->values()) }};
    const categoryQuantities = {{ \Illuminate\Support\Js::from($categoryStock->values()) }};

    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',

        data: {
            labels: categoryLabels,
            datasets: [{
                label: 'Stock Units',
                data: categoryQuantities,
                backgroundColor: '#198754',
                borderRadius: 5
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    // Product status chart
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',

        data: {
            labels: [
                'Healthy Stock',
                'Low Stock',
                'Out of Stock'
            ],

            datasets: [{
                data: [
                    {{ $healthyProducts }},
                    {{ $lowStock->count() }},
                    {{ $outOfStock->count() }}
                ],
                backgroundColor: [
                    '#198754',
                    '#ffc107',
                    '#dc3545'
                ]
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>