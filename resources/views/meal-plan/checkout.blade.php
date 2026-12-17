@extends('layouts.app')

@section('title', 'Checkout - Santap')

@section('content')

<div class="dashboard-page">

    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-eyebrow">COMPLETE YOUR ORDER</span>
            <h1>Checkout 🥗</h1>
            <p>Review your order details before proceeding with payment.</p>
        </div>
    </section>

    <div class="checkout-layout">

        {{-- ORDER SUMMARY --}}
        <div class="checkout-main">

            <div class="checkout-card">
                <span class="dashboard-eyebrow">ORDER SUMMARY</span>

                <h2>
                    {{ [
                        'Murah' => 'Affordable',
                        'Reguler' => 'Regular',
                        'Premium' => 'Premium',
                    ][$mealPlan->plan_name] ?? $mealPlan->plan_name }} Plan
                </h2>

                <div class="checkout-info-row">
                    <span>Subscription Duration</span>
                    <strong>30 Days</strong>
                </div>

                <div class="checkout-info-row">
                    <span>Total Meals</span>
                    <strong>{{ $mealPlan->items->count() }} Meals</strong>
                </div>

                <div class="checkout-info-row">
                    <span>Meal Frequency</span>
                    <strong>3 Meals a Day</strong>
                </div>

                <div class="checkout-info-row">
                    <span>Meal Plan Status</span>
                    <strong class="status-approved">Approved</strong>
                </div>
            </div>

            {{-- CUSTOMER INFORMATION --}}
            <div class="checkout-card">
                <span class="dashboard-eyebrow">CUSTOMER INFORMATION</span>
                <h2>Customer Details</h2>

                <div class="checkout-info-row">
                    <span>Name</span>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>

                <div class="checkout-info-row">
                    <span>Email</span>
                    <strong>{{ auth()->user()->email }}</strong>
                </div>
            </div>

            {{-- PAYMENT METHOD --}}
            <div class="checkout-card">
                <span class="dashboard-eyebrow">PAYMENT METHOD</span>
                <h2>Choose Payment Method</h2>

                <p class="checkout-note">
                    Select your preferred payment method.
                </p>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="bank_transfer" checked>
                    <span>
                        <strong>Bank Transfer</strong>
                        <small>Pay through your bank account.</small>
                    </span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="ewallet">
                    <span>
                        <strong>E-Wallet</strong>
                        <small>Pay using your digital wallet.</small>
                    </span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="qris">
                    <span>
                        <strong>QRIS</strong>
                        <small>Scan a QR code to simulate a payment.</small>
                    </span>
                </label>

                {{-- DEMO QRIS PANEL --}}
                <div class="qris-panel" id="qrisPanel" hidden>

                    <div class="qris-heading">
                        <span class="qris-badge">DEMO PAYMENT</span>
                        <h3>QRIS Payment</h3>
                        <p>Scan the QR code below to simulate the payment process.</p>
                    </div>

                    <div class="qris-code-wrapper">
                        <div class="qris-code" id="qrisCode" aria-label="Decorative demo QR pattern"></div>
                    </div>

                    <div class="qris-warning">
                        <strong>Demo Only</strong>
                        <p>
                            This is a decorative QR-style graphic, not a real QRIS payment code.
                            It cannot be scanned and no actual payment will be processed.
                        </p>
                    </div>

                    <div class="qris-payment-info">
                        <div>
                            <span>Merchant</span>
                            <strong>Santap Demo Store</strong>
                        </div>

                        <div>
                            <span>Payment Amount</span>
                            <strong>
                                Rp{{ number_format((float) $mealPlan->total_price, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div>
                            <span>Payment Status</span>
                            <strong class="qris-pending">Waiting for Payment</strong>
                        </div>
                    </div>

                </div>

                <p class="checkout-note">
                    Payment methods are currently for demonstration purposes only.
                    No actual payment will be processed.
                </p>
            </div>

        </div>

        {{-- PRICE SUMMARY --}}
        <div class="checkout-sidebar">

            <div class="checkout-card price-card">
                <span class="dashboard-eyebrow">PAYMENT SUMMARY</span>
                <h2>Price Summary</h2>

                <div class="checkout-info-row">
                    <span>
                        {{ [
                            'Murah' => 'Affordable',
                            'Reguler' => 'Regular',
                            'Premium' => 'Premium',
                        ][$mealPlan->plan_name] ?? $mealPlan->plan_name }} Plan
                    </span>

                    <strong>
                        Rp{{ number_format((float) $mealPlan->total_price, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="checkout-info-row">
                    <span>Duration</span>
                    <strong>30 Days</strong>
                </div>

                <div class="checkout-total">
                    <span>Total Payment</span>
                    <h2>
                        Rp{{ number_format((float) $mealPlan->total_price, 0, ',', '.') }}
                    </h2>
                </div>

                <form action="{{ route('meal-plan.purchase', $mealPlan) }}" method="POST">
                    @csrf

                    <button type="submit" class="checkout-button">
                        Place Order
                    </button>
                </form>

                <p class="checkout-note">
                    Online payment processing will be available after payment gateway integration.
                </p>
            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentOptions = document.querySelectorAll('input[name="payment_method"]');
    const qrisPanel = document.getElementById('qrisPanel');
    const qrisCode = document.getElementById('qrisCode');

    // Generate a decorative QR-style pattern.
    // This is intentionally NOT a valid or scannable QR code.
    function generateDemoQR() {
        if (!qrisCode || qrisCode.children.length > 0) {
            return;
        }

        const size = 25;

        function isFinderPattern(x, y, startX, startY) {
            const localX = x - startX;
            const localY = y - startY;

            if (localX < 0 || localX > 6 || localY < 0 || localY > 6) {
                return null;
            }

            return (
                localX === 0 ||
                localX === 6 ||
                localY === 0 ||
                localY === 6 ||
                (localX >= 2 && localX <= 4 &&
                 localY >= 2 && localY <= 4)
            );
        }

        for (let y = 0; y < size; y++) {
            for (let x = 0; x < size; x++) {
                let dark = ((x * 7 + y * 11 + x * y * 3) % 13) < 6;

                const patterns = [
                    [0, 0],
                    [18, 0],
                    [0, 18]
                ];

                for (const [startX, startY] of patterns) {
                    const finder = isFinderPattern(x, y, startX, startY);

                    if (finder !== null) {
                        dark = finder;
                        break;
                    }
                }

                const cell = document.createElement('div');
                cell.className = dark ? 'qris-cell dark' : 'qris-cell';

                qrisCode.appendChild(cell);
            }
        }
    }

    function updatePaymentDisplay() {
        const selectedPayment = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        const isQrisSelected = selectedPayment &&
            selectedPayment.value === 'qris';

        qrisPanel.hidden = !isQrisSelected;

        if (isQrisSelected) {
            generateDemoQR();
        }
    }

    paymentOptions.forEach(function (option) {
        option.addEventListener('change', updatePaymentDisplay);
    });

    updatePaymentDisplay();
});
</script>

@endsection