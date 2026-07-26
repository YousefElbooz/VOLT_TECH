@extends('layouts.app')

@section('title', 'VOLT_TECH - Your Cart')

@section('content')
<main class="w-full max-w-[1800px] mx-auto px-grid-margin py-stack-lg">
    <h1 class="font-display-lg text-display-lg uppercase border-b-border-width border-on-background pb-4 mb-stack-lg">Your Cart</h1>
    
    @if(session('success'))
        <div class="bg-primary text-on-primary p-4 mb-stack-lg border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] font-headline-md uppercase">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))
        <div class="bg-surface-container-low p-stack-xl border-border-width border-on-background text-center flex flex-col items-center shadow-[6px_6px_0px_0px_#000000]">
            <span class="material-symbols-outlined text-[6rem] mb-4" data-icon="shopping_cart">shopping_cart</span>
            <h2 class="font-display-md text-display-md uppercase">Your cart is empty</h2>
            <p class="font-body-md mt-4 text-on-surface-variant max-w-md">Looks like you haven't added anything to your arsenal yet.</p>
            <a href="{{ route('shop') }}" class="mt-stack-md bg-primary-fixed border-border-width border-on-background text-on-background py-4 px-8 brutal-shadow brutal-shadow-active font-button text-button uppercase transition-all">
                Return to Shop
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <div class="lg:col-span-8 flex flex-col gap-stack-md">
                @php $total = 0; @endphp
                @foreach($cart as $id => $details)
                    @php $total += $details['price'] * $details['quantity']; @endphp
                    <div class="bg-surface border-border-width border-on-background flex flex-col sm:flex-row shadow-[4px_4px_0px_0px_#000000]">
                        <div class="w-full sm:w-48 h-48 border-b-border-width sm:border-b-0 sm:border-r-border-width border-on-background flex-shrink-0 bg-surface-container flex justify-center items-center overflow-hidden">
                            @if($details['image'])
                                <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"/>
                                <div class="hidden w-full h-full items-center justify-center bg-[#222222] text-[#eaea00] font-headline-md text-center p-2 uppercase">
                                    {{ $details['name'] }}
                                </div>
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-[#222222] text-[#eaea00] font-headline-md text-center p-2 uppercase">
                                    {{ $details['name'] }}
                                </div>
                            @endif
                        </div>
                        <div class="p-4 flex flex-col flex-grow justify-between">
                            <div>
                                <h3 class="font-headline-md text-headline-md uppercase line-clamp-2">{{ $details['name'] }}</h3>
                                <div class="font-display-sm text-display-sm mt-2 text-primary">${{ number_format($details['price'], 2) }}</div>
                            </div>
                            <div class="flex justify-between items-end mt-4">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center">
                                    @csrf
                                    <label class="sr-only" for="quantity-{{ $id }}">Quantity</label>
                                    <input type="number" name="quantity" id="quantity-{{ $id }}" value="{{ $details['quantity'] }}" min="1" class="w-20 border-border-width border-on-background bg-surface-container-low p-2 font-button text-center focus:outline-none focus:bg-secondary-container transition-colors mr-2">
                                    <button type="submit" class="bg-secondary-container text-on-background border-border-width border-on-background px-4 py-2 font-button uppercase hover:bg-on-background hover:text-on-primary transition-colors brutal-shadow">Update</button>
                                </form>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-error border-border-width border-error px-4 py-2 font-button uppercase hover:bg-error hover:text-on-error transition-colors flex items-center gap-1">
                                        Remove <span class="material-symbols-outlined text-sm" data-icon="delete">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="lg:col-span-4">
                <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-grid-margin flex flex-col sticky top-[100px]">
                    <h2 class="font-headline-lg text-headline-lg uppercase border-b-border-width border-on-background pb-4 mb-4">Summary</h2>
                    <div class="flex justify-between font-body-lg text-body-lg mb-2">
                        <span>Subtotal</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between font-body-lg text-body-lg mb-4 text-on-surface-variant">
                        <span>Estimated Shipping</span>
                        <span>Calculated at checkout</span>
                    </div>
                    <div class="flex justify-between font-display-sm text-display-sm border-t-border-width border-on-background pt-4 mb-stack-lg">
                        <span>Total</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="w-full bg-primary-fixed border-border-width border-on-background text-on-background py-4 font-button text-button uppercase brutal-shadow brutal-shadow-active transition-all flex justify-center items-center gap-2">
                        Checkout <span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    @endif
</main>
@endsection
