@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">My Invoices</h3>
        <div class="d-flex gap-2">
            <span class="badge bg-primary">Total: {{ $totals['count'] }}</span>
            <span class="badge bg-success">Paid: {{ $totals['paid'] }}</span>
            <span class="badge bg-warning text-dark">Pending: {{ $totals['pending'] }}</span>
            <span class="badge bg-info text-dark">Sum: ${{ number_format($totals['sum'],2) }}</span>
        </div>
    </div>

    @if ($invoices->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice No.</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment Method</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($invoices as $inv)
                    <tr>
                        <td>{{ $loop->iteration + ($invoices->currentPage()-1)*$invoices->perPage() }}</td>
                        <td>{{ $inv->invoice_number }}</td>
                        <td>${{ number_format($inv->total, 2) }}</td>
                        <td>
                            <span class="badge {{ $inv->status === 'PAID' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $inv->status }}
                            </span>
                        </td>
                        <td>{{ $inv->payment_method ?? '—' }}</td>
                        <td>{{ optional($inv->created_at)->format('d M Y') }}</td>
                        <td class="text-end">
                            @if (Route::has('invoice.show'))
                                <a href="{{ route('invoice.show', $inv->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            @endif
                            @if ($inv->status !== 'PAID' && Route::has('paypal.pay'))
                                <a href="{{ route('paypal.pay', $inv->id) }}" class="btn btn-sm btn-primary">Pay</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{ $invoices->links() }}
    @else
        <div class="alert alert-info">No invoices yet.</div>
    @endif
</div>
@endsection
