@extends('layouts.stockflow')
@section('title','Transaction History')
@section('subtitle','Review deliveries and outgoing inventory.')
@section('actions')
@can('manage-inventory')
<a class="btn primary" href="{{ route('stock.create') }}">Stock In / Out</a>
@endcan
@endsection
@section('content')
<section class="card list">
    <form class="row" action="{{ route('stock.history') }}">
        <select aria-label="Movement type" name="type">
            @foreach(['ALL'=>'All transactions','IN'=>'Stock In','OUT'=>'Stock Out'] as $key=>$label)
            <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button>Apply filter</button><a href="{{ route('stock.history') }}">Clear</a>
    </form>
    <div class="scroll"><table>
        <thead><tr><th>Product</th><th>SKU</th><th>Date</th><th>Type</th><th>Units</th><th>Notes</th></tr></thead>
        <tbody>
        @forelse($movements as $movement)
            <tr><td>{{ $movement->product->name }}</td><td>{{ $movement->product->sku }}</td>
                <td>{{ $movement->created_at->format('d M Y, h:i A') }}</td>
                <td><span class="pill {{ $movement->type === 'IN' ? 'green' : 'orange' }}">{{ $movement->type === 'IN' ? 'Stock In' : 'Stock Out' }}</span></td>
                <td>{{ $movement->type === 'IN' ? '+' : '−' }}{{ number_format($movement->quantity) }}</td>
                <td class="notes">{{ $movement->notes ?? '—' }}</td></tr>
        @empty
            <tr><td colspan="6">No transactions match this view.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('layouts.sf-pages',['items'=>$movements])
</section>
@endsection
