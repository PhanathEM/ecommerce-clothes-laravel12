<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class StripePaymentController extends Controller
{
    public function pay(Order $order)
    {
        abort_if($order->payment_status === 'paid', 403);

        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::create([
            'amount'   => (int) ($order->total_amount * 100), // cents
            'currency' => 'usd',
            'metadata' => [
                'order_id' => $order->id,
            ],
        ]);

        $order->update([
            'payment_method'        => 'stripe',
            'stripe_payment_intent' => $intent->id,
        ]);

        return view('frontend.payment.stripe', [
            'order'        => $order,
            'clientSecret' => $intent->client_secret,
            'stripeKey'    => config('services.stripe.key'),
        ]);
    }

    public function success(Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'status'         => 'completed',
        ]);

        return redirect()->route('checkout.success', $order);
    }
}
