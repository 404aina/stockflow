<form class="card fields" method="POST" action="{{ isset($product) ? route('products.update',$product) : route('products.store') }}">
    @csrf
    @isset($product)
        @method('PUT')
        <p>Current stock · {{ $product->quantity }} units. Use Stock In / Out to adjust it.</p>
    @endisset
    <label>Product name<input name="name" maxlength="255" value="{{ old('name',$product->name ?? '') }}" required></label>
    <label>SKU<input name="sku" maxlength="255" value="{{ old('sku',$product->sku ?? '') }}" required></label>
    <label>Category<input name="category" maxlength="255" value="{{ old('category',$product->category ?? '') }}" required></label>
    <label>Selling price (RM)<input name="price" type="number" step="0.01" min="0" max="99999999.99" value="{{ old('price',$product->price ?? '') }}" required></label>
    <label>Minimum stock<input name="min_stock" type="number" min="0" max="4294967295" value="{{ old('min_stock',$product->min_stock ?? 5) }}" required></label>
    <div class="actions"><button class="primary">Save product</button><a class="btn" href="{{ route('products.index') }}">Cancel</a></div>
</form>
