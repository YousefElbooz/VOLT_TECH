@extends('layouts.app')

@section('title', 'VOLT_TECH - ' . $product->name)

@section('content')
<!-- Main Product Canvas -->
<div class="flex-grow w-full max-w-[1440px] mx-auto px-grid-margin py-stack-lg flex flex-col gap-stack-lg">
<!-- Product Hero Section -->
<section class="grid grid-cols-1 md:grid-cols-12 gap-grid-margin">
<!-- Product Image Panel -->
<div class="md:col-span-7 bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-gutter flex items-center justify-center relative group overflow-hidden">
<!-- Decorative Badge -->
<div class="absolute top-4 left-4 bg-primary-fixed border-border-width border-on-background px-3 py-1 font-button text-button uppercase z-10 shadow-[4px_4px_0px_0px_#000000]">
                    New Release
                </div>
@php
    $hardwareImages = [
        'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1526738549149-8e07eca6c147?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=800&q=80',
    ];
    $fallbackImg = $hardwareImages[$product->id % count($hardwareImages)];
    $imgSrc = $product->image;
    if (empty($imgSrc) || str_contains($imgSrc, 'via.placeholder.com')) {
        $imgSrc = $fallbackImg;
    } elseif (!str_starts_with($imgSrc, 'http://') && !str_starts_with($imgSrc, 'https://') && !str_starts_with($imgSrc, '/')) {
        $imgSrc = asset($imgSrc);
    }
@endphp
<img class="w-full h-auto object-cover max-h-[600px] border-border-width border-on-background transition-transform duration-300 group-hover:scale-105" 
     onerror="this.onerror=null; this.src='{{ $fallbackImg }}';" 
     alt="{{ $product->name }}" 
     src="{{ $imgSrc }}"/>
</div>
<!-- Product Info Panel -->
<div class="md:col-span-5 flex flex-col justify-start gap-stack-md">
<!-- Title & Branding -->
<div class="flex flex-col gap-stack-sm border-b-border-width border-on-background pb-stack-sm">
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-on-background uppercase tracking-tight leading-none">
                        {{ $product->name }}
                    </h1>
<div class="flex items-center gap-2">
<div class="flex gap-1 text-on-background">
<span class="material-symbols-outlined font-bold" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined font-bold" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined font-bold" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined font-bold" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined font-bold" style="font-variation-settings: 'FILL' 1;">star_half</span>
</div>
<span class="font-label-bold text-label-bold uppercase mt-1">(428 Reviews)</span>
</div>
</div>
<!-- Price Block -->
<div class="bg-tertiary border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] w-max px-6 py-3 my-stack-sm transform -rotate-2 hover:rotate-0 transition-transform">
<span class="font-display-lg text-headline-lg md:text-display-lg text-on-tertiary">
                        ${{ number_format($product->price, 2) }}
                    </span>
</div>

<div class="font-body-md text-body-md text-on-surface-variant my-2">
    {{ $product->description }}
</div>

<!-- Technical Specs Table (Brutalist style) -->
<div class="border-border-width border-on-background bg-surface mt-stack-sm">
<div class="bg-on-background text-on-primary font-headline-md text-headline-md uppercase p-3 border-b-border-width border-on-background">
                        Tech Specs
                    </div>
<div class="flex flex-col">
<div class="flex border-b-border-width border-on-background last:border-b-0">
<div class="w-1/3 bg-surface-container-high p-3 border-r-border-width border-on-background font-label-bold text-label-bold uppercase flex items-center">
                                Frequency
                            </div>
<div class="w-2/3 p-3 font-body-md text-body-md flex items-center">
                                20Hz - 20,000Hz
                            </div>
</div>
<div class="flex border-b-border-width border-on-background last:border-b-0">
<div class="w-1/3 bg-surface-container-high p-3 border-r-border-width border-on-background font-label-bold text-label-bold uppercase flex items-center">
                                Battery
                            </div>
<div class="w-2/3 p-3 font-body-md text-body-md flex items-center">
                                48 Hours Continuous
                            </div>
</div>
<div class="flex last:border-b-0">
<div class="w-1/3 bg-surface-container-high p-3 border-r-border-width border-on-background font-label-bold text-label-bold uppercase flex items-center">
                                Connect
                            </div>
<div class="w-2/3 p-3 font-body-md text-body-md flex items-center">
                                2.4GHz Wireless &amp; BT 5.2
                            </div>
</div>
</div>
</div>
<!-- Action Buttons -->
<form action="{{ route('cart.add', $product->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter mt-auto pt-stack-md">
    @csrf
<button type="submit" class="bg-primary-fixed border-border-width border-on-background text-on-primary-fixed font-button text-button uppercase py-4 px-6 shadow-[6px_6px_0px_0px_#000000] hover:shadow-[8px_8px_0px_0px_#000000] hover:-translate-y-1 transition-all brutalist-button-active flex items-center justify-center gap-2">
<span class="material-symbols-outlined">shopping_cart</span>
                        Add to Cart
                    </button>
<button type="submit" class="bg-secondary-container border-border-width border-on-background text-on-secondary-fixed font-button text-button uppercase py-4 px-6 shadow-[6px_6px_0px_0px_#000000] hover:shadow-[8px_8px_0px_0px_#000000] hover:-translate-y-1 transition-all brutalist-button-active flex items-center justify-center gap-2">
<span class="material-symbols-outlined">bolt</span>
                        Buy Now
                    </button>
</form>
</div>
</section>
<!-- Structural Divider -->
<hr class="border-t-border-width border-on-background my-stack-lg"/>
<!-- Related Products Section -->
<section class="flex flex-col gap-stack-md">
<div class="flex justify-between items-end border-b-border-width border-on-background pb-2">
<h2 class="font-headline-lg text-headline-lg text-on-background uppercase">Related Gear</h2>
<a class="font-button text-button text-primary uppercase hover:underline decoration-4 underline-offset-4 mb-1 flex items-center gap-1" href="{{ route('shop') }}">
                    View All <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-gutter">
@php
    $hardwareImages = [
        'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1526738549149-8e07eca6c147?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=400&q=80',
    ];
@endphp
@foreach($relatedProducts as $related)
    @php
        $fallbackImg = $hardwareImages[$related->id % count($hardwareImages)];
        $imgSrc = $related->image;
        if (empty($imgSrc) || str_contains($imgSrc, 'via.placeholder.com')) {
            $imgSrc = $fallbackImg;
        } elseif (!str_starts_with($imgSrc, 'http://') && !str_starts_with($imgSrc, 'https://') && !str_starts_with($imgSrc, '/')) {
            $imgSrc = asset($imgSrc);
        }
        $catName = $related->categories->first()?->name ?? 'Gear';
    @endphp
<!-- Product Card -->
<a href="{{ route('product.show', $related->slug) }}" class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] flex flex-col hover:-translate-y-2 hover:shadow-[10px_10px_0px_0px_#000000] transition-all cursor-pointer">
<div class="h-48 border-b-border-width border-on-background relative overflow-hidden bg-surface-container-low">
<img class="w-full h-full object-cover p-2" onerror="this.onerror=null; this.src='{{ $fallbackImg }}';" alt="{{ $related->name }}" src="{{ $imgSrc }}"/>
</div>
<div class="p-4 flex flex-col gap-2 flex-grow">
<h3 class="font-headline-md text-[20px] leading-tight text-on-background uppercase">{{ $related->name }}</h3>
<div class="mt-auto flex justify-between items-center">
<span class="font-label-bold text-xs uppercase bg-surface-container-highest px-2 py-1 border-2 border-on-background">{{ $catName }}</span>
<span class="font-button text-button bg-tertiary-fixed-dim border-2 border-on-background px-2 py-1">${{ number_format($related->price, 2) }}</span>
</div>
</div>
</a>
@endforeach
</div>
</section>

<!-- Structural Divider -->
<hr class="border-t-border-width border-on-background my-stack-lg"/>

<!-- Reviews & Ratings Section -->
<section class="flex flex-col gap-stack-md" id="customer-reviews">
    <div class="flex justify-between items-end border-b-border-width border-on-background pb-2">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-on-background uppercase">Customer Reviews & Ratings</h2>
            @php
                $avgRating = $product->reviews->avg('rating') ?? 5.0;
                $reviewCount = count($product->reviews);
            @endphp
            <div class="flex items-center gap-2 mt-1">
                <div class="flex text-amber-500 text-lg">
                    @for($i = 1; $i <= 5; $i++)
                        <span>{{ $i <= round($avgRating) ? '★' : '☆' }}</span>
                    @endfor
                </div>
                <span class="font-bold text-sm uppercase text-on-background font-mono">{{ number_format($avgRating, 1) }} / 5.0 ({{ $reviewCount }} {{ Str::plural('Review', $reviewCount) }})</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000]">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('review'))
        <div class="bg-error text-on-error p-4 font-button uppercase border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000]">
            {{ $errors->first('review') }}
        </div>
    @endif

    <!-- Submit Review Form (Auth Users Only) -->
    @auth
        <div class="bg-surface border-4 border-on-background p-6 shadow-[6px_6px_0px_0px_#000000]">
            <h3 class="font-headline-md uppercase text-on-background mb-4">Post a Product Review</h3>
            <form action="{{ route('reviews.store', $product->id) }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Star Rating *</label>
                    <select name="rating" required class="w-48 bg-surface-container-lowest border-2 border-black p-2 font-bold uppercase focus:outline-none">
                        <option value="5">★★★★★ (5 Stars - Excellent)</option>
                        <option value="4">★★★★☆ (4 Stars - Good)</option>
                        <option value="3">★★★☆☆ (3 Stars - Average)</option>
                        <option value="2">★★☆☆☆ (2 Stars - Poor)</option>
                        <option value="1">★☆☆☆☆ (1 Star - Terrible)</option>
                    </select>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Your Feedback Comment *</label>
                    <textarea name="review" rows="3" required placeholder="SHARE YOUR EXPERIENCE WITH THIS HARDWARE UNIT..." class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container"></textarea>
                </div>
                <button type="submit" class="w-max bg-primary-fixed border-4 border-black text-on-background px-6 py-3 font-button uppercase shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all font-bold cursor-pointer flex items-center gap-2">
                    <span class="material-symbols-outlined">rate_review</span>
                    SUBMIT REVIEW
                </button>
            </form>
        </div>
    @else
        <div class="bg-surface-variant border-2 border-black p-4 text-center font-button uppercase shadow-[4px_4px_0px_0px_#000000]">
            PLEASE <a href="{{ route('login') }}" class="underline font-bold text-primary">LOGIN TO YOUR VOLT ACCOUNT</a> TO LEAVE A RATING & REVIEW.
        </div>
    @endauth

    <!-- Existing Reviews List -->
    <div class="flex flex-col gap-4 mt-4">
        @forelse($product->reviews as $rev)
            <div class="bg-surface border-4 border-black p-6 shadow-[6px_6px_0px_0px_#000000] flex flex-col gap-3 relative" id="review-card-{{ $rev->id }}">
                <div class="flex justify-between items-start border-b-2 border-black pb-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-primary-fixed border-2 border-black flex items-center justify-center font-bold uppercase text-on-background shadow-[2px_2px_0px_0px_#000000]">
                            {{ strtoupper(substr($rev->user?->first_name ?? $rev->user?->email ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <span class="block font-bold uppercase text-sm text-on-background">
                                {{ $rev->user ? ($rev->user->first_name ? $rev->user->first_name . ' ' . $rev->user->last_name : $rev->user->email) : 'VERIFIED BUYER' }}
                            </span>
                            <span class="text-[10px] text-on-surface-variant font-mono uppercase">{{ $rev->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <!-- Star Rating Pills -->
                    <div class="flex items-center gap-2">
                        <div class="text-amber-500 font-bold text-sm">
                            @for($s = 1; $s <= 5; $s++)
                                <span>{{ $s <= $rev->rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>

                        <!-- Action Buttons (Edit / Delete) -->
                        <div class="flex items-center gap-2 ml-4">
                            <!-- Edit Button (Author only) -->
                            @if(auth()->check() && auth()->id() === $rev->user_id)
                                <button type="button" onclick="toggleEditReview({{ $rev->id }})" class="bg-secondary-fixed border-2 border-black px-2 py-0.5 text-[10px] font-bold uppercase hover:bg-black hover:text-white transition-colors cursor-pointer flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[12px]">edit</span> EDIT
                                </button>
                            @endif

                            <!-- Delete Button (Author OR Admin can delete any comment!) -->
                            @if(auth()->check() && (auth()->id() === $rev->user_id || auth()->user()->isAdmin() || auth()->user()->hasRole('admin')))
                                <form action="{{ route('reviews.delete', $rev->id) }}" method="POST" onsubmit="return confirm('ARE YOU SURE YOU WANT TO DELETE THIS COMMENT?');" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-error text-on-error border-2 border-black px-2 py-0.5 text-[10px] font-bold uppercase hover:bg-black transition-colors cursor-pointer flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[12px]">delete</span> DELETE
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Review Content Text -->
                <p id="review-text-{{ $rev->id }}" class="font-body-md text-sm text-on-background mt-1">
                    {{ $rev->review }}
                </p>

                <!-- Edit Review Form (Hidden by default) -->
                @if(auth()->check() && auth()->id() === $rev->user_id)
                    <form id="edit-review-form-{{ $rev->id }}" action="{{ route('reviews.update', $rev->id) }}" method="POST" class="hidden flex-col gap-3 mt-2 bg-surface-container-low p-4 border-2 border-black">
                        @csrf
                        <div class="flex flex-col gap-1">
                            <label class="font-label-bold uppercase text-[10px]">Update Star Rating</label>
                            <select name="rating" class="w-40 bg-surface-container-lowest border-2 border-black p-1 text-xs font-bold focus:outline-none">
                                <option value="5" {{ $rev->rating == 5 ? 'selected' : '' }}>★★★★★ (5 Stars)</option>
                                <option value="4" {{ $rev->rating == 4 ? 'selected' : '' }}>★★★★☆ (4 Stars)</option>
                                <option value="3" {{ $rev->rating == 3 ? 'selected' : '' }}>★★★☆☆ (3 Stars)</option>
                                <option value="2" {{ $rev->rating == 2 ? 'selected' : '' }}>★★☆☆☆ (2 Stars)</option>
                                <option value="1" {{ $rev->rating == 1 ? 'selected' : '' }}>★☆☆☆☆ (1 Star)</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-label-bold uppercase text-[10px]">Edit Comment</label>
                            <textarea name="review" rows="2" required class="w-full bg-surface-container-lowest border-2 border-black p-2 text-xs focus:outline-none focus:bg-primary-container">{{ $rev->review }}</textarea>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-primary-fixed border-2 border-black px-4 py-1 font-button text-xs uppercase hover:bg-black hover:text-white transition-colors cursor-pointer font-bold">
                                SAVE EDITS
                            </button>
                            <button type="button" onclick="toggleEditReview({{ $rev->id }})" class="bg-surface border-2 border-black px-4 py-1 font-button text-xs uppercase hover:bg-black hover:text-white transition-colors cursor-pointer font-bold">
                                CANCEL
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-surface border-2 border-black p-8 text-center uppercase font-headline-md text-on-surface-variant">
                NO REVIEWS YET FOR THIS HARDWARE UNIT. BE THE FIRST TO WRITE A COMMENT!
            </div>
        @endforelse
    </div>
</section>

@push('scripts')
<script>
    function toggleEditReview(reviewId) {
        const form = document.getElementById('edit-review-form-' + reviewId);
        const text = document.getElementById('review-text-' + reviewId);
        if (form) {
            if (form.classList.contains('hidden')) {
                form.classList.remove('hidden');
                form.classList.add('flex');
                if (text) text.classList.add('hidden');
            } else {
                form.classList.add('hidden');
                form.classList.remove('flex');
                if (text) text.classList.remove('hidden');
            }
        }
    }
</script>
@endpush
</div>
@endsection
