@extends('layouts.app')

@section('title', 'Moderator Dashboard')

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 1, 'wght' 700;
    }
</style>
@endpush

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    @include('partials.staff_sidebar')

    <!-- Main Panel -->
    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <header class="mb-8 border-b-border-width border-on-background pb-4 flex justify-between items-end">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Moderation Hub</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">LOGGED IN AS: {{ auth()->user()->email }} (MODERATOR)</p>
            </div>
            <div class="font-label-bold text-label-bold bg-tertiary text-on-tertiary px-4 py-2 border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000]">
                MODERATION DATA
            </div>
        </header>

        <!-- Grid Layout -->
        <div class="grid grid-cols-12 gap-gutter mb-8">
            <!-- Metric Card 1: Total Products -->
            <div class="col-span-12 md:col-span-4 bg-primary-fixed border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer" onclick="window.location.href='{{ route('staff.moderator.products') }}'">
                <div class="flex justify-between items-start">
                    <h3 class="font-headline-sm text-headline-sm text-on-primary-fixed uppercase tracking-wide">Total Products</h3>
                    <span class="material-symbols-outlined text-3xl text-on-primary-fixed">inventory_2</span>
                </div>
                <div>
                    <p class="font-display-md text-display-md text-on-primary-fixed leading-none mt-2">{{ $totalProducts }}</p>
                </div>
            </div>

            <!-- Metric Card 2: Hidden Products -->
            <div class="col-span-12 md:col-span-4 bg-secondary-fixed border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer">
                <div class="flex justify-between items-start">
                    <h3 class="font-headline-sm text-headline-sm text-on-secondary-fixed uppercase tracking-wide">Hidden Products</h3>
                    <span class="material-symbols-outlined text-3xl text-on-secondary-fixed">visibility_off</span>
                </div>
                <div>
                    <p class="font-display-md text-display-md text-on-secondary-fixed leading-none mt-2">{{ $hiddenProducts }}</p>
                </div>
            </div>

            <!-- Metric Card 3: Bad Reviews -->
            <div class="col-span-12 md:col-span-4 bg-error text-on-error border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer" onclick="window.location.href='{{ route('staff.moderator.reviews') }}'">
                <div class="flex justify-between items-start">
                    <h3 class="font-headline-sm text-headline-sm text-on-error uppercase tracking-wide">Bad Reviews (≤3★)</h3>
                    <span class="material-symbols-outlined text-3xl text-on-error">star_half</span>
                </div>
                <div>
                    <p class="font-display-md text-display-md text-on-error leading-none mt-2">{{ $badReviewsCount }}</p>
                </div>
            </div>
        </div>

        <section class="mt-8">
            <h2 class="font-headline-md text-headline-md text-on-background uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-3xl">rate_review</span>
                Recent Reviews
            </h2>
            <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-secondary-fixed text-on-secondary-fixed border-b-border-width border-on-background">
                                <th class="p-4 font-label-bold text-label-bold uppercase">Date</th>
                                <th class="p-4 font-label-bold text-label-bold uppercase">Customer</th>
                                <th class="p-4 font-label-bold text-label-bold uppercase">Product</th>
                                <th class="p-4 font-label-bold text-label-bold uppercase text-center">Rating</th>
                                <th class="p-4 font-label-bold text-label-bold uppercase w-1/2">Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentReviews as $review)
                                <tr class="border-b-border-width border-on-background hover:bg-surface-variant transition-colors group {{ $review->rating <= 3 ? 'bg-errorContainer text-on-errorContainer' : '' }}">
                                    <td class="p-4 font-body-sm text-body-sm">{{ $review->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="p-4 font-body-md text-body-md font-bold">{{ $review->user->name ?? 'Deleted User' }}</td>
                                    <td class="p-4 font-body-sm text-body-sm">{{ $review->product->name ?? 'Deleted Product' }}</td>
                                    <td class="p-4 font-body-md text-body-md text-center">
                                        <div class="flex items-center justify-center text-primary-fixed">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="material-symbols-outlined {{ $i <= $review->rating ? 'text-primary-fixed' : 'text-outline' }}" style="font-size: 16px;">
                                                    star
                                                </span>
                                            @endfor
                                        </div>
                                    </td>
                                    <td class="p-4 font-body-sm text-body-sm italic">"{{ Str::limit($review->review, 60) }}"</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-on-surface-variant font-label-lg uppercase tracking-wider">No reviews found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <a href="{{ route('staff.moderator.reviews') }}" class="inline-flex items-center gap-2 p-2 px-4 bg-primary text-on-primary border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] font-button text-button uppercase hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all">
                    View All Reviews <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </section>
    </main>
</div>
@endsection
