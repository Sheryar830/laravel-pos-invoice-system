@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">🧾 Sales List</h2>

    @if($sales->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Customer</th>
                    <th>Sale Date</th>
                    <th>Total</th>
                    <th>Tax</th>
                    <th>Shipping</th>
                    <th>Grand Total</th>
                    <th>Products</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                    <tr>
                        <td>{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->customer->name ?? 'Walk-in' }}</td>
                        <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('Y-m-d H:i') }}</td>
                        <td>{{ number_format($sale->total, 2) }}</td>
                        <td>{{ number_format($sale->tax_amount, 2) }}</td>
                        <td>{{ number_format($sale->shipping_charge, 2) }}</td>
                        <td><strong>{{ number_format($sale->grand_total, 2) }}</strong></td>
                        <td>
                            <ul class="list-unstyled">
                                @foreach($sale->items as $item)
                                    <li>
                                        {{ $item->product->name ?? 'Product Deleted' }} 
                                        (Qty: {{ $item->quantity }}, Price: {{ $item->price }})
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">
            😕 No sales found.
        </div>
    @endif
</div>
@endsection
