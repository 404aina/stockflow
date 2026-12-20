@extends('layouts.stockflow')
@section('title','Stock In / Out')
@section('subtitle','Record a delivery or remove units from inventory.')
@section('content')
<form class="card fields" action="{{ route('stock.store') }}" method="POST">
    @csrf
    <input type="hidden" name="request_id" value="{{ old('request_id',$requestId) }}">
    <label>Product<select name="product_id" required>
        <option value="">Choose a product</option>
        @foreach($products as $product)
        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} · {{ $product->sku }} ({{ $product->quantity }} available)</option>
        @endforeach
    </select></label>
    <label>Movement<select name="type" required>
        <option value="IN" @selected(old('type') === 'IN')>Stock In</option>
        <option value="OUT" @selected(old('type') === 'OUT')>Stock Out</option>
    </select></label>
    <label>Quantity<input name="quantity" type="number" min="1" value="{{ old('quantity') }}" required></label>
    <label>Notes (optional)<textarea name="notes" rows="4" maxlength="1000">{{ old('notes') }}</textarea></label>
    <div class="actions"><button class="primary">Save movement</button><a href="{{ route('products.index') }}">Cancel</a></div>
</form>
@endsection
