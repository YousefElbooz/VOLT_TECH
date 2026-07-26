# VOLT_TECH E-Commerce Platform — End-to-End Developer Architecture & Implementation Guide

This guide provides a comprehensive, step-by-step walkthrough detailing how a developer can build the entire **VOLT_TECH** E-Commerce platform from scratch in Laravel without AI assistance.

---

## 🗺️ Application System Architecture

```
                               ┌─────────────────────────┐
                               │   HTTP Client / Browser  │
                               └────────────┬────────────┘
                                            │
                                            ▼
                               ┌─────────────────────────┐
                               │     routes/web.php      │
                               └────────────┬────────────┘
                                            │
                    ┌───────────────────────┼───────────────────────┐
                    │                       │                       │
                    ▼                       ▼                       ▼
          ┌───────────────────┐   ┌───────────────────┐   ┌───────────────────┐
          │  Guest Routes     │   │   Auth Routes     │   │   Admin Routes    │
          │ (Shop, Landing)   │   │ (Cart, Checkout,  │   │(AdminMiddleware)  │
          │                   │   │    Track Order)   │   │ (AdminDashboard)  │
          └─────────┬─────────┘   └─────────┬─────────┘   └─────────┬─────────┘
                    │                       │                       │
                    └───────────────────────┼───────────────────────┘
                                            │
                                            ▼
                               ┌─────────────────────────┐
                               │   Controllers & Services│
                               │(CartService, ShopService│
                               │      AuthService)       │
                               └────────────┬────────────┘
                                            │
                                            ▼
                               ┌─────────────────────────┐
                               │  Eloquent Models & DB   │
                               │ (User, Product, Order)  │
                               └─────────────────────────┘
```

---

## 📌 Phase 1: Project Setup & Tailwind CSS v4 Configuration

### 1.1 Create Laravel Project
```bash
composer create-project laravel/laravel volt_tech
cd volt_tech
```

### 1.2 Configure Tailwind CSS v4 (`resources/css/app.css` & `vite.config.js`)
Install Tailwind v4 with Vite:
```bash
npm install tailwindcss @tailwindcss/vite @tailwindcss/forms @tailwindcss/container-queries
```

Update `vite.config.js`:
```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

Add `@source "../views";` and custom Neo-Brutalist utility classes in `resources/css/app.css`:
```css
@import "tailwindcss";
@source "../views";

@plugin "@tailwindcss/forms";
@plugin "@tailwindcss/container-queries";

@layer utilities {
    .neo-shadow {
        box-shadow: 6px 6px 0px 0px #000000;
    }
    .neo-shadow-sm {
        box-shadow: 4px 4px 0px 0px #000000;
    }
    .neo-border {
        border: 4px solid #000000;
    }
    .neo-button-active:active {
        transform: translate(4px, 4px);
        box-shadow: 2px 2px 0px 0px #000000;
    }
}
```

---

## 🗄️ Phase 2: Database Schema & Migrations (`database/migrations`)

### 2.1 Users Table (`database/migrations/0001_01_01_000000_create_users_table.php`)
Uses `tinyInteger('role')->default(0)` (1 byte) for optimal database storage:
- `0`: Customer / User
- `1`: Administrator

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('email')->unique();
    $table->string('phone')->nullable();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->rememberToken();
    // Role: 0 = User, 1 = Admin (Space efficient 1-byte storage)
    $table->tinyInteger('role')->default(0);
    $table->timestamps();
});
```

### 2.2 Products & Categories Tables
```php
// categories table
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->timestamps();
});

// products table
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->decimal('price', 10, 2);
    $table->integer('stock')->default(0);
    $table->boolean('is_active')->default(true);
    $table->string('image')->nullable();
    $table->timestamps();
});
```

### 2.3 Orders, Order Items & Tracking Logs Tables
```php
// orders table
Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('customer_email');
    $table->string('customer_phone');
    $table->text('shipping_address');
    $table->string('zip_code');
    $table->string('city');
    $table->string('country');
    $table->decimal('total_amount', 10, 2);
    $table->string('payment_method');
    $table->string('status')->default('pending')->index();
    $table->string('tracking_reference')->unique()->index();
    $table->timestamps();
});

// order_items table
Schema::create('order_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->cascadeOnDelete();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->integer('quantity');
    $table->decimal('price', 10, 2);
    $table->timestamps();
});

// order_histories table
Schema::create('order_histories', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->cascadeOnDelete();
    $table->string('status');
    $table->text('notes')->nullable();
    $table->timestamps();
});
```

---

## 🧩 Phase 3: Eloquent Models & Relationships (`app/Models`)

### 3.1 User Model (`app/Models/User.php`)
```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'phone', 'role',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return (int) $this->role === 1;
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}
```

### 3.2 Order Model (`app/Models/Order.php`)
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id', 'customer_email', 'customer_phone', 'shipping_address',
        'zip_code', 'city', 'country', 'total_amount', 'payment_method',
        'status', 'tracking_reference',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function histories()
    {
        return $this->hasMany(OrderHistory::class);
    }
}
```

---

## 🛠️ Phase 4: Business Logic Services (`app/Services`)

### 4.1 Cart Service (`app/Services/CartService.php`)
Manages session-based shopping cart operations:
```php
<?php

namespace App\Services;

use App\Repositories\ProductRepository;

class CartService
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getCart(): array
    {
        return session()->get('cart', []);
    }

    public function addToCart(int $productId): void
    {
        $product = $this->productRepository->findById($productId);
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $cart = $this->getCart();
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            session()->put('cart', $cart);
        }
    }

    public function removeFromCart(int $productId): void
    {
        $cart = $this->getCart();
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
    }
}
```

---

## 🔐 Phase 5: Authentication & Middleware (`app/Http/Controllers/AuthController.php` & `AdminMiddleware.php`)

### 5.1 Admin Access Control Middleware (`app/Http/Middleware/AdminMiddleware.php`)
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('login')->with('error', 'UNAUTHORIZED ACCESS: ADMIN PRIVILEGES REQUIRED.');
        }

        return $next($request);
    }
}
```

### 5.2 Authentication Controller (`app/Http/Controllers/AuthController.php`)
Handles Login, User Registration, Password Resets, and Logout:
```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request)
    {
        if ($this->authService->attemptLogin($request->validated(), $request->has('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/shop');
        }

        return back()->withErrors(['email' => 'Invalid email or password.']);
    }

    public function register(RegisterRequest $request)
    {
        $this->authService->registerUser($request->validated());
        $request->session()->regenerate();

        return redirect('/shop');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);
        return redirect('/')->with('success', 'LOGGED OUT SUCCESSFULLY.');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'No account registered with this email address.']);
        }

        if ($request->filled('new_password')) {
            $request->validate(['new_password' => 'required|min:6']);
            $user->password = Hash::make($request->new_password);
            $user->save();

            return back()->with('success', 'PASSWORD RESET SUCCESSFUL! LOGIN WITH YOUR NEW PASSWORD.');
        }

        return back()->with('success', 'RESET LINK DISPATCHED TO ' . strtoupper($request->email));
    }
}
```

---

## 🛒 Phase 6: Cart & Checkout Controllers

### 6.1 Cart Controller (`app/Http/Controllers/CartController.php`)
Enforces mandatory login when adding items to cart:
```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\UpdateCartRequest;
use App\Services\CartService;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        return view('cart', compact('cart'));
    }

    public function add($id)
    {
        // Enforce account requirement
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'PLEASE LOGIN OR CREATE AN ACCOUNT TO ADD ITEMS TO YOUR CART.');
        }

        $this->cartService->addToCart($id);
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }
}
```

### 6.2 Checkout Controller (`app/Http/Controllers/CheckoutController.php`)
Processes any payment input as **VALID & SUCCESSFUL**, creates database records, and redirects to Track Order:
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CartService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderHistory;
use App\Models\Product;

class CheckoutController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'PLEASE LOGIN OR CREATE AN ACCOUNT TO PROCEED WITH CHECKOUT.');
        }
        $cart = $this->cartService->getCart();
        return view('checkout', compact('cart'));
    }

    public function payment(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'PLEASE LOGIN OR CREATE AN ACCOUNT TO PROCEED WITH CHECKOUT.');
        }
        $cart = $this->cartService->getCart();
        $shippingMethod = $request->input('shipping', 'standard');
        $shippingCost = ($shippingMethod === 'express') ? 19.00 : (($shippingMethod === 'overnight') ? 45.00 : 0.00);

        $shippingData = [
            'full_name' => $request->input('full_name', auth()->user()->name),
            'email' => $request->input('email', auth()->user()->email),
            'phone' => $request->input('phone', ''),
            'address' => $request->input('address', ''),
            'city' => $request->input('city', ''),
            'zip_code' => $request->input('zip_code', ''),
            'shipping' => $shippingMethod,
        ];
        session()->put('checkout_shipping', $shippingData);

        return view('payment', compact('cart', 'shippingMethod', 'shippingCost', 'shippingData'));
    }

    public function process(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'PLEASE LOGIN OR CREATE AN ACCOUNT TO COMPLETE PAYMENT.');
        }

        $user = auth()->user();
        $cart = $this->cartService->getCart();
        $shippingData = session()->get('checkout_shipping', []);
        $shippingMethod = $shippingData['shipping'] ?? 'standard';
        $shippingCost = ($shippingMethod === 'express') ? 19.00 : (($shippingMethod === 'overnight') ? 45.00 : 0.00);

        $calcSubtotal = 0;
        foreach ($cart as $item) {
            $calcSubtotal += $item['price'] * $item['quantity'];
        }

        $totalAmount = $calcSubtotal + $shippingCost;
        $trackingRef = 'VOLT-' . rand(10000, 99999) . '-X';

        // Accept ANY payment input as valid & create Order
        $order = Order::create([
            'customer_id' => $user->id,
            'customer_email' => $request->input('email', $shippingData['email'] ?? $user->email),
            'customer_phone' => $request->input('phone', $shippingData['phone'] ?? '+1-800-555-VOLT'),
            'shipping_address' => $shippingData['address'] ?? '123 MAIN STREET',
            'zip_code' => $shippingData['zip_code'] ?? '10001',
            'city' => $shippingData['city'] ?? 'CYBER CITY',
            'country' => 'USA',
            'total_amount' => $totalAmount,
            'payment_method' => strtoupper($request->input('payment_method', 'CREDIT_CARD')),
            'status' => 'IN_TRANSIT',
            'tracking_reference' => $trackingRef
        ]);

        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        OrderHistory::create(['order_id' => $order->id, 'status' => 'ORDER_PLACED', 'notes' => 'Registered in Volt Core queue.']);
        OrderHistory::create(['order_id' => $order->id, 'status' => 'PAYMENT_VERIFIED', 'notes' => 'Payment authorized via 256-Bit SSL Gateway.']);
        OrderHistory::create(['order_id' => $order->id, 'status' => 'IN_TRANSIT', 'notes' => 'Dispatched from Logistics Hub Sector 7.']);

        session()->forget('cart');
        session()->forget('checkout_shipping');

        return redirect()->route('track.order', ['tracking' => $trackingRef])
            ->with('success', 'PAYMENT AUTHORIZED! YOUR ORDER HAS BEEN PLACED SUCCESSFULLY.');
    }
}
```

---

## 📦 Phase 7: Order Tracking & Admin Controllers

### 7.1 Track Order Controller (`app/Http/Controllers/TrackOrderController.php`)
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class TrackOrderController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $trackingQuery = trim($request->input('tracking', ''));
        $showAll = $request->has('show_all') || $request->input('view') === 'all';

        $userOrders = collect();
        if ($user) {
            $userOrders = Order::with(['orderItems.product', 'histories'])
                ->where('customer_id', $user->id)
                ->orWhere('customer_email', $user->email)
                ->latest()
                ->get();
        }

        $selectedOrder = null;
        if (!empty($trackingQuery)) {
            $selectedOrder = Order::with(['orderItems.product', 'histories'])
                ->where('tracking_reference', $trackingQuery)
                ->orWhere('customer_email', $trackingQuery)
                ->first();
        }

        if (!$selectedOrder && $userOrders->isNotEmpty()) {
            $selectedOrder = $userOrders->first();
        }

        return view('track-order', compact('selectedOrder', 'userOrders', 'trackingQuery', 'showAll'));
    }
}
```

### 7.2 Admin Controller (`app/Http/Controllers/AdminController.php`)
```php
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRevenue = Order::sum('total_amount');
        $activeOrdersCount = Order::whereIn('status', ['pending', 'IN_TRANSIT', 'ORDER_PLACED', 'PROCESSING'])->count();
        $lowStockCount = Product::where('stock', '<', 10)->count();

        $recentOrders = Order::with(['orderItems.product', 'user'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('totalRevenue', 'activeOrdersCount', 'lowStockCount', 'recentOrders'));
    }
}
```

---

## 🛣️ Phase 8: Web Routes & Middleware Grouping (`routes/web.php`)

```php
<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TrackOrderController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Public Catalog Routes
Route::get('/', [LandingPageController::class, 'index']);
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('product.show');

// Authentication Routes
Route::get('/login', function () { return view('login'); })->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');

// Cart & Checkout Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

// Order Tracking Route
Route::get('/track-order', [TrackOrderController::class, 'index'])->name('track.order');

// Admin Routes (Protected by Auth & AdminMiddleware)
Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});
```

---

## 🎨 Phase 9: Base Layout & Blade Views (`resources/views`)

### Base Layout Header with Dynamic `@auth` Badge & Logout Button (`resources/views/layouts/app.blade.php`):

```blade
<header class="...">
    <a href="{{ url('/') }}" class="font-display-lg text-headline-lg uppercase italic">VOLT_TECH</a>
    <nav class="hidden md:flex gap-gutter items-center">
        <a href="{{ route('shop') }}">Shop</a>
        <a href="{{ route('track.order') }}">Track Order</a>
        <a href="{{ route('cart.index') }}">Cart</a>
        @auth
            <div class="flex items-center gap-2">
                <span class="bg-primary-container border-2 border-black px-3 py-1 font-bold">
                    {{ auth()->user()->name ?? auth()->user()->email }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-error text-on-error border-2 border-black px-3 py-1 text-xs uppercase">
                        Logout
                    </button>
                </form>
            </div>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </nav>
</header>
```

---

## 🚀 Execution & Verification Commands

1. **Run Migrations**:
   ```bash
   php artisan migrate
   ```

2. **Start Development Server**:
   ```bash
   php artisan serve
   ```

3. **Start Asset Compiler**:
   ```bash
   npm run dev
   ```
