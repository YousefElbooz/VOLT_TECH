@extends('layouts.app')

@section('title', 'VOLT_TECH - Shop')

@section('content')
<div class="w-full max-w-[1800px] mx-auto px-grid-margin py-stack-lg grid grid-cols-1 md:grid-cols-12 gap-gutter">
<!-- Sidebar Filters -->
<aside class="md:col-span-3 lg:col-span-3">
<form action="{{ route('shop') }}" method="GET" class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-grid-margin flex flex-col gap-stack-lg h-max sticky top-[100px]">
<h2 class="font-headline-md text-headline-md uppercase border-b-border-width border-on-background pb-2">Filter Arsenal</h2>
<!-- Category: Search Query -->
<div class="flex flex-col gap-stack-sm">
<h3 class="font-button text-button uppercase">Search</h3>
<input class="w-full border-border-width border-on-background bg-surface p-2 font-button focus:outline-none focus:bg-secondary-container transition-colors" name="search" value="{{ request('search') }}" placeholder="PRODUCT NAME" type="text"/>
</div>
<!-- Category: Price Range -->
<div class="flex flex-col gap-stack-sm">
<h3 class="font-button text-button uppercase">Price Range</h3>
<div class="flex items-center justify-between gap-2">
<input class="w-full border-border-width border-on-background bg-surface p-2 font-button text-center focus:outline-none focus:bg-secondary-container transition-colors" name="min_price" value="{{ request('min_price') }}" placeholder="MIN" type="number"/>
<span class="font-bold">-</span>
<input class="w-full border-border-width border-on-background bg-surface p-2 font-button text-center focus:outline-none focus:bg-secondary-container transition-colors" name="max_price" value="{{ request('max_price') }}" placeholder="MAX" type="number"/>
</div>
</div>
<!-- Category Filter -->
<div class="flex flex-col gap-stack-sm">
    <h3 class="font-button text-button uppercase border-b-4 border-on-background pb-1 mb-2">Category</h3>
    @if(isset($categories) && count($categories) > 0)
        @foreach($categories as $cat)
            @php
                $selectedCats = (array) request('category', []);
                $isChecked = in_array($cat->id, $selectedCats) || in_array($cat->slug, $selectedCats);
            @endphp
            <label class="flex items-center gap-3 cursor-pointer group">
                <input type="checkbox" name="category[]" value="{{ $cat->id }}" {{ $isChecked ? 'checked' : '' }} onchange="this.form.submit()" />
                <span class="font-label-bold text-label-bold uppercase group-hover:text-primary transition-colors">{{ $cat->name }}</span>
            </label>
        @endforeach
    @else
        <p class="text-xs uppercase text-gray-500">All Arsenal Hardware</p>
    @endif
</div>
<button type="submit" class="w-full bg-primary-fixed border-border-width border-on-background text-on-background py-3 font-button text-button uppercase brutal-shadow brutal-shadow-active transition-all mt-2 cursor-pointer">
    APPLY FILTERS
</button>
<a href="{{ route('shop') }}" class="w-full text-center bg-surface border-border-width border-on-background text-on-background py-2 font-button text-xs uppercase hover:bg-surface-container transition-all">
    CLEAR FILTERS
</a>
<!-- Category: Rating -->
<div class="flex flex-col gap-stack-sm">
<h3 class="font-button text-button uppercase border-b-4 border-on-background pb-1 mb-2">Rating</h3>
<label class="flex items-center gap-3 cursor-pointer group">
<input type="checkbox"/>
<div class="flex text-primary">
<span class="material-symbols-outlined" data-icon="star">star</span>
<span class="material-symbols-outlined" data-icon="star">star</span>
<span class="material-symbols-outlined" data-icon="star">star</span>
<span class="material-symbols-outlined" data-icon="star">star</span>
<span class="material-symbols-outlined" data-icon="star">star</span>
</div>
</label>
<label class="flex items-center gap-3 cursor-pointer group">
<input type="checkbox"/>
<div class="flex text-primary">
<span class="material-symbols-outlined" data-icon="star">star</span>
<span class="material-symbols-outlined" data-icon="star">star</span>
<span class="material-symbols-outlined" data-icon="star">star</span>
<span class="material-symbols-outlined" data-icon="star">star</span>
<span class="material-symbols-outlined text-outline" data-icon="star">star</span>
</div>
</label>
</div>
<!-- Category: Availability -->
<div class="flex flex-col gap-stack-sm">
<h3 class="font-button text-button uppercase border-b-4 border-on-background pb-1 mb-2">Availability</h3>
<label class="flex items-center gap-3 cursor-pointer group">
<input checked="" type="checkbox"/>
<span class="font-label-bold text-label-bold uppercase group-hover:text-primary transition-colors">In Stock Ready</span>
</label>
</div>
<button type="submit" class="w-full bg-on-background text-on-primary border-border-width border-on-background font-button text-button py-3 uppercase shadow-[6px_6px_0px_0px_#eaea00] hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#eaea00] active:translate-x-2 active:translate-y-2 active:shadow-none transition-all mt-4">
                    Apply Filters
                </button>
</form>
</aside>
<!-- Product Grid Area -->
<section class="md:col-span-9 lg:col-span-9 flex flex-col gap-stack-lg">
<!-- Top Controls -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-surface p-4 border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000]">
<div class="font-headline-md text-headline-md uppercase">
                    Displaying {{ $products->total() }} Items
                </div>
<div class="flex items-center gap-2">
<span class="font-label-bold text-label-bold uppercase">Sort By:</span>
<div class="relative">
<form action="{{ route('shop') }}" method="GET" id="sort-form">
@if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
@if(request('min_price')) <input type="hidden" name="min_price" value="{{ request('min_price') }}"> @endif
@if(request('max_price')) <input type="hidden" name="max_price" value="{{ request('max_price') }}"> @endif
<select name="sort" onchange="document.getElementById('sort-form').submit()" class="appearance-none border-border-width border-on-background bg-primary-container text-on-background font-button text-button py-2 pl-4 pr-10 uppercase cursor-pointer focus:outline-none focus:ring-4 focus:ring-secondary-container">
<option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
<option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
<option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
</select>
<span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none" data-icon="arrow_drop_down">arrow_drop_down</span>
</form>
</div>
</div>
</div>
<!-- Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-gutter">
    @forelse($products as $product)
        <article class="bg-surface border-border-width border-on-background flex flex-col shadow-[6px_6px_0px_0px_#000000] hover:-translate-y-1 transition-transform group">
            @php
                $hardwareImages = [
                    'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1526738549149-8e07eca6c147?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=400&q=80',
                ];
                $fallbackImg = $hardwareImages[$product->id % count($hardwareImages)];
                $imgSrc = $product->image;
                if (empty($imgSrc) || str_contains($imgSrc, 'via.placeholder.com')) {
                    $imgSrc = $fallbackImg;
                } elseif (!str_starts_with($imgSrc, 'http://') && !str_starts_with($imgSrc, 'https://') && !str_starts_with($imgSrc, '/')) {
                    $imgSrc = asset($imgSrc);
                }
            @endphp
            <a href="{{ route('product.show', $product->slug) }}" class="relative border-b-border-width border-on-background overflow-hidden h-64 bg-surface-container flex items-center justify-center block">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                     onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                     src="{{ $imgSrc }}" alt="{{ $product->name }}"/>
            </a>
            <div class="p-stack-md flex flex-col flex-grow gap-stack-sm">
                <a href="{{ route('product.show', $product->slug) }}">
                    <h3 class="font-headline-md text-headline-md leading-tight line-clamp-2 uppercase hover:text-primary transition-colors">{{ $product->name }}</h3>
                </a>
                <p class="font-body-md text-body-md text-on-surface-variant flex-grow">{{ Str::limit($product->description, 60) }}</p>
                <div class="flex justify-between items-end mt-4">
                    <div class="bg-tertiary text-on-tertiary border-2 border-on-background px-3 py-1 font-display-lg text-headline-md">
                        ${{ number_format($product->price, 2) }}
                    </div>
                </div>
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-full mt-4">
                    @csrf
                    <button type="submit" class="w-full bg-primary-container text-on-background border-border-width border-on-background font-button text-button py-3 uppercase shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] active:translate-x-2 active:translate-y-2 active:shadow-none transition-all flex justify-center items-center gap-2">
                        Add To Cart <span class="material-symbols-outlined" data-icon="add_shopping_cart">add_shopping_cart</span>
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div class="col-span-full py-12 text-center font-headline-md text-headline-md uppercase bg-surface-container-low border-2 border-dashed border-on-background">
            No products found matching your criteria.
        </div>
    @endforelse
</div>
<!-- Pagination -->
<div class="flex justify-center mt-stack-lg gap-2">
    @if ($products->onFirstPage())
        <button disabled class="w-12 h-12 bg-surface-container-low border-border-width border-on-background opacity-50 flex items-center justify-center">
            <span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
        </button>
    @else
        <a href="{{ $products->previousPageUrl() }}" class="w-12 h-12 bg-surface border-border-width border-on-background font-button flex items-center justify-center shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] active:shadow-none active:translate-x-2 active:translate-y-2 transition-all">
            <span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
        </a>
    @endif

    <div class="w-12 h-12 bg-primary-container text-on-background border-border-width border-on-background font-button flex items-center justify-center shadow-[4px_4px_0px_0px_#000000]">
        {{ $products->currentPage() }}
    </div>

    @if ($products->hasMorePages())
        <a href="{{ $products->nextPageUrl() }}" class="w-12 h-12 bg-surface border-border-width border-on-background font-button flex items-center justify-center shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] active:shadow-none active:translate-x-2 active:translate-y-2 transition-all">
            <span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
        </a>
    @else
        <button disabled class="w-12 h-12 bg-surface-container-low border-border-width border-on-background opacity-50 flex items-center justify-center">
            <span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
        </button>
    @endif
</div>
</section>
</div>
@endsection
