@extends('layouts.stockflow')
@section('title', 'Inventory overview')
@section('subtitle', 'Current stock levels, value and restocking priorities.')
@section('actions')
@can('manage-inventory')
    <a class="btn" href="{{ route('stock.create') }}"><x-sf-icon name="stock"/>Stock In / Out</a>
    <a class="btn primary" href="{{ route('products.create') }}"><x-sf-icon name="plus"/>Add product</a>
@endcan
@endsection
@section('content')
@php
    $metrics = [
        ['box','Total products',number_format($totalProducts),'Registered SKUs','green'],
        ['layers','Stock units',number_format($totalStock),'Across all categories','blue'],
        ['alert','Stock alerts',number_format($lowStockAlerts),$outOfStock->count().' out of stock','orange'],
        ['money','Inventory value','RM '.number_format($inventoryValue,2),'At selling prices','purple'],
    ];
    $statuses = [['Healthy',$healthyProducts,'green'],['Low stock',$lowStock->count(),'orange'],['Out of stock',$outOfStock->count(),'red']];
    $healthy = 100 * $healthyProducts / max(1,$totalProducts);
    $available = 100 * ($healthyProducts + $lowStock->count()) / max(1,$totalProducts);
    $peak = max(1,$categoryStock->max() ?? 0);
@endphp
<section class="metrics">
    @foreach($metrics as [$icon,$label,$value,$detail,$tone])
    <article class="card">
        <div class="label"><i class="{{ $tone }}"><x-sf-icon :name="$icon"/></i>{{ $label }}</div>
        <b>{{ $value }}</b><p>{{ $detail }}</p>
    </article>
    @endforeach
</section>
<section class="charts">
    <article class="card">
        <h2>Stock by category</h2><p>Available units</p>
        <div class="bars">
            @forelse($categoryStock->sortDesc() as $category => $units)
                <div class="bar"><span>{{ $category }}</span><div><i style="width:{{ 100*$units/$peak }}%"></i></div><strong>{{ number_format($units) }}</strong></div>
            @empty
                <p>No categories yet.</p>
            @endforelse
        </div>
    </article>
    <article class="card">
        <h2>Stock health</h2><p>Products by stock status</p>
        <div class="health">
            <div class="ring" style="--healthy:{{ $healthy }}%;--available:{{ $available }}%; @if(!$totalProducts) background:#e9eef3; @endif">
                <div><b>{{ number_format($totalProducts) }}</b><p>Products</p></div>
            </div>
            <div class="legend">
                @foreach($statuses as [$label,$count,$tone])
                <div><i class="{{ $tone }}"></i>{{ $label }}<strong>{{ $count }}</strong></div>
                @endforeach
            </div>
        </div>
    </article>
</section>
<section class="card list">
    <div class="row"><h2>Needs attention <em>{{ $lowStockAlerts }}</em></h2>
        <a href="{{ route('products.index') }}">All products <x-sf-icon name="next"/></a>
    </div>
    <div class="scroll"><table>
        <thead><tr><th>Product</th><th>SKU</th><th>On hand</th><th>Minimum</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($outOfStock->concat($lowStock) as $product)
            <tr><td>{{ $product->name }}</td><td>{{ $product->sku }}</td><td>{{ $product->quantity }}</td><td>{{ $product->min_stock }}</td>
                <td><span class="pill {{ $product->quantity ? 'orange' : 'red' }}">{{ $product->quantity ? 'Low stock' : 'Out of stock' }}</span></td></tr>
        @empty
            <tr><td colspan="5">{{ $totalProducts ? 'All products are above their minimum stock level.' : 'No products registered yet.' }}</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
