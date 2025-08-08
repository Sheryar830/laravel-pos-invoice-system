@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="text-center mb-4">Invoice #{{ $invoice->invoice_number }}</h2>

    <div class="mb-3">
        <strong>Customer:</strong> {{ $invoice->customer->name ?? 'N/A' }} <br>
        <strong>Date:</strong> {{ $invoice->created_at->format('Y-m-d') }}
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th><th>Qty</th><th>Price</th><th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format($item->price, 2) }}</td>
                <td>${{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-end">
        <p><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
        <p><strong>Shipping:</strong> ${{ number_format($shipping, 2) }}</p>
        <p><strong>Tax:</strong> ${{ number_format($tax, 2) }}</p>
        <p><strong>Discount:</strong> -${{ number_format($discount, 2) }}</p>
        <p><strong>Round Off:</strong> ${{ number_format($roundoff, 2) }}</p>
        <h4><strong>Total:</strong> ${{ number_format($total, 2) }}</h4>
    </div>

    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-primary"><i class="ti ti-printer me-2"></i>Print Invoice</button>
    </div>
</div>
@endsection
