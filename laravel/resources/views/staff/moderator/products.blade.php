@extends('layouts.app')

@section('title', 'Manage & Upload Products - VOLT_TECH Admin')

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    <!-- Sidebar Navigation -->
    @include('partials.staff_sidebar')

    <!-- Main Panel -->
    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <header class="mb-8 border-b-border-width border-on-background pb-4 flex justify-between items-end">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Product Management</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">UPLOAD HARDWARE & MANAGE SYSTEM CATALOG</p>
            </div>
            <div class="font-label-bold text-label-bold bg-primary-fixed text-on-background px-4 py-2 border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000]">
                TOTAL CATALOG ITEMS: {{ $products->total() }}
            </div>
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

        <!-- Form Container (Handles Create AND Update) -->
        <div id="product-form-container" class="bg-surface border-4 border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 mb-10 transition-all">
            <div class="flex justify-between items-center mb-4 border-b-4 border-on-background pb-2">
                <h2 id="form-title" class="font-headline-md uppercase text-on-background flex items-center gap-2">
                    <span id="form-icon" class="material-symbols-outlined">{{ isset($editProduct) ? 'edit_note' : 'add_circle' }}</span>
                    <span id="form-heading-text">{{ isset($editProduct) ? 'EDIT PRODUCT: ' . strtoupper($editProduct->name) : 'Upload & Create New Product' }}</span>
                </h2>
                <a id="cancel-edit-btn" href="{{ route('staff.moderator.products') }}" class="{{ isset($editProduct) ? 'block' : 'hidden' }} bg-surface text-on-background border-2 border-black px-4 py-1 font-button text-xs uppercase hover:bg-black hover:text-white transition-colors">
                    Cancel Edit
                </a>
            </div>

            <form id="product-form" action="{{ isset($editProduct) ? route('staff.moderator.products.update', $editProduct->id) : route('staff.moderator.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                <input type="hidden" id="edit_product_id" value="{{ isset($editProduct) ? $editProduct->id : '' }}" />

                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Product Name *</label>
                    <input type="text" id="input_name" name="name" required value="{{ old('name', $editProduct->name ?? '') }}" placeholder="e.g. VOLT-X 9000 GPU" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" />
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Price ($ USD) *</label>
                    <input type="number" step="0.01" min="0" id="input_price" name="price" required value="{{ old('price', $editProduct->price ?? '') }}" placeholder="499.99" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" />
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Initial / Available Stock Quantity *</label>
                    <input type="number" min="0" id="input_stock" name="stock" required value="{{ old('stock', $editProduct->stock ?? '') }}" placeholder="50" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" />
                </div>

                <!-- Custom Neo-Brutalist Combobox Tag Dropdown -->
                <div class="flex flex-col gap-2 relative" id="multi_tag_dropdown_wrapper">
                    <label class="font-label-bold uppercase text-xs">Categories (Multi-Select Tag Dropdown)</label>
                    
                    <!-- Main Input Trigger Box -->
                    <div id="tag_input_box" 
                         onclick="toggleTagDropdown(event)" 
                         class="w-full bg-surface-container-lowest border-4 border-black p-2 min-h-[56px] flex flex-wrap items-center gap-2 relative cursor-pointer neo-shadow-sm select-none transition-colors hover:bg-surface">
                        
                        <div id="selected_tags_box" class="flex flex-wrap gap-2 items-center flex-1 pr-8">
                            <!-- Dynamic Tag Pills Rendered Here -->
                        </div>

                        <span id="tags_placeholder" class="text-xs uppercase font-bold text-outline pr-8 pointer-events-none hidden">
                            SELECT CATEGORIES...
                        </span>

                        <span id="dropdown_caret" class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-2xl transition-transform duration-200 pointer-events-none">
                            arrow_drop_down
                        </span>
                    </div>

                    <!-- Custom Dropdown Menu -->
                    <div id="tag_dropdown_menu" class="hidden absolute left-0 right-0 top-full mt-2 bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000000] z-[100] max-h-60 overflow-y-auto">
                        @foreach($categories as $cat)
                            <div data-cat-id="{{ $cat->id }}" 
                                 onclick="toggleCategoryTag({{ $cat->id }}, event)" 
                                 class="tag-menu-item flex items-center justify-between p-3 font-button text-xs uppercase border-b-2 border-black hover:bg-primary-container cursor-pointer transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="check-icon material-symbols-outlined text-sm font-bold opacity-0">check</span>
                                    <span class="font-bold">{{ $cat->name }}</span>
                                </div>
                                <span class="text-[10px] text-on-surface-variant font-mono">ID: #{{ $cat->id }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="md:col-span-2 flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Product Description</label>
                    <textarea id="input_description" name="description" rows="3" placeholder="ENTER HIGH-PERFORMANCE PRODUCT SPECIFICATIONS..." class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container">{{ old('description', $editProduct->description ?? '') }}</textarea>
                </div>

                <!-- Product Image Upload / Replacement Section -->
                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Upload & Replace Image File</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full bg-surface-container-lowest border-2 border-black p-2 font-body-md text-xs focus:outline-none" />
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">OR Valid Image URL (Must be http:// or https://)</label>
                    <input type="url" id="input_image_url" name="image_url" value="{{ old('image_url', isset($editProduct) && str_starts_with($editProduct->image, 'http') ? $editProduct->image : '') }}" placeholder="https://images.unsplash.com/..." class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" />
                </div>

                <!-- Image Preview thumbnail when updating -->
                <div id="image_preview_wrapper" class="{{ isset($editProduct) ? 'flex' : 'hidden' }} md:col-span-2 items-center gap-4 p-3 bg-surface-variant border-2 border-black">
                    <img id="image_preview_img" src="{{ isset($editProduct) ? asset($editProduct->image) : '' }}" class="w-16 h-16 object-cover border-2 border-black" />
                    <div>
                        <span class="block font-label-bold text-xs uppercase text-on-surface">CURRENT PRODUCT IMAGE</span>
                        <span class="text-[10px] text-on-surface-variant font-mono">Upload a new file above to replace this image.</span>
                    </div>
                </div>

                <div class="md:col-span-2 mt-4 flex gap-4">
                    <button type="submit" id="submit-btn" class="w-full bg-primary-fixed border-4 border-black text-on-background py-4 font-button uppercase neo-shadow hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all flex items-center justify-center gap-2 cursor-pointer font-bold">
                        <span id="submit-icon" class="material-symbols-outlined">{{ isset($editProduct) ? 'save' : 'publish' }}</span>
                        <span id="submit-text">{{ isset($editProduct) ? 'UPDATE PRODUCT' : 'CREATE & UPLOAD PRODUCT' }}</span>
                    </button>
                    <a id="btn-cancel-link" href="{{ route('staff.moderator.products') }}" class="{{ isset($editProduct) ? 'flex' : 'hidden' }} w-48 bg-surface border-4 border-black text-on-background py-4 font-button uppercase items-center justify-center font-bold hover:bg-black hover:text-white transition-colors">
                        CANCEL
                    </a>
                </div>
            </form>
        </div>

        <!-- Products List & Actions Table -->
        <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-x-auto">
            <div class="p-4 bg-inverse-on-surface border-b-border-width border-on-background flex justify-between items-center">
                <h3 class="font-headline-md uppercase">Existing Products Catalog</h3>
                <span class="text-xs uppercase font-bold text-on-surface-variant">CLICK "EDIT" ON ANY ROW TO PRE-FILL AND UPDATE</span>
            </div>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-border-width border-on-background bg-surface-variant">
                        <th class="p-4 font-label-bold uppercase">Image</th>
                        <th class="p-4 font-label-bold uppercase">Product Info</th>
                        <th class="p-4 font-label-bold uppercase">Price</th>
                        <th class="p-4 font-label-bold uppercase">Stock</th>
                        <th class="p-4 font-label-bold uppercase">Assigned Category Tags</th>
                        <th class="p-4 font-label-bold uppercase">Actions</th>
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
                    @foreach($products as $prod)
                        @php
                            $fallbackImg = $hardwareImages[$prod->id % count($hardwareImages)];
                            $imgSrc = $prod->image;
                            if (empty($imgSrc) || str_contains($imgSrc, 'via.placeholder.com')) {
                                $imgSrc = $fallbackImg;
                            } elseif (!str_starts_with($imgSrc, 'http://') && !str_starts_with($imgSrc, 'https://') && !str_starts_with($imgSrc, '/')) {
                                $imgSrc = asset($imgSrc);
                            }
                            $categoryIds = $prod->categories->pluck('id')->toArray();
                        @endphp
                        <tr class="border-b-border-width border-on-background hover:bg-surface-container-low transition-colors {{ isset($editProduct) && $editProduct->id == $prod->id ? 'bg-primary-container/30 border-l-8 border-l-primary' : '' }}">
                            <td class="p-4">
                                <img src="{{ $imgSrc }}" onerror="this.onerror=null; this.src='{{ $fallbackImg }}';" class="w-14 h-14 object-cover border-2 border-black" />
                            </td>
                            <td class="p-4 font-bold">
                                <span class="block uppercase text-base">{{ $prod->name }}</span>
                                <span class="text-xs text-on-surface-variant font-mono uppercase font-normal">SLUG: {{ $prod->slug }}</span>
                            </td>
                            <td class="p-4 font-bold">${{ number_format($prod->price, 2) }}</td>
                            <td class="p-4 font-bold">{{ $prod->stock }} UNITS</td>
                            <td class="p-4">
                                <div class="flex flex-wrap gap-1">
                                    @if(count($prod->categories) > 0)
                                        @foreach($prod->categories as $c)
                                            <span class="text-[10px] uppercase font-bold bg-secondary-container text-on-secondary-container px-2 py-0.5 border border-black shadow-[1px_1px_0px_0px_#000000]">{{ $c->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-xs text-on-surface-variant uppercase font-bold">GENERAL</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <button type="button" 
                                            onclick="editProductJS({{ json_encode([
                                                'id' => $prod->id,
                                                'name' => $prod->name,
                                                'price' => $prod->price,
                                                'stock' => $prod->stock,
                                                'category_ids' => $categoryIds,
                                                'description' => $prod->description,
                                                'image' => $imgSrc,
                                                'update_url' => route('staff.moderator.products.update', $prod->id)
                                            ]) }})"
                                            class="bg-primary-fixed border-2 border-black px-3 py-1 font-button text-xs uppercase hover:bg-black hover:text-white transition-colors cursor-pointer flex items-center gap-1 font-bold">
                                        <span class="material-symbols-outlined text-xs">edit</span>
                                        EDIT
                                    </button>

                                    <form action="{{ route('staff.moderator.products.delete', $prod->id) }}" method="POST" onsubmit="return confirm('ARE YOU SURE YOU WANT TO DELETE {{ $prod->name }}?');">
                                        @csrf
                                        <button type="submit" class="bg-error text-on-error border-2 border-black px-3 py-1 font-button text-xs uppercase hover:bg-black transition-colors flex items-center gap-1 cursor-pointer">
                                            <span class="material-symbols-outlined text-xs">delete</span>
                                            DELETE
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </main>
</div>

@push('scripts')
<script>
    // State management for Multi-Select Combobox Tag Input
    let selectedCategoryIds = [];

    const availableCategories = {
        @foreach($categories as $cat)
            {{ $cat->id }}: @json($cat->name),
        @endforeach
    };

    function renderTagCombobox() {
        const container = document.getElementById('selected_tags_box');
        const placeholder = document.getElementById('tags_placeholder');
        container.innerHTML = '';

        if (selectedCategoryIds.length === 0) {
            placeholder.classList.remove('hidden');
        } else {
            placeholder.classList.add('hidden');
        }

        // 1. Render tag pills directly inside input box
        selectedCategoryIds.forEach(id => {
            const name = availableCategories[id] || 'CATEGORY #' + id;
            
            const pill = document.createElement('div');
            pill.className = 'inline-flex items-center gap-2 bg-secondary-container text-on-secondary-container border-2 border-black px-3 py-1 font-label-bold text-xs uppercase shadow-[2px_2px_0px_0px_#000000] cursor-default';
            
            pill.innerHTML = `
                <span>${name}</span>
                <input type="hidden" name="categories[]" value="${id}" />
                <span onclick="removeCategoryTag(${id}, event)" class="material-symbols-outlined text-xs font-bold hover:bg-black hover:text-white p-0.5 transition-colors cursor-pointer border border-black" title="Remove ${name}">close</span>
            `;
            
            container.appendChild(pill);
        });

        // 2. Update Checkmarks & Active Row Backgrounds in Dropdown Menu
        document.querySelectorAll('.tag-menu-item').forEach(item => {
            const catId = parseInt(item.getAttribute('data-cat-id'));
            const checkIcon = item.querySelector('.check-icon');
            
            if (selectedCategoryIds.includes(catId)) {
                item.classList.add('bg-secondary-fixed', 'font-extrabold');
                checkIcon.classList.remove('opacity-0');
                checkIcon.classList.add('opacity-100');
            } else {
                item.classList.remove('bg-secondary-fixed', 'font-extrabold');
                checkIcon.classList.remove('opacity-100');
                checkIcon.classList.add('opacity-0');
            }
        });
    }

    function toggleCategoryTag(id, event) {
        if (event) event.stopPropagation();
        
        if (selectedCategoryIds.includes(id)) {
            selectedCategoryIds = selectedCategoryIds.filter(catId => catId !== id);
        } else {
            selectedCategoryIds.push(id);
        }
        renderTagCombobox();
    }

    function removeCategoryTag(id, event) {
        if (event) event.stopPropagation();
        selectedCategoryIds = selectedCategoryIds.filter(catId => catId !== id);
        renderTagCombobox();
    }

    function toggleTagDropdown(event) {
        if (event) event.stopPropagation();
        const menu = document.getElementById('tag_dropdown_menu');
        const caret = document.getElementById('dropdown_caret');
        
        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            caret.classList.add('rotate-180');
        } else {
            menu.classList.add('hidden');
            caret.classList.remove('rotate-180');
        }
    }

    // Close dropdown menu when clicking outside
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('multi_tag_dropdown_wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            const menu = document.getElementById('tag_dropdown_menu');
            const caret = document.getElementById('dropdown_caret');
            if (menu) menu.classList.add('hidden');
            if (caret) caret.classList.remove('rotate-180');
        }
    });

    function setInitialTags(categoryIdsArray) {
        selectedCategoryIds = (categoryIdsArray || []).map(id => parseInt(id)).filter(id => !isNaN(id));
        renderTagCombobox();
    }

    // Initialize tags on DOM load
    @php
        $initialCatIds = old('categories', isset($editProduct) ? $editProduct->categories->pluck('id')->toArray() : []);
    @endphp
    document.addEventListener('DOMContentLoaded', function() {
        setInitialTags(@json($initialCatIds));
    });

    function editProductJS(data) {
        // 1. Update Form Action to point to update route
        const form = document.getElementById('product-form');
        form.action = data.update_url;

        // 2. Pre-fill Input Fields
        document.getElementById('input_name').value = data.name || '';
        document.getElementById('input_price').value = data.price || '';
        document.getElementById('input_stock').value = data.stock || '';
        document.getElementById('input_description').value = data.description || '';
        
        if (document.getElementById('input_image_url')) {
            document.getElementById('input_image_url').value = (data.image && data.image.startsWith('http')) ? data.image : '';
        }

        // 3. Show current image preview
        if (data.image) {
            const wrapper = document.getElementById('image_preview_wrapper');
            const img = document.getElementById('image_preview_img');
            img.src = data.image;
            wrapper.classList.remove('hidden');
            wrapper.classList.add('flex');
        }

        // 4. Sync Tag Combobox
        setInitialTags(data.category_ids);

        // 5. Transform Form Title and Submit Button Text
        document.getElementById('form-heading-text').textContent = 'EDIT PRODUCT: ' + data.name.toUpperCase();
        document.getElementById('form-icon').textContent = 'edit_note';
        
        document.getElementById('submit-text').textContent = 'UPDATE PRODUCT';
        document.getElementById('submit-icon').textContent = 'save';
        document.getElementById('submit-btn').className = 'w-full bg-secondary-fixed border-4 border-black text-on-background py-4 font-button uppercase neo-shadow hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all flex items-center justify-center gap-2 cursor-pointer font-bold';

        // 6. Show Cancel Links
        document.getElementById('cancel-edit-btn').classList.remove('hidden');
        document.getElementById('cancel-edit-btn').classList.add('block');
        document.getElementById('btn-cancel-link').classList.remove('hidden');
        document.getElementById('btn-cancel-link').classList.add('flex');

        // 7. Smooth scroll up to form container
        document.getElementById('product-form-container').scrollIntoView({ behavior: 'smooth' });
    }
</script>
@endpush
@endsection
