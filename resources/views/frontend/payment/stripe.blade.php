@extends('frontend.layouts.app')

@section('title', 'Stripe Payment')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg border-0 p-4 rounded-4">

                <h4 class="mb-3 fw-bold">Pay with Card</h4>

                <p class="mb-1"><strong>Order:</strong> {{ $order->order_number }}</p>
                <p class="mb-4"><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>

                <form id="payment-form">

                    {{-- CARD NUMBER --}}
                    <label class="form-label fw-semibold">Card number</label>
                    <div class="position-relative mb-3">
                        <div id="card-number" class="form-control p-3 pe-5"></div>

                        <div class="position-absolute top-50 end-0 translate-middle-y me-3 d-flex gap-2">
                            <img id="visa-icon" src="https://img.icons8.com/color/36/visa.png" width="32">
                            <img id="mc-icon" src="https://img.icons8.com/color/36/mastercard-logo.png" width="32">
                            <img id="amex-icon" src="https://img.icons8.com/color/36/amex.png" width="32">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Expiry date</label>
                            <div id="card-expiry" class="form-control p-3"></div>
                        </div>

                        <div class="col-6">
                            <label class="form-label fw-semibold">Security code</label>
                            <div id="card-cvc" class="form-control p-3"></div>
                        </div>
                    </div>

                    {{-- ERROR MESSAGE --}}
                    <div id="card-errors" class="text-danger mt-3"></div>

                    <button id="submit"
                        class="btn w-100 mt-4 fw-semibold text-white"
                        style="background:#f97316;">
                        Pay ${{ number_format($order->total_amount, 2) }}
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>


<script src="https://js.stripe.com/v3/"></script>

<script>
    const stripe = Stripe("{{ $stripeKey }}");
    const elements = stripe.elements();

    const style = {
        base: {
            fontSize: '16px',
            color: '#32325d',
            fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
            '::placeholder': {
                color: '#aab7c4'
            }
        }
    };

    const cardNumber = elements.create('cardNumber', { style: style });
    const cardExpiry = elements.create('cardExpiry', { style: style });
    const cardCvc = elements.create('cardCvc', { style: style });

    cardNumber.mount('#card-number');
    cardExpiry.mount('#card-expiry');
    cardCvc.mount('#card-cvc');

    // CARD BRAND DETECTION
    cardNumber.on('change', function(event) {

        document.getElementById('visa-icon').style.opacity = 0.3;
        document.getElementById('mc-icon').style.opacity = 0.3;
        document.getElementById('amex-icon').style.opacity = 0.3;

        if (event.brand === 'visa') {
            document.getElementById('visa-icon').style.opacity = 1;
        }

        if (event.brand === 'mastercard') {
            document.getElementById('mc-icon').style.opacity = 1;
        }

        if (event.brand === 'amex') {
            document.getElementById('amex-icon').style.opacity = 1;
        }

        const displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

    document.getElementById('payment-form').addEventListener('submit', async (e) => {
        e.preventDefault();

        const { paymentIntent, error } = await stripe.confirmCardPayment(
            "{{ $clientSecret }}", {
                payment_method: {
                    card: cardNumber
                }
            }
        );

        if (error) {
            document.getElementById('card-errors').textContent = error.message;
        } else if (paymentIntent.status === 'succeeded') {
            window.location.href = "{{ route('stripe.success', $order) }}";
        }
    });
</script>

@endsection
