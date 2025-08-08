@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Payment History</h2>

    @if ($payments->count() > 0)
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Invoice ID</th>
                    <th>Amount Paid</th>
                    <th>Remaining Amount</th>
                    <th>Payment Method</th>
                    <th>Transaction ID</th>
                    <th>Payment Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $payment->invoice_id }}</td>
                        <td>${{ number_format($payment->amount_paid, 2) }}</td>
                        <td>${{ number_format($payment->remaining_amount, 2) }}</td>
                        <td>{{ ucfirst($payment->payment_method) }}</td>
                        <td>{{ $payment->transaction_id ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y h:i A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">No payment history found.</div>
    @endif
</div>
@endsection
