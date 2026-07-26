@extends('layouts.app')

@section('title', 'VOLT_TECH - Upgrade or Expire')

@section('content')
    <x-hero />

<!-- Featured Categories -->
<section class="px-grid-margin py-stack-lg border-b-border-width border-on-background bg-surface-container-low">
    <div class="flex justify-between items-end mb-stack-md border-b-border-width border-on-background pb-stack-sm">
        <h2 class="font-headline-lg text-headline-lg uppercase tracking-tighter">Categories</h2>
        <a class="font-button text-button underline uppercase flex items-center gap-1" href="{{ route('shop') }}">All <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mt-stack-lg">
        @php
            $catIcons = [
                'gaming' => 'sports_esports',
                'audio' => 'headphones',
                'mobile' => 'smartphone',
                'computing' => 'computer',
                'accessories' => 'extension',
            ];
            $catImages = [
                'gaming' => 'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=400&q=80',
                'audio' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=400&q=80',
                'mobile' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=400&q=80',
                'computing' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=400&q=80',
                'accessories' => 'https://images.unsplash.com/photo-1526738549149-8e07eca6c147?auto=format&fit=crop&w=400&q=80',
            ];
            $bgClasses = [
                'bg-inverse-primary text-on-primary-fixed',
                'bg-tertiary-container text-on-tertiary-container',
                'bg-secondary-container text-on-secondary-container',
                'bg-surface-container-highest text-on-surface',
            ];
        @endphp

        @foreach($categories->take(4) as $idx => $category)
            @php
                $slug = strtolower($category->slug);
                $icon = $catIcons[$slug] ?? 'category';
                $img = $catImages[$slug] ?? 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=400&q=80';
                $bg = $bgClasses[$idx % count($bgClasses)];
            @endphp
            <a href="{{ route('shop', ['category' => $category->id]) }}" class="bg-surface brutal-border brutal-shadow flex flex-col group cursor-pointer transition-transform hover:-translate-y-1">
                <div class="h-48 border-b-border-width border-on-background relative overflow-hidden bg-surface-container">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $img }}" alt="{{ $category->name }}"/>
                </div>
                <div class="p-4 flex justify-between items-center {{ $bg }}">
                    <div>
                        <h3 class="font-headline-md text-headline-md uppercase">{{ $category->name }}</h3>
                        <span class="text-[10px] font-bold uppercase opacity-80">{{ count($category->products) }} PRODUCTS</span>
                    </div>
                    <span class="material-symbols-outlined">{{ $icon }}</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
<!-- Flash Sale -->
<section class="bg-primary-container px-grid-margin py-stack-lg border-b-border-width border-on-background">
<div class="grid grid-cols-4 md:grid-cols-12 gap-gutter items-center">
<div class="col-span-4 md:col-span-4 flex flex-col gap-stack-sm">
<div class="inline-block bg-on-background text-primary-fixed px-3 py-1 font-label-bold text-label-bold uppercase w-max brutal-border">
                        FLASH SALE
                    </div>
<h2 class="font-display-lg-mobile md:font-headline-lg text-display-lg-mobile md:text-headline-lg uppercase tracking-tight text-on-primary-container">
                        DON'T BLINK
                    </h2>
<!-- Timer -->
<div class="flex gap-2 mt-4">
<div class="bg-surface brutal-border brutal-shadow p-2 text-center w-16">
<div class="font-headline-lg text-headline-lg">02</div>
<div class="font-label-bold text-label-bold text-[10px]">HRS</div>
</div>
<div class="font-headline-lg text-headline-lg self-center">:</div>
<div class="bg-surface brutal-border brutal-shadow p-2 text-center w-16">
<div class="font-headline-lg text-headline-lg">45</div>
<div class="font-label-bold text-label-bold text-[10px]">MIN</div>
</div>
<div class="font-headline-lg text-headline-lg self-center">:</div>
<div class="bg-surface brutal-border brutal-shadow p-2 text-center w-16">
<div class="font-headline-lg text-headline-lg">13</div>
<div class="font-label-bold text-label-bold text-[10px]">SEC</div>
</div>
</div>
</div>
<div class="col-span-4 md:col-span-8 flex gap-gutter overflow-x-auto pb-4 snap-x snap-mandatory hide-scrollbar mt-stack-md md:mt-0">
<!-- Product 1 -->
<div class="min-w-[280px] bg-surface brutal-border brutal-shadow flex flex-col snap-start">
<div class="h-40 border-b-border-width border-on-background relative bg-surface-container">
<div class="absolute top-2 left-2 bg-tertiary text-on-tertiary px-2 py-1 font-label-bold text-[12px] uppercase brutal-border z-10">-40%</div>
<img class="w-full h-full object-cover" data-alt="A sleek, angular smartwatch with a bright neon green display resting on a solid white platform. Harsh overhead lighting creates a distinctive, solid black rectangular drop shadow. The style is neo-brutalist and high-contrast." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBL6HJ-jbMAM5sKBcOGlmKfMCGHUR1QcQ2PX9RSaMoo7HjXySo0qG_TBxBB3uaAp8VSSajDtCReQ1TwiWdY066tazslIDxiyBu_Sr8GE3aCBjjwGUfeHTv-zh2Rpo0f-7ejlDQ5Ne9e9RfYGakNKHl3fvyVwijViZ75bKw9-pc4gXu1xEokH4OUETL-SbRaksJyBwRsP5_QgsSLtS7j9zKFpnfa2q8cPGqviiymZtIK7N0HiFNUQhye5Q"/>
</div>
<div class="p-4 flex flex-col gap-2">
<h4 class="font-headline-md text-headline-md truncate uppercase text-lg">V-Tech Chronos</h4>
<div class="flex items-center gap-2">
<span class="bg-tertiary-container text-on-tertiary-container brutal-border px-2 py-1 font-button text-button">$149</span>
<span class="line-through text-on-surface-variant text-sm">$249</span>
</div>
</div>
</div>
<!-- Product 2 -->
<div class="min-w-[280px] bg-surface brutal-border brutal-shadow flex flex-col snap-start">
<div class="h-40 border-b-border-width border-on-background relative bg-surface-container">
<div class="absolute top-2 left-2 bg-tertiary text-on-tertiary px-2 py-1 font-label-bold text-[12px] uppercase brutal-border z-10">-25%</div>
<img class="w-full h-full object-cover" data-alt="A pair of true wireless earbuds rendered in matte black with aggressive red geometric accents. They sit beside an open angular charging case on a stark white surface. A heavy 6px hard shadow grounds the items in a neo-brutalist aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBUKKcVw0sHFAM6lPih54Vx2tnSSQfCZNBtVWxpk34vo-g3PlEl2mSjDzcWeEHb2ReE-U0Dlk4_RJWNVqiqlm_wflU-5OSt14eraq-kiFFpYecw0cGtpsgs0RDQLRn4mp--W5seZJX88k8g7xKIPFZt_qyZCdALCiS51j1AqbsThOdkrBPLJjJQ6k--kvxXTwSK1Lb0A8DZRFrraLA6u7rNwW4Ip2IH33RNVJe5HQoSF35QkPVepRSujQ"/>
</div>
<div class="p-4 flex flex-col gap-2">
<h4 class="font-headline-md text-headline-md truncate uppercase text-lg">Sonic Buds Pro</h4>
<div class="flex items-center gap-2">
<span class="bg-tertiary-container text-on-tertiary-container brutal-border px-2 py-1 font-button text-button">$89</span>
<span class="line-through text-on-surface-variant text-sm">$119</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Newsletter -->
<section class="px-grid-margin py-stack-lg bg-surface">
<div class="max-w-3xl mx-auto flex flex-col items-center text-center gap-stack-md border-border-width border-on-background p-stack-lg bg-surface-container brutal-shadow">
<span class="material-symbols-outlined text-4xl text-tertiary">mail</span>
<h2 class="font-headline-lg text-headline-lg uppercase">Stay Wired</h2>
<p class="font-body-md text-body-md">Get intel on fresh drops, flash sales, and exclusive tech before anyone else.</p>
<form class="w-full mt-stack-sm flex flex-col md:flex-row gap-4" onsubmit="event.preventDefault();">
<input class="flex-grow bg-surface brutal-border px-4 py-3 font-body-md text-body-md focus:outline-none focus:bg-secondary-container focus:ring-0 transition-colors placeholder:text-on-surface-variant uppercase" placeholder="ENTER YOUR EMAIL..." type="email"/>
<button class="bg-tertiary text-on-tertiary brutal-border brutal-shadow brutal-shadow-hover brutal-shadow-active px-6 py-3 font-button text-button uppercase whitespace-nowrap" type="submit">
                        JOIN THE REVOLUTION
                    </button>
</form>
</div>
</section>
@endsection
