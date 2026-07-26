@extends('layouts.app')

@section('title', 'SECURE PAYMENT | VOLT_TECH')

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .neo-shadow {
        box-shadow: 6px 6px 0px 0px #000000;
    }
    .neo-shadow-sm {
        box-shadow: 4px 4px 0px 0px #000000;
    }
    .neo-shadow-active {
        box-shadow: 2px 2px 0px 0px #000000;
    }
    input:focus {
        outline: none;
        border-width: 6px !important;
        background-color: #f3f3f3;
    }
</style>
@endpush

@section('content')
<main class="max-w-[1200px] mx-auto px-grid-margin py-stack-lg min-h-screen">
    <!-- Back Link & Title -->
    <div class="mb-stack-lg">
        <a class="inline-flex items-center gap-2 font-button text-button uppercase hover:text-tertiary transition-colors group" href="{{ route('checkout.index') }}">
            <span class="material-symbols-outlined group-hover:-translate-x-1 transition-transform">arrow_back</span>
            Back to Shipping
        </a>
        <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg uppercase mt-stack-sm leading-tight">
            CHECKOUT_<span class="text-primary">SECURE</span>
        </h1>
    </div>

    @php
        $shippingCost = $shippingCost ?? 0.00;
        $shippingMethodName = 'FREE';
        if ($shippingCost == 19.00) {
            $shippingMethodName = '$19.00 (EXPRESS)';
        } elseif ($shippingCost == 45.00) {
            $shippingMethodName = '$45.00 (OVERNIGHT)';
        }
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <!-- Payment Configuration (Left/Main) -->
        <section class="lg:col-span-8 space-y-gutter">
            <!-- Security Badge -->
            <div class="bg-on-background text-primary-fixed p-stack-md flex items-center justify-between border-4 border-on-background neo-shadow">
                <div class="flex items-center gap-stack-md">
                    <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                    <div>
                        <p class="font-headline-md text-headline-md uppercase leading-none">SECURE TRANSACTION</p>
                        <p class="font-body-md text-body-md opacity-80 uppercase tracking-widest mt-1">256-Bit Encrypted Link</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="material-symbols-outlined text-5xl opacity-30">shield_lock</span>
                </div>
            </div>

            <!-- Payment Method Selection -->
            <div class="border-4 border-on-background bg-white neo-shadow p-stack-md">
                <h2 class="font-headline-md text-headline-md uppercase mb-stack-md flex items-center gap-2">
                    <span class="material-symbols-outlined">payments</span> 01. SELECT_METHOD
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-stack-md">
                    <!-- Method Option Cards -->
                    <button type="button" class="payment-method-btn border-4 border-on-background p-4 flex flex-col items-center gap-2 transition-all bg-primary-container neo-shadow-sm translate-x-1 translate-y-1 shadow-[2px_2px_0px_0px_#000000]" id="btn-card" onclick="selectMethod('card')">
                        <span class="material-symbols-outlined text-4xl">credit_card</span>
                        <span class="font-button text-button uppercase">CREDIT_CARD</span>
                    </button>
                    <button type="button" class="payment-method-btn border-4 border-on-background p-4 flex flex-col items-center gap-2 transition-all bg-surface hover:bg-surface-container-high neo-shadow" id="btn-paypal" onclick="selectMethod('paypal')">
                        <span class="material-symbols-outlined text-4xl">account_balance_wallet</span>
                        <span class="font-button text-button uppercase">PAYPAL</span>
                    </button>
                    <button type="button" class="payment-method-btn border-4 border-on-background p-4 flex flex-col items-center gap-2 transition-all bg-surface hover:bg-surface-container-high neo-shadow" id="btn-crypto" onclick="selectMethod('crypto')">
                        <span class="material-symbols-outlined text-4xl">currency_bitcoin</span>
                        <span class="font-button text-button uppercase">CRYPTO</span>
                    </button>
                </div>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <input type="hidden" name="full_name" value="{{ $shippingData['full_name'] ?? auth()->user()->name ?? '' }}" />
                <input type="hidden" name="email" value="{{ $shippingData['email'] ?? auth()->user()->email ?? '' }}" />
                <input type="hidden" name="phone" value="{{ $shippingData['phone'] ?? '' }}" />
                <input type="hidden" name="address" value="{{ $shippingData['address'] ?? '' }}" />
                <input type="hidden" name="city" value="{{ $shippingData['city'] ?? '' }}" />
                <input type="hidden" name="zip_code" value="{{ $shippingData['zip_code'] ?? '' }}" />
                <input type="hidden" name="shipping" value="{{ $shippingMethod }}" />
                <input type="hidden" name="payment_method" id="selected-payment-method" value="CREDIT_CARD" />

                <!-- Form Area -->
                <div class="border-4 border-on-background bg-white neo-shadow p-stack-lg" id="payment-form-container">
                    <!-- Credit Card Form (Visible by default) -->
                    <div class="space-y-stack-md" id="form-card">
                        <h2 class="font-headline-md text-headline-md uppercase mb-stack-md">02. CARD_DETAILS</h2>
                        <div class="space-y-stack-sm">
                            <label class="font-label-bold text-label-bold uppercase">CARDHOLDER NAME</label>
                            <input class="w-full border-4 border-on-background p-4 font-body-md uppercase transition-all" placeholder="J. DOE" type="text" />
                        </div>
                        <div class="space-y-stack-sm">
                            <label class="font-label-bold text-label-bold uppercase">CARD NUMBER</label>
                            <div class="relative">
                                <input class="w-full border-4 border-on-background p-4 font-body-md transition-all" placeholder="0000 0000 0000 0000" type="text" />
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 flex gap-2">
                                    <span class="material-symbols-outlined text-on-surface-variant">credit_card</span>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-stack-md">
                            <div class="space-y-stack-sm">
                                <label class="font-label-bold text-label-bold uppercase">EXPIRY_DATE</label>
                                <input class="w-full border-4 border-on-background p-4 font-body-md transition-all" placeholder="MM/YY" type="text" />
                            </div>
                            <div class="space-y-stack-sm">
                                <label class="font-label-bold text-label-bold uppercase">CVV_CODE</label>
                                <input class="w-full border-4 border-on-background p-4 font-body-md transition-all" placeholder="***" type="password" />
                            </div>
                        </div>
                    </div>

                    <!-- PayPal Placeholder (Hidden) -->
                    <div class="hidden text-center py-stack-lg space-y-4" id="form-paypal">
                        <span class="material-symbols-outlined text-6xl text-primary">account_balance_wallet</span>
                        <p class="font-headline-md uppercase">REDIRECT TO PAYPAL</p>
                        <p class="font-body-md">You will be securely redirected to complete your purchase via PayPal Express.</p>
                    </div>

                    <!-- Crypto Placeholder (Hidden) -->
                    <div class="hidden text-center py-stack-lg space-y-4" id="form-crypto">
                        <div class="flex justify-center gap-4">
                            <span class="material-symbols-outlined text-4xl text-secondary">monetization_on</span>
                            <span class="material-symbols-outlined text-4xl text-secondary">currency_bitcoin</span>
                            <span class="material-symbols-outlined text-4xl text-secondary">token</span>
                        </div>
                        <p class="font-headline-md uppercase">BITPAY GATEWAY</p>
                        <p class="font-body-md">Connect your wallet or scan the QR code in the next step to pay with BTC, ETH, or USDC.</p>
                    </div>
                </div>

                <!-- Action Area -->
                <div class="flex flex-col gap-4 mt-gutter">
                    @php
                        if (!empty($cart) && count($cart) > 0) {
                            $calcSubtotal = 0;
                            foreach($cart as $item) {
                                $calcSubtotal += $item['price'] * $item['quantity'];
                            }
                        } else {
                            $calcSubtotal = 2499.00;
                        }
                        $totalDue = $calcSubtotal + $shippingCost;
                    @endphp
                    <button type="submit" class="w-full py-8 bg-primary-container border-4 border-on-background text-on-background font-display-lg text-headline-lg uppercase transition-all neo-shadow active:translate-x-1 active:translate-y-1 active:shadow-[2px_2px_0px_0px_#000000] hover:bg-secondary-container" id="pay-now-btn">
                        PAY_NOW_(${{ number_format($totalDue, 2) }})
                    </button>
                    <p class="text-center font-label-bold text-on-surface-variant opacity-60 uppercase italic">
                        BY CLICKING 'PAY NOW', YOU AGREE TO OUR ZERO-REFUND NO-REGRETS HARDWARE POLICY.
                    </p>
                </div>
            </form>
        </section>

        <!-- Order Summary (Right/Side) -->
        <aside class="lg:col-span-4 space-y-gutter sticky top-28">
            <div class="border-4 border-on-background bg-tertiary-container neo-shadow p-stack-md">
                <h3 class="font-headline-md text-headline-md uppercase border-b-4 border-on-background pb-2 mb-stack-md">ORDER_SUMMARY</h3>
                <div class="space-y-4">
                    @if(!empty($cart) && count($cart) > 0)
                        @foreach($cart as $item)
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-button uppercase">{{ $item['name'] }}</p>
                                    <p class="text-label-bold opacity-70">Qty: {{ $item['quantity'] }}</p>
                                </div>
                                <span class="font-button">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                            </div>
                        @endforeach
                    @else
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-button uppercase">VOLT-GPU RTX 4090</p>
                                <p class="text-label-bold opacity-70">Overclocked Edition</p>
                            </div>
                            <span class="font-button">$1,899.00</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-button uppercase">NEON-GLOW CASE</p>
                                <p class="text-label-bold opacity-70">Liquid Cooled v3</p>
                            </div>
                            <span class="font-button">$450.00</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-button uppercase">VOLT_CARE PLUS</p>
                                <p class="text-label-bold opacity-70">3-Year Warranty</p>
                            </div>
                            <span class="font-button">$150.00</span>
                        </div>
                    @endif
                </div>

                <div class="mt-stack-md pt-stack-md border-t-4 border-on-background flex flex-col gap-2">
                    <div class="flex justify-between font-body-md opacity-80 uppercase">
                        <span>SUBTOTAL</span>
                        <span>${{ number_format($calcSubtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between font-body-md opacity-80 uppercase">
                        <span>SHIPPING</span>
                        <span class="text-secondary font-bold">{{ $shippingMethodName }}</span>
                    </div>
                    <div class="flex justify-between font-headline-md text-headline-md uppercase mt-2 bg-on-background text-primary-fixed p-2">
                        <span>TOTAL_DUE</span>
                        <span>${{ number_format($totalDue, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Promo Code -->
            <div class="border-4 border-on-background bg-white neo-shadow p-stack-md">
                <label class="font-label-bold text-label-bold uppercase block mb-2">PROMO_CODE</label>
                <div class="flex gap-2">
                    <input class="flex-1 border-4 border-on-background p-2 font-body-md uppercase" placeholder="VOLTAGE20" type="text" />
                    <button type="button" class="bg-secondary-fixed text-on-secondary-fixed border-4 border-on-background px-4 font-button uppercase neo-shadow-sm active:translate-x-0.5 active:translate-y-0.5 active:shadow-none">APPLY</button>
                </div>
            </div>

            <!-- Product Preview Image -->
            <div class="border-4 border-on-background bg-white neo-shadow overflow-hidden group">
                <div class="h-48 bg-surface-dim relative overflow-hidden">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="High performance computer graphics card" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC3konYQ1CMOjFkZ-giwzXOAIg5UbJus4DChmni6p8jv7VIIdlgOFG7P7gR62q_GpG60H1EJRexKJ4Bxp3JJxu40H5HJOa2xvrz4gIr2Zq8BjCEXIjv20BfGQhv4Tkhpt3wOK8VZ3MMtu-nGmhL6QyVlAgHagBCIGk4Y6bPQLkWBV964TSaNFxmdo1sp-un_oWwIj6vNwHBIdDWLpxCZj7c3IR7MVTl3FHkuj2Fi88hngGTChhpLcLkzQ" />
                    <div class="absolute top-2 left-2 bg-tertiary text-on-primary px-2 py-1 font-label-bold uppercase border-2 border-on-background">IN_STOCK</div>
                </div>
            </div>
        </aside>
    </div>
</main>
@endsection

@push('scripts')
<script>
    const totalDueFormatted = "${{ number_format($totalDue, 2) }}";

    function selectMethod(method) {
        // Reset all buttons
        const buttons = document.querySelectorAll('.payment-method-btn');
        buttons.forEach(btn => {
            btn.classList.remove('bg-primary-container', 'translate-x-1', 'translate-y-1', 'shadow-[2px_2px_0px_0px_#000000]');
            btn.classList.add('bg-surface', 'hover:bg-surface-container-high', 'neo-shadow');
        });

        // Set active button
        const activeBtn = document.getElementById(`btn-${method}`);
        activeBtn.classList.remove('bg-surface', 'hover:bg-surface-container-high', 'neo-shadow');
        activeBtn.classList.add('bg-primary-container', 'translate-x-1', 'translate-y-1', 'shadow-[2px_2px_0px_0px_#000000]');

        // Toggle forms
        const forms = ['card', 'paypal', 'crypto'];
        forms.forEach(f => {
            const formEl = document.getElementById(`form-${f}`);
            if (f === method) {
                formEl.classList.remove('hidden');
            } else {
                formEl.classList.add('hidden');
            }
        });

        // Update Pay Button Text & Hidden Input
        const hiddenMethodInput = document.getElementById('selected-payment-method');
        if (hiddenMethodInput) {
            hiddenMethodInput.value = method.toUpperCase();
        }

        const payBtn = document.getElementById('pay-now-btn');
        if (method === 'card') {
            payBtn.innerText = `PAY_NOW_(${totalDueFormatted})`;
        } else if (method === 'paypal') {
            payBtn.innerText = 'CONTINUE_TO_PAYPAL';
        } else {
            payBtn.innerText = 'GENERATE_ADDRESS';
        }
    }

    // Initialize micro-interactions
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            if (input.parentElement) {
                input.parentElement.classList.add('scale-[1.01]');
            }
        });
        input.addEventListener('blur', () => {
            if (input.parentElement) {
                input.parentElement.classList.remove('scale-[1.01]');
            }
        });
    });
</script>
@endpush
