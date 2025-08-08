<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Stripe\StripeClient;
use App\Models\InvoicePayment;
use Illuminate\Support\Facades\Session;

class StripePaymentController extends Controller
{
    public function pay(Request $request, $invoiceId)
    {
        $invoice = Invoice::with('customer')->findOrFail($invoiceId);

        $stripe = new StripeClient(config('services.stripe.secret'));

        $response = $stripe->checkout->sessions->create([
            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel'),
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'USD',
                    'unit_amount' => round($invoice->total * 100), // Stripe accepts cents
                    'product_data' => [
                        'name' => 'Invoice #' . $invoice->invoice_number,
                    ],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'metadata' => [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
            ]
        ]);

        Session::put('invoice_id', $invoice->id); // store for success callback

        return redirect($response['url']);
    }

    public function success(Request $request)
    {
        $stripe = new StripeClient(config('services.stripe.secret'));
        $session = $stripe->checkout->sessions->retrieve($request->session_id);
        $invoiceId = Session::get('invoice_id');

        $invoice = Invoice::findOrFail($invoiceId);
        $invoice->status = 'PAID';
        $invoice->payment_method = 'stripe';
        $invoice->payment_id = $session->id;
        $invoice->save();


 // ✅ Save Payment History
            InvoicePayment::create([
                'invoice_id'       => $invoice->id,
                'amount_paid'      => $invoice->total,
                'remaining_amount' => 0, // full payment
                'payment_method'   => 'paypal',
                'transaction_id'   => $response['id'] ?? null,
                'payment_date'     => now(),
            ]);

            return redirect()->route('Invoice.list')->with('success', 'Payment successful!');
        }

       

    public function cancel()
    {
        return redirect()->route('invoice.list')->with('error', 'Payment was cancelled.');
    }
}
