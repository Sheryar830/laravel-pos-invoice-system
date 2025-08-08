@extends('layouts.app')

@section('content')
<div class="container">
    <h2>🟠 Low Stock Products</h2>

    @if($lowStockItems->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product ID</th>
                    <th>Warehouse ID</th>
                    <th>Quantity</th>
                    <th>Alert Quantity</th>
                    <th>Last Updated</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockItems as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->product_id }}</td>
                        <td>{{ $item->warehouse_id }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->alert_quantity }}</td>
                        <td>{{ $item->updated_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-success">
            🎉 All stocks are above the alert quantity.
        </div>
    @endif
</div>
@endsection
