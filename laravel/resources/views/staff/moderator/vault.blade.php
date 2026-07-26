@extends('layouts.app')

@section('title', 'PRODUCT_ASSET_VAULT - VOLT_TECH Admin')

@push('styles')
<style>
    .neo-shadow {
        box-shadow: 6px 6px 0px 0px #000000;
    }
    .neo-shadow-sm {
        box-shadow: 3px 3px 0px 0px #000000;
    }
</style>
@endpush

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    <!-- Sidebar Navigation -->
    @include('partials.staff_sidebar')

    <!-- Main Panel: Vault -->
    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <!-- Hero Section -->
        <header class="mb-stack-lg space-y-4">
            <div class="inline-block bg-tertiary-container border-2 border-on-background px-4 py-1 text-on-tertiary-container font-label-bold uppercase">
                Internal Asset Access
            </div>
            <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg leading-tight break-words">
                PRODUCT_ASSET_VAULT
            </h1>
            <p class="font-headline-md text-headline-md text-on-surface-variant">
                RAW ASSETS. HIGH VOLTAGE. READY FOR DOWNLOAD.
            </p>
            <div class="w-full h-1 bg-on-background mt-8"></div>
        </header>

        @if(session('success'))
            <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-border-width border-on-background mb-6 brutal-shadow">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-error text-on-error p-4 font-button uppercase border-border-width border-on-background mb-6 brutal-shadow">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Search & Filter Bar -->
        <form action="{{ route('staff.moderator.vault') }}" method="GET" class="flex flex-col md:flex-row gap-gutter mb-stack-lg">
            <div class="flex-grow relative">
                <input class="w-full bg-white border-4 border-on-background p-4 font-button uppercase focus:ring-0 focus:outline-none focus:bg-secondary-container transition-colors placeholder:text-outline" name="search" value="{{ request('search') }}" placeholder="SEARCH VAULT..." type="text"/>
                <span class="absolute right-4 top-1/2 -translate-y-1/2 material-symbols-outlined">search</span>
            </div>
            <div class="flex gap-gutter">
                <button type="submit" class="bg-white border-4 border-on-background px-6 py-4 font-button uppercase neo-shadow hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all flex items-center gap-2 cursor-pointer">
                    <span class="material-symbols-outlined">filter_list</span> Filter
                </button>
                <a href="{{ route('staff.moderator.vault') }}" class="bg-primary-container border-4 border-on-background px-6 py-4 font-button uppercase neo-shadow hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined">refresh</span> Reset
                </a>
            </div>
        </form>

        <!-- Asset Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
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

            @forelse($products as $index => $product)
                @php
                    $fallbackImg = $hardwareImages[$product->id % count($hardwareImages)];
                    $imgSrc = $product->image;
                    if (empty($imgSrc) || str_contains($imgSrc, 'via.placeholder.com')) {
                        $imgSrc = $fallbackImg;
                    } elseif (!str_starts_with($imgSrc, 'http://') && !str_starts_with($imgSrc, 'https://') && !str_starts_with($imgSrc, '/')) {
                        $imgSrc = asset($imgSrc);
                    }
                    $categoryName = $product->categories->first()?->name ?? 'Hardware';
                @endphp
                <div class="group bg-white border-4 border-on-background p-4 neo-shadow hover:translate-x-[-4px] hover:translate-y-[-4px] hover:shadow-[10px_10px_0px_0px_#000000] transition-all">
                    <div class="aspect-square bg-surface-container-low border-4 border-on-background mb-4 overflow-hidden relative">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500" 
                             onerror="this.onerror=null; this.src='{{ $fallbackImg }}';" 
                             src="{{ $imgSrc }}" 
                             alt="{{ $product->name }}"/>
                        <div class="absolute top-2 right-2 bg-secondary-container border-2 border-on-background px-2 py-1 font-label-bold text-xs uppercase">
                            {{ $categoryName }}
                        </div>
                    </div>
                    <h3 class="font-headline-lg text-headline-md uppercase mb-4">{{ $product->name }}</h3>
                    <div class="space-y-4">
                        <div class="relative">
                            <label class="block font-label-bold text-xs uppercase mb-1">Asset URL</label>
                            <input class="w-full bg-surface-variant border-2 border-on-background p-2 font-mono text-xs overflow-ellipsis" readonly="" value="{{ $imgSrc }}"/>
                        </div>
                        <button class="w-full bg-primary-container border-4 border-on-background py-3 font-button uppercase neo-shadow-sm active:translate-x-1 active:translate-y-1 active:shadow-none transition-all cursor-pointer flex items-center justify-center gap-2" onclick="copyToClipboard('{{ $imgSrc }}')">
                            <span class="material-symbols-outlined text-sm">content_copy</span>
                            COPY ASSET URL
                        </button>

                        <!-- Upload Image & Replace Asset Form -->
                        <form action="{{ route('staff.moderator.vault.replace-asset', $product->id) }}" method="POST" enctype="multipart/form-data" class="mt-4 pt-4 border-t-2 border-on-background flex flex-col gap-2">
                            @csrf
                            <label class="block font-label-bold text-xs uppercase text-on-background">Upload & Replace Asset Image</label>
                            <div class="flex gap-2 items-center">
                                <input type="file" name="image_file" accept="image/*" class="w-full bg-surface-container-lowest border-2 border-on-background p-1.5 font-mono text-xs focus:outline-none" required />
                                <button type="submit" class="bg-secondary-fixed border-2 border-on-background px-3 py-2 font-button text-xs uppercase hover:bg-black hover:text-white transition-colors cursor-pointer flex items-center gap-1 font-bold whitespace-nowrap brutal-shadow-sm">
                                    <span class="material-symbols-outlined text-xs">upload</span>
                                    REPLACE
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-12 p-8 text-center bg-surface border-4 border-on-background">
                    <h3 class="font-headline-md uppercase">NO VAULT ASSETS FOUND.</h3>
                </div>
            @endforelse
        </div>
    </main>
</div>

<!-- Toast Notification System -->
<div class="fixed bottom-8 left-1/2 -translate-x-1/2 bg-on-background text-primary-fixed border-4 border-on-background px-8 py-4 font-button uppercase neo-shadow opacity-0 pointer-events-none transition-all translate-y-10 z-[100]" id="toast">
    ASSET URL COPIED TO CLIPBOARD!
</div>

@push('scripts')
<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            const toast = document.getElementById('toast');
            toast.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none');
            toast.classList.add('opacity-100', 'translate-y-0');
            
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none');
                toast.classList.remove('opacity-100', 'translate-y-0');
            }, 2000);
        });
    }

    document.querySelectorAll('input[readonly]').forEach(input => {
        input.addEventListener('click', function() {
            this.select();
        });
    });
</script>
@endpush
@endsection
