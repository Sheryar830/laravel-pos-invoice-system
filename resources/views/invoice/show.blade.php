<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .invoice-box {
            background: #fff;
            padding: 40px;
            margin: 30px auto;
            border-radius: 10px;
            max-width: 850px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .invoice-header {
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 30px;
        }

        .summary-box {
            background: #f1f5f9;
            border: 1px solid #dee2e6;
            padding: 20px;
            border-radius: 8px;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="invoice-box">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-start invoice-header pb-3">
            <div>
                <h3 class="fw-bold">Invoice</h3>
                <p class="mb-1 text-muted">Invoice #: {{ $invoice->invoice_number }}</p>
                <p class="mb-1 text-muted">Date: {{ $invoice->created_at->format('d M Y') }}</p>
                <p class="mb-0 text-muted">Status:
                    <span
                        class="badge 
                    @if ($invoice->status === 'PAID') bg-success
                    @elseif($invoice->status === 'PARTIALLY_PAID') bg-warning
                    @else bg-danger @endif">
                        {{ $invoice->status }}
                    </span>
                </p>
            </div>
            <div class="no-print">
                <a href="#" onclick="window.print()" class="btn btn-dark btn-sm">🖨️ Print</a>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="mb-4">
            <h5 class="fw-semibold">Customer</h5>
            <p class="mb-0"><strong>Name:</strong> {{ $invoice->customer->first_name ?? 'N/A' }}</p>
        </div>

        <!-- Items -->
        @if ($invoice->items->count())
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td>${{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-warning">No items found in this invoice.</div>
        @endif

        <!-- Totals -->
        <div class="row justify-content-end mb-4">
            <div class="col-md-6">
                <div class="summary-box">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td>Subtotal:</td>
                            <td class="text-end">${{ number_format($subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Shipping:</td>
                            <td class="text-end">${{ number_format($shipping, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Tax:</td>
                            <td class="text-end">${{ number_format($tax, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Discount:</td>
                            <td class="text-end text-danger">- ${{ number_format($discount, 2) }}</td>
                        </tr>
                        <tr class="border-top fw-bold">
                            <td>Total:</td>
                            <td class="text-end">${{ number_format($total, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Payment Buttons -->
        @if ($invoice->status !== 'PAID')
            <div class="text-center mt-4 no-print">
                <h5 class="text-success mb-3">Complete Your Payment</h5>

                {{-- PayPal Button --}}
                <form action="{{ route('paypal.pay', $invoice->id) }}" method="POST" class="d-inline-block me-2">
                    @csrf
                    <button type="submit"
                        class="btn btn-light border border-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm"
                        style="background-color: #ffc439; color: #003087;">
                        <img src="https://www.paypalobjects.com/webstatic/icon/pp258.png" alt="PayPal"
                            style="height: 20px;">
                        Pay with PayPal
                    </button>
                </form>

                {{-- Stripe Button --}}
                <form action="{{ route('stripe.pay', $invoice->id) }}" method="GET" class="d-inline-block">
                    @csrf
                    <button type="submit" class="btn btn-dark px-4 py-2 d-flex align-items-center gap-2 shadow-sm">
                        <img src="https://stripe.com/img/v3/home/twitter.png" alt="Stripe" style="height: 20px;">
                        Pay with Stripe
                    </button>
                </form>
            </div>
        @else
            <div class="alert alert-success text-center mt-4 fw-bold">
                ✅ Payment Completed — Thank you!
            </div>
        @endif
    </div>

</body>

</html>
