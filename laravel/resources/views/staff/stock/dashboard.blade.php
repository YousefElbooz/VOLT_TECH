@extends('layouts.app')

@section('title', 'Stock Inventory - VOLT_TECH')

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

    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <header class="mb-8 border-b-border-width border-on-background pb-4 flex justify-between items-end">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Stock Management</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">LOGGED IN AS: {{ auth()->user()->email }} (STOCK MANAGER)</p>
            </div>
        </header>

        <!-- Grid Layout -->
        <div class="grid grid-cols-12 gap-gutter mb-8">
            <!-- Metric Card 1: Total Products -->
            <div class="col-span-12 md:col-span-4 bg-primary-fixed border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer">
                <div class="flex justify-between items-start">
                    <h3 class="font-headline-sm text-headline-sm text-on-primary-fixed uppercase tracking-wide">Total SKUs</h3>
                    <span class="material-symbols-outlined text-3xl text-on-primary-fixed">inventory_2</span>
                </div>
                <div>
                    <p class="font-display-md text-display-md text-on-primary-fixed leading-none mt-2">{{ count($products) }}</p>
                </div>
            </div>

            <!-- Metric Card 2: Low Stock Products -->
            <div class="col-span-12 md:col-span-4 bg-tertiary-fixed border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer">
                <div class="flex justify-between items-start">
                    <h3 class="font-headline-sm text-headline-sm text-on-tertiary-fixed uppercase tracking-wide">Low Stock (<10)</h3>
                    <span class="material-symbols-outlined text-3xl text-on-tertiary-fixed">warning</span>
                </div>
                <div>
                    <p class="font-display-md text-display-md text-on-tertiary-fixed leading-none mt-2">{{ $lowStockCount ?? 0 }}</p>
                </div>
            </div>

            <!-- Metric Card 3: Out of Stock -->
            <div class="col-span-12 md:col-span-4 bg-error text-on-error border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer">
                <div class="flex justify-between items-start">
                    <h3 class="font-headline-sm text-headline-sm text-on-error uppercase tracking-wide">Out of Stock</h3>
                    <span class="material-symbols-outlined text-3xl text-on-error">error</span>
                </div>
                <div>
                    <p class="font-display-md text-display-md text-on-error leading-none mt-2">{{ $outOfStockCount ?? 0 }}</p>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-border-width border-on-background mb-6 shadow-[2px_2px_0px_0px_#000000]">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-border-width border-on-background bg-surface-variant">
                        <th class="p-4 font-label-bold uppercase">Image</th>
                        <th class="p-4 font-label-bold uppercase">Product Name</th>
                        <th class="p-4 font-label-bold uppercase">Price</th>
                        <th class="p-4 font-label-bold uppercase">Stock Count (Asc)</th>
                        <th class="p-4 font-label-bold uppercase">Stock Alert Status</th>
                        <th class="p-4 font-label-bold uppercase">Quick Replenish</th>
                    </tr>
                </thead>
                <tbody class="font-body-md">
                    @php
                        $hardwareImages = [
                            'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=200&q=80',
                            'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&w=200&q=80',
                            'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=200&q=80',
                            'https://images.unsplash.com/photo-1526738549149-8e07eca6c147?auto=format&fit=crop&w=200&q=80',
                            'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=200&q=80',
                            'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=200&q=80',
                        ];
                    @endphp

                    @foreach($products as $product)
                        @php
                            $imgSrc = $product->image;
                            $isValidUrl = filter_var($imgSrc, FILTER_VALIDATE_URL) && !str_contains($imgSrc, 'via.placeholder.com');
                            $isLocalPath = str_starts_with($imgSrc, '/') || str_starts_with($imgSrc, 'storage/') || str_starts_with($imgSrc, 'images/');

                            if (!$isValidUrl && !$isLocalPath) {
                                $imgSrc = $hardwareImages[$product->id % count($hardwareImages)];
                            } elseif ($isLocalPath && !str_starts_with($imgSrc, '/')) {
                                $imgSrc = asset($imgSrc);
                            }
                        @endphp
                        <tr class="border-b-border-width border-on-background hover:bg-surface-container-low transition-colors {{ $product->stock < 10 ? 'bg-tertiary-container/30' : '' }}">
                            <td class="p-4">
                                <img src="{{ $imgSrc }}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=200&q=80';" alt="{{ $product->name }}" class="w-16 h-16 object-cover border-2 border-black shadow-[2px_2px_0px_0px_#000000] bg-primary-container" />
                            </td>
                            <td class="p-4 font-bold">
                                <span class="block uppercase text-base text-on-background">{{ $product->name }}</span>
                                <span class="text-xs text-on-surface-variant uppercase font-mono">SLUG: {{ $product->slug }}</span>
                            </td>
                            <td class="p-4 font-bold text-base">${{ number_format($product->price, 2) }}</td>
                            <td class="p-4 font-bold text-lg {{ $product->stock < 10 ? 'text-error font-extrabold' : '' }}">
                                {{ $product->stock }} UNITS
                            </td>
                            <td class="p-4">
                                @if($product->stock == 0)
                                    <span class="bg-error text-on-error font-label-bold text-xs uppercase px-3 py-1 border-2 border-on-background">OUT OF STOCK</span>
                                @elseif($product->stock < 10)
                                    <span class="bg-tertiary text-on-tertiary font-label-bold text-xs uppercase px-3 py-1 border-2 border-on-background">CRITICAL LOW (< 10)</span>
                                @else
                                    <span class="bg-secondary-fixed text-on-background font-label-bold text-xs uppercase px-3 py-1 border-2 border-on-background">HEALTHY STOCK</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <form action="{{ route('staff.stock.update', $product->id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="number" name="stock" value="{{ $product->stock }}" min="0" class="w-20 bg-surface-container-lowest border-2 border-black p-1 text-center font-bold text-sm" required />
                                    <button type="submit" class="bg-primary-fixed border-2 border-black px-3 py-1 font-button text-xs uppercase hover:bg-black hover:text-white transition-colors cursor-pointer">
                                        UPDATE
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</div>
@endsection
