@extends('layouts.stockflow')
@section('title','Products')
@section('subtitle','Search the inventory by name, SKU or category.')
@section('actions')
@can('manage-inventory')
<a class="btn primary" href="{{ route('products.create') }}"><x-sf-icon name="plus"/>Add product</a>
@endcan
@endsection
@section('content')
<section class="card list">
    <form class="row" action="{{ route('products.index') }}">
        <input aria-label="Search products" type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="Name, SKU or category">
        <button>Search</button><a href="{{ route('products.index') }}">Clear</a>
    </form>
    <div class="scroll"><table>
        <thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>Price (RM)</th><th>Stock</th><th>Status</th>
        @can('manage-inventory')<th>Actions</th>@endcan
        </tr></thead>
        <tbody>
        @forelse($products as $product)
            @php
            [$tone,$status] = !$product->quantity ? ['red','Out of stock'] :
                ($product->quantity <= $product->min_stock ? ['orange','Low stock'] : ['green','In stock']);
            @endphp
            <tr>
                <td>{{ $product->name }}</td><td>{{ $product->sku }}</td><td>{{ $product->category }}</td>
                <td>{{ number_format($product->price,2) }}</td><td>{{ $product->quantity }}</td>
                <td><span class="pill {{ $tone }}">{{ $status }}</span></td>
                @can('manage-inventory')
                <td><div class="actions">
                    <a href="{{ route('products.edit',$product) }}">Edit</a>
                    <form method="POST" action="{{ route('products.destroy',$product) }}" onsubmit="return confirm('Delete this product permanently?')">
                        @csrf
                        @method('DELETE')
                        <button class="remove">Delete</button>
                    </form>
                </div></td>
                @endcan
            </tr>
        @empty
            <tr><td colspan="{{ auth()->user()->can('manage-inventory') ? 7 : 6 }}">{{ $search !== '' ? 'No matches. Try a different search.' : 'No products registered yet.' }}</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('layouts.sf-pages',['items'=>$products])
</section>
@endsection
