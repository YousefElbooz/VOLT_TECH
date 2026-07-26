@extends('layouts.app')

@section('title', 'Product Reviews & Moderation - VOLT_TECH Admin')

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    <!-- Sidebar Navigation -->
    @include('partials.staff_sidebar')

    <!-- Main Content Panel -->
    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <header class="mb-8 border-b-border-width border-on-background pb-4 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Product Reviews & Moderation</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">CUSTOMER FEEDBACK SURVEILLANCE & PRODUCT VISIBILITY CONTROL</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="font-label-bold text-xs uppercase bg-error text-white px-4 py-2 border-2 border-black shadow-[4px_4px_0px_0px_#000000]">
                    LOW RATINGS (1-3★): {{ $badCount }}
                </div>
                <div class="font-label-bold text-xs uppercase bg-primary-fixed text-on-background px-4 py-2 border-2 border-black shadow-[4px_4px_0px_0px_#000000]">
                    AVG CATALOG RATING: {{ number_format($avgGlobalRating, 1) }} / 5.0
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-border-width border-on-background mb-6 brutal-shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Customer Reviews Data Table -->
        <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-x-auto">
            <div class="p-4 bg-inverse-on-surface border-b-border-width border-on-background flex justify-between items-center">
                <h3 class="font-headline-md uppercase">Customer Reviews (Lowest Ratings First)</h3>
                <span class="text-xs uppercase font-bold text-on-surface-variant">CONTACT CUSTOMERS DIRECTLY OR HIDE FLAGGED PRODUCTS</span>
            </div>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-border-width border-on-background bg-surface-variant">
                        <th class="p-4 font-label-bold uppercase">Customer Info</th>
                        <th class="p-4 font-label-bold uppercase">Target Product</th>
                        <th class="p-4 font-label-bold uppercase">Rating & Comment</th>
                        <th class="p-4 font-label-bold uppercase">Date</th>
                        <th class="p-4 font-label-bold uppercase">Actions & Product Controls</th>
                    </tr>
                </thead>
                <tbody class="font-body-md">
                    @forelse($reviews as $rev)
                        @php
                            $prod = $rev->product;
                            $usr = $rev->user;
                            $isBad = $rev->rating <= 3;
                            $hardwareImages = [
                                'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=200&q=80',
                                'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&w=200&q=80',
                                'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=200&q=80',
                            ];
                            $fallbackImg = $hardwareImages[($prod?->id ?? 1) % count($hardwareImages)];
                            $imgSrc = $prod?->image;
                            if (empty($imgSrc) || str_contains($imgSrc, 'via.placeholder.com')) {
                                $imgSrc = $fallbackImg;
                            } elseif (!str_starts_with($imgSrc, 'http://') && !str_starts_with($imgSrc, 'https://') && !str_starts_with($imgSrc, '/')) {
                                $imgSrc = asset($imgSrc);
                            }
                        @endphp
                        <tr class="border-b-border-width border-on-background hover:bg-surface-container-low transition-colors {{ $isBad ? 'bg-error-container/20 border-l-8 border-l-error' : '' }}">
                            <!-- Customer Info -->
                            <td class="p-4">
                                <span class="block font-bold uppercase text-sm">
                                    {{ $usr ? ($usr->first_name ? $usr->first_name . ' ' . $usr->last_name : $usr->email) : 'VERIFIED BUYER' }}
                                </span>
                                <a href="mailto:{{ $usr?->email ?? '' }}" class="text-xs text-primary underline block uppercase font-mono mt-0.5 hover:text-black">
                                    {{ $usr?->email ?? 'N/A' }}
                                </a>
                                @if($usr?->phone)
                                    <a href="tel:{{ $usr->phone }}" class="text-[10px] text-on-surface-variant font-mono block uppercase">
                                        TEL: {{ $usr->phone }}
                                    </a>
                                @endif
                            </td>

                            <!-- Target Product Info -->
                            <td class="p-4">
                                @if($prod)
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $imgSrc }}" onerror="this.onerror=null; this.src='{{ $fallbackImg }}';" class="w-12 h-12 object-cover border-2 border-black shrink-0" />
                                        <div>
                                            <a href="{{ route('product.show', $prod->slug) }}" target="_blank" class="block font-bold uppercase text-xs hover:underline">
                                                {{ $prod->name }}
                                            </a>
                                            <span class="inline-block mt-1 text-[10px] font-bold uppercase px-2 py-0.5 border border-black {{ $prod->is_active ? 'bg-secondary-container text-on-secondary-container' : 'bg-error text-white' }}">
                                                {{ $prod->is_active ? 'VISIBLE (ACTIVE)' : 'HIDDEN (INACTIVE)' }}
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-xs text-on-surface-variant uppercase font-bold">DELETED PRODUCT</span>
                                @endif
                            </td>

                            <!-- Rating & Comment -->
                            <td class="p-4">
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="text-amber-500 font-bold text-sm">
                                        @for($s = 1; $s <= 5; $s++)
                                            <span>{{ $s <= $rev->rating ? '★' : '☆' }}</span>
                                        @endfor
                                    </div>
                                    <span class="font-bold text-xs uppercase font-mono">({{ $rev->rating }}/5)</span>
                                </div>
                                <p class="text-xs text-on-background font-body-md bg-surface-container-lowest p-2 border border-black max-w-md">
                                    "{{ $rev->review }}"
                                </p>
                            </td>

                            <!-- Date -->
                            <td class="p-4 text-xs font-mono uppercase">
                                {{ $rev->created_at->format('Y-m-d H:i') }}
                                <span class="block text-[10px] text-on-surface-variant">{{ $rev->created_at->diffForHumans() }}</span>
                            </td>

                            <!-- Actions -->
                            <td class="p-4">
                                <div class="flex flex-col gap-2">
                                    @if($prod)
                                        <!-- Hide / Show Product Button -->
                                        <form action="{{ route('staff.moderator.products.toggle-status', $prod->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full {{ $prod->is_active ? 'bg-error text-white' : 'bg-secondary-fixed text-on-background' }} border-2 border-black px-3 py-1 font-button text-[10px] uppercase hover:bg-black hover:text-white transition-colors cursor-pointer font-bold flex items-center justify-center gap-1">
                                                <span class="material-symbols-outlined text-xs">{{ $prod->is_active ? 'visibility_off' : 'visibility' }}</span>
                                                {{ $prod->is_active ? 'HIDE PRODUCT' : 'SHOW PRODUCT' }}
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Delete Review Button -->
                                    <form action="{{ route('reviews.delete', $rev->id) }}" method="POST" onsubmit="return confirm('ARE YOU SURE YOU WANT TO DELETE THIS COMMENT?');">
                                        @csrf
                                        <button type="submit" class="w-full bg-surface border-2 border-black px-3 py-1 font-button text-[10px] uppercase hover:bg-black hover:text-white transition-colors cursor-pointer font-bold flex items-center justify-center gap-1">
                                            <span class="material-symbols-outlined text-xs">delete</span>
                                            DELETE COMMENT
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center uppercase font-headline-md text-on-surface-variant">
                                NO CUSTOMER REVIEWS RECORDED YET.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $reviews->links() }}
        </div>
    </main>
</div>
@endsection
