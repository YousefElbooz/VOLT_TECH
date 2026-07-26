<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>@yield('title', 'VOLT_TECH')</title>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;700&amp;family=Space+Grotesk:wght@600;700&amp;display=swap" rel="stylesheet"/>
@vite(['resources/css/app.css'])
@stack('styles')
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col">
<!-- TopAppBar -->
<header class="bg-surface text-primary dark:text-primary-fixed w-full border-b-border-width border-on-background dark:border-outline-variant border-b-4 border-on-background shadow-[6px_6px_0px_0px_#000000] flex justify-between items-center px-grid-margin py-4 w-full sticky top-0 z-50">
<a href="{{ url('/') }}" class="font-display-lg text-headline-lg uppercase italic text-on-background dark:text-on-primary-fixed">VOLT_TECH</a>
<nav class="hidden md:flex gap-gutter items-center">
<a class="text-on-surface dark:text-on-surface-variant font-button uppercase hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all active:translate-x-1 active:translate-y-1 active:shadow-[2px_2px_0px_0px_#000000]" href="{{ route('shop') }}">Shop</a>
<a class="text-on-surface dark:text-on-surface-variant font-button uppercase hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all active:translate-x-1 active:translate-y-1 active:shadow-[2px_2px_0px_0px_#000000]" href="{{ route('track.order') }}">Track Order</a>
<a class="text-on-surface dark:text-on-surface-variant font-button uppercase hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all active:translate-x-1 active:translate-y-1 active:shadow-[2px_2px_0px_0px_#000000]" href="{{ route('cart.index') }}">Cart</a>
@auth
    @if(auth()->user()->isStaff())
        <a href="{{ auth()->user()->getDashboardRoute() }}" class="bg-primary-fixed text-on-primary-fixed font-button text-xs uppercase border-2 border-black px-3 py-1 shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 transition-all flex items-center gap-1 font-bold">
            <span class="material-symbols-outlined text-xs">dashboard</span>
            STAFF PORTAL
        </a>
    @endif
    
    <a href="{{ route('notifications.index') }}" class="relative p-2 bg-surface border-2 border-black shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 transition-all flex items-center justify-center" title="Notifications">
        <span class="material-symbols-outlined text-sm">notifications</span>
        @if(auth()->user()->unreadNotifications()->count() > 0)
            <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-error text-[10px] font-bold text-white border-2 border-black">
                {{ auth()->user()->unreadNotifications()->count() }}
            </span>
        @endif
    </a>
    <div class="flex items-center gap-2">
        <a href="{{ route('profile') }}" title="Click to view Profile" class="font-button text-xs uppercase bg-primary-container text-on-background border-2 border-black px-3 py-1 font-bold shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 transition-all flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">account_circle</span>
            {{ auth()->user()->first_name ? auth()->user()->first_name . ' ' . auth()->user()->last_name : auth()->user()->email }}
        </a>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="bg-error text-on-error border-2 border-black px-3 py-1 font-button text-xs uppercase hover:bg-on-background transition-colors shadow-[2px_2px_0px_0px_#000000] active:translate-x-0.5 active:translate-y-0.5 flex items-center gap-1 cursor-pointer">
                <span class="material-symbols-outlined text-xs">logout</span>
                Logout
            </button>
        </form>
    </div>
@else
    <a class="text-on-surface dark:text-on-surface-variant font-button uppercase hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all active:translate-x-1 active:translate-y-1 active:shadow-[2px_2px_0px_0px_#000000]" href="{{ route('login') }}">Login</a>
@endauth
</nav>
<div class="flex items-center gap-4">
<a href="{{ route('cart.index') }}" class="p-2 brutal-border brutal-shadow-hover bg-primary-container text-on-primary-container flex items-center justify-center">
<span class="material-symbols-outlined">shopping_cart</span>
</a>
</div>
</header>
<main class="flex-grow">
    @yield('content')
</main>
<!-- Footer -->
<footer class="bg-on-background dark:bg-surface-container-lowest w-full border-t-border-width border-on-background border-t-4 border-on-background w-full px-grid-margin py-stack-lg flex flex-col md:flex-row justify-between gap-gutter mt-auto">
<div class="flex flex-col gap-4">
<div class="font-display-lg text-headline-md text-primary-fixed">
                VOLT_TECH
            </div>
<p class="text-primary-fixed dark:text-primary font-body-md text-body-md max-w-sm">
                © 2024 VOLT_TECH ELECTRONICS. NO REFUNDS. NO REGRETS.
            </p>
</div>
<div class="flex flex-col sm:flex-row gap-gutter md:gap-stack-lg mt-8 md:mt-0">
<a class="text-surface dark:text-on-surface-variant font-button text-button uppercase hover:text-secondary-fixed transition-colors focus:ring-4 focus:ring-primary-fixed" href="#">Sitemap</a>
<a class="text-surface dark:text-on-surface-variant font-button text-button uppercase hover:text-secondary-fixed transition-colors focus:ring-4 focus:ring-primary-fixed" href="#">Privacy</a>
<a class="text-surface dark:text-on-surface-variant font-button text-button uppercase hover:text-secondary-fixed transition-colors focus:ring-4 focus:ring-primary-fixed" href="#">Terms</a>
<a class="text-surface dark:text-on-surface-variant font-button text-button uppercase hover:text-secondary-fixed transition-colors focus:ring-4 focus:ring-primary-fixed" href="#">Support</a>
</div>
</footer>
@stack('scripts')
</body></html>
