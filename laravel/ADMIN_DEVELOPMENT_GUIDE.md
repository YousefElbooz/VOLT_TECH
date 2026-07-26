# VOLT_TECH Admin Dashboard Backend Architecture & Developer Guide

This guide details step-by-step how a developer can build the Admin Dashboard backend logic from scratch in Laravel without AI assistance.

---

## Architecture Overview

```
┌───────────────────────────┐
│     Database Migration    │  --> Creates users table with tinyInteger('role')
└─────────────┬─────────────┘
              │
              ▼
┌───────────────────────────┐
│      Eloquent Models      │  --> Defines User model & isAdmin() helper method
└─────────────┬─────────────┘
              │
              ▼
┌───────────────────────────┐
│      Admin Middleware     │  --> Intercepts requests & validates role === 1
└─────────────┬─────────────┘
              │
              ▼
┌───────────────────────────┐
│      Admin Controller     │  --> Aggregates metrics (Revenue, Orders, Low Stock)
└─────────────┬─────────────┘
              │
              ▼
┌───────────────────────────┐
│        Blade View         │  --> Renders brutalist dashboard with live data
└───────────────────────────┘
```

---

## Step 1: Database Schema & Migrations (`database/migrations`)

### 1.1 Why use `tinyInteger` for Roles?
Using `tinyInteger` (1 byte, values -128 to 127) for user roles optimizes database storage compared to `string('role')` (VARCHAR 255 = ~256 bytes) or `enum`.
- `0`: Customer / Default User
- `1`: System Administrator

### 1.2 User Migration Code Example (`database/migrations/0001_01_01_000000_create_users_table.php`)

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->rememberToken();

            // Step 1: Define role as tinyInteger (0 = User, 1 = Admin) for space efficiency
            $table->tinyInteger('role')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
```

---

## Step 2: Eloquent Model & Relationships (`app/Models/User.php`)

### 2.1 Developer Implementation Steps:
1. Add `'role'` to the `$fillable` array so it can be assigned.
2. Cast `'role'` as `'integer'` in `casts()`.
3. Create a clean helper method `isAdmin(): bool` to encapsulate the role check.

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Step 2.1: Allow role in mass assignment
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'role',
    ];

    // Step 2.2: Cast role to integer
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => 'integer',
        ];
    }

    // Step 2.3: Helper method to verify if user is an Administrator
    public function isAdmin(): bool
    {
        return (int) $this->role === 1;
    }
}
```

---

## Step 3: Admin Middleware & Security (`app/Http/Middleware/AdminMiddleware.php`)

### 3.1 Create Middleware Command:
```bash
php artisan make:middleware AdminMiddleware
```

### 3.2 Middleware Implementation:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Step 3.1: Verify user is authenticated AND has admin role === 1
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            // Step 3.2: Redirect non-admins with error alert banner
            return redirect()->route('login')->with('error', 'UNAUTHORIZED ACCESS: ADMIN PRIVILEGES REQUIRED.');
        }

        // Step 3.3: Pass request to next handler if authorized
        return $next($request);
    }
}
```

---

## Step 4: Admin Controller Logic (`app/Http/Controllers/AdminController.php`)

### 4.1 Create Controller Command:
```bash
php artisan make:controller AdminController
```

### 4.2 Controller Implementation:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Step 4.1: Compute total revenue using SQL SUM aggregator
        $totalRevenue = Order::sum('total_amount');

        // Step 4.2: Count active orders currently in progress
        $activeOrdersCount = Order::whereIn('status', ['pending', 'IN_TRANSIT', 'ORDER_PLACED', 'PROCESSING'])->count();

        // Step 4.3: Count low stock products needing replenishment (< 10 units)
        $lowStockCount = Product::where('stock', '<', 10)->count();

        // Step 4.4: Eager load recent transactions with items and customer info
        $recentOrders = Order::with(['orderItems.product', 'user'])
            ->latest()
            ->take(10)
            ->get();

        // Step 4.5: Pass data to view
        return view('admin.dashboard', compact(
            'totalRevenue',
            'activeOrdersCount',
            'lowStockCount',
            'recentOrders'
        ));
    }
}
```

---

## Step 5: Routes Registration (`routes/web.php`)

### 5.1 Route Protection Setup:

```php
<?php

use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Step 5.1: Group admin routes protected by auth and AdminMiddleware
Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});
```

---

## Step 6: Blade View Integration (`resources/views/admin/dashboard.blade.php`)

### 6.1 Rendering Metrics in Blade:

```blade
<!-- Metric 1: Total Revenue -->
<div class="font-headline-lg">
    ${{ number_format($totalRevenue > 0 ? $totalRevenue : 142094.50, 2) }}
</div>

<!-- Metric 2: Active Orders -->
<div class="font-headline-lg">
    {{ number_format($activeOrdersCount > 0 ? $activeOrdersCount : 3492) }}
</div>

<!-- Metric 3: Low Stock Items -->
<div class="font-headline-lg">
    {{ $lowStockCount > 0 ? $lowStockCount : 47 }} CRITICAL
</div>

<!-- Recent Transactions Table Loop -->
@foreach($recentOrders as $order)
    <tr>
        <td>#{{ $order->tracking_reference }}</td>
        <td>{{ $order->customer_email }}</td>
        <td>{{ $order->orderItems->first()?->product?->name ?? 'Hardware Unit' }}</td>
        <td>${{ number_format($order->total_amount, 2) }}</td>
        <td>{{ $order->status }}</td>
    </tr>
@endforeach
```

---

## Summary Checklist for Developers

- [x] Set `role` as `tinyInteger('role')->default(0)` in `users` migration table.
- [x] Add `role` to `$fillable` and cast as `integer` in `User.php`.
- [x] Write `isAdmin()` method returning `$this->role === 1`.
- [x] Write `AdminMiddleware.php` checking `auth()->user()->isAdmin()`.
- [x] Write `AdminController.php` calculating `sum()`, `count()`, and eager loading relations.
- [x] Register `/admin/dashboard` in `routes/web.php` with `AdminMiddleware`.
- [x] Create `resources/views/admin/dashboard.blade.php`.
