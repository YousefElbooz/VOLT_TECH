<aside class="w-64 flex-shrink-0 bg-surface border-r-border-width border-on-background flex flex-col hidden lg:flex h-[calc(100vh-80px)] sticky top-[80px]">
    <div class="p-6 border-b-border-width border-on-background bg-secondary-fixed">
        <h2 class="font-headline-md text-headline-md text-on-background uppercase tracking-wider">Staff Portal</h2>
        <p class="text-[10px] uppercase font-bold mt-1 text-on-secondary-fixed">
            Roles: {{ auth()->user()->roles->pluck('name')->implode(', ') }}
        </p>
    </div>
    <nav class="flex-1 flex flex-col p-4 gap-4 overflow-y-auto">
        
        @role('super_admin')
        <!-- Super Admin Section -->
        <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-1 border-b-2 border-on-surface-variant pb-1">Super Admin</div>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-lg">dashboard</span>
            Overview
        </a>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('admin.orders') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('admin.orders') }}">
            <span class="material-symbols-outlined text-lg">receipt_long</span>
            All Orders
        </a>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('admin.customers') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('admin.customers') }}">
            <span class="material-symbols-outlined text-lg">group</span>
            Customers
        </a>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('admin.cancellations') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('admin.cancellations') }}">
            <span class="material-symbols-outlined text-lg">cancel</span>
            Cancellations
        </a>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('admin.complaints') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('admin.complaints') }}">
            <span class="material-symbols-outlined text-lg">report_problem</span>
            Complaints
        </a>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('admin.activity') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('admin.activity') }}">
            <span class="material-symbols-outlined text-lg">list_alt</span>
            Activity Log
        </a>
        @endrole

        @role('super_admin|moderator|head_moderator')
        <!-- Moderator Section -->
        <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mt-4 mb-1 border-b-2 border-on-surface-variant pb-1">Moderation</div>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('staff.moderator.dashboard') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('staff.moderator.dashboard') }}">
            <span class="material-symbols-outlined text-lg">shield</span>
            Mod Hub
        </a>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('staff.moderator.products') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('staff.moderator.products') }}">
            <span class="material-symbols-outlined text-lg">add_box</span>
            Products
        </a>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('staff.moderator.reviews') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('staff.moderator.reviews') }}">
            <span class="material-symbols-outlined text-lg">rate_review</span>
            Reviews
        </a>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('staff.moderator.vault') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('staff.moderator.vault') }}">
            <span class="material-symbols-outlined text-lg">folder_zip</span>
            Asset Vault
        </a>
        @endrole

        @role('super_admin|stock_manager')
        <!-- Inventory Section -->
        <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mt-4 mb-1 border-b-2 border-on-surface-variant pb-1">Stock Management</div>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('staff.stock.dashboard') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('staff.stock.dashboard') }}">
            <span class="material-symbols-outlined text-lg">inventory_2</span>
            Inventory
        </a>
        @endrole

        @role('super_admin|boxing')
        <!-- Boxing Section -->
        <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mt-4 mb-1 border-b-2 border-on-surface-variant pb-1">Boxing / Packaging</div>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('staff.boxing.dashboard') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('staff.boxing.dashboard') }}">
            <span class="material-symbols-outlined text-lg">inventory</span>
            Package Orders
        </a>
        @endrole

        @role('super_admin|delivery|head_delivery')
        <!-- Delivery Section -->
        <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mt-4 mb-1 border-b-2 border-on-surface-variant pb-1">Delivery</div>
        <a class="flex items-center gap-4 p-3 {{ request()->routeIs('staff.delivery.dashboard') ? 'bg-primary-fixed border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] translate-x-[-2px] translate-y-[-2px] text-on-background font-bold' : 'bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface' }} font-button text-xs uppercase" href="{{ route('staff.delivery.dashboard') }}">
            <span class="material-symbols-outlined text-lg">local_shipping</span>
            Deliveries
        </a>
        @endrole

    </nav>
    <div class="p-4 border-t-border-width border-on-background">
        <a class="flex items-center gap-4 p-4 bg-surface border-border-width border-transparent hover:border-on-background hover:shadow-[4px_4px_0px_0px_#000000] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all text-on-surface font-button text-button uppercase" href="{{ route('shop') }}">
            <span class="material-symbols-outlined text-2xl">store</span>
            Back to Shop
        </a>
    </div>
</aside>
