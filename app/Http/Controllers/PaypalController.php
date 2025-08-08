<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Facades\Session;

class PaypalController extends Controller
{
    public function pay($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format((float)$invoice->total, 2, '.', '')
                    ]
                ]
            ],
            "application_context" => [
                "return_url" => route('paypal.success'),
                "cancel_url" => route('paypal.cancel')
            ]
        ]);

        if (isset($response['id']) && $response['id'] !== null) {
            Session::put('invoice_id', $invoiceId); // for use on success

            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        }

        return back()->with('error', 'Unable to process payment.');
    }

    public function success(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request->token);

        if (isset($response['status']) && $response['status'] === 'COMPLETED') {
            $invoiceId = Session::get('invoice_id');
            $invoice = Invoice::findOrFail($invoiceId);

            // ✅ Update Invoice
            $invoice->status = 'PAID';
            $invoice->payment_method = 'paypal';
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

        return redirect()->route('Invoice.list')->with('error', 'Payment failed.');
    }

    public function cancel()
    {
        return redirect()->route('invoice.list')->with('error', 'Payment cancelled.');
    }
}
