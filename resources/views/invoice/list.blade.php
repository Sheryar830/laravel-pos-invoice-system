@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary">All Invoices</h3>
        <a href="{{ route('Invoice.add') }}" class="btn btn-success">
            ➕ Create New Invoice
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Subtotal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Created At</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-info">{{ $invoice->invoice_number }}</span></td>
                            <td>{{ $invoice->customer->first_name ?? 'N/A' }}</td>
                            <td>${{ number_format($invoice->subtotal, 2) }}</td>
                            <td>${{ number_format($invoice->total, 2) }}</td>
                            <td>
                                <span class="badge 
                                    @if($invoice->status == 'PAID') bg-success 
                                    @elseif($invoice->status == 'PARTIALLY_PAID') bg-warning 
                                    @else bg-danger 
                                    @endif">
                                    {{ $invoice->status }}
                                </span>
                            </td>
                            <td>{{ ucfirst($invoice->payment_method ?? '-') }}</td>
                            <td>{{ $invoice->created_at->format('d M Y h:i A') }}</td>
                            <td class="text-center">
                                <a href="{{ route('invoice.show', $invoice->id) }}" class="btn btn-sm btn-primary">👁️ View</a>
                                <a href="{{ route('invoice.show', $invoice->id) }}" target="_blank" class="btn btn-sm btn-secondary">🖨️ Print</a>
                                {{-- Optional: Add delete button with confirmation --}}
                                {{-- <form method="POST" action="{{ route('invoice.destroy', $invoice->id) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">🗑️</button>
                                </form> --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end">
                {{ $invoices->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
