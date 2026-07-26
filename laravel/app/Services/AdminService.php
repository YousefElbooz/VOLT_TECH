<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;
use App\Repositories\ActivityLogRepository;
use App\Repositories\ReviewRepository;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class AdminService
{
    protected $productRepository;
    protected $orderRepository;
    protected $userRepository;
    protected $activityLogRepository;
    protected $reviewRepository;

    public function __construct(
        ProductRepository $productRepository,
        OrderRepository $orderRepository,
        UserRepository $userRepository,
        ActivityLogRepository $activityLogRepository,
        ReviewRepository $reviewRepository
    ) {
        $this->productRepository = $productRepository;
        $this->orderRepository = $orderRepository;
        $this->userRepository = $userRepository;
        $this->activityLogRepository = $activityLogRepository;
        $this->reviewRepository = $reviewRepository;
    }

    public function getDashboardData(): array
    {
        $totalRevenue = $this->orderRepository->getTotalRevenue();
        $activeOrdersCount = $this->orderRepository->getActiveOrdersCount();
        $lowStockCount = Product::where('stock', '<', 10)->count();
        $salesLast7Days = $this->orderRepository->getSalesLast7Days();

        $maxSales = $salesLast7Days->max('total');
        if ($maxSales <= 0) {
            $maxSales = 100;
        }

        $recentOrders = $this->orderRepository->getRecentOrders(10);

        return compact(
            'totalRevenue',
            'activeOrdersCount',
            'lowStockCount',
            'salesLast7Days',
            'maxSales',
            'recentOrders'
        );
    }

    public function getInventoryProducts()
    {
        return Product::with('categories')
            ->orderBy('stock', 'asc')
            ->get();
    }

    public function updateProductStock(int $id, int $stock)
    {
        $product = $this->productRepository->findById($id);
        $product->update(['stock' => $stock]);

        ActivityLog::log('STOCK_UPDATE', "Stock updated for '{$product->name}' to {$stock} units.");

        return $product;
    }

    public function getPaginatedOrders(int $perPage = 15)
    {
        return $this->orderRepository->getPaginatedOrders($perPage);
    }

    public function updateOrderStatus(int $id, string $status, ?float $refundedInput = null)
    {
        $order = $this->orderRepository->findById($id);

        $refundedAmount = $refundedInput !== null ? $refundedInput : (float) $order->refunded_amount;

        if ($status === 'CANCELLED' && $refundedInput === null && $order->refunded_amount == 0) {
            $refundedAmount = (float) $order->total_amount;
        }

        $updatedOrder = $this->orderRepository->updateStatus($order, $status, $refundedAmount);

        ActivityLog::log('ORDER_STATUS_UPDATE', "Order #{$order->tracking_reference} status updated to {$status}. Refunded: \${$refundedAmount}");

        return $updatedOrder;
    }

    public function getCustomers()
    {
        return $this->userRepository->getCustomersList();
    }

    public function getVaultProducts(?string $search = null)
    {
        $query = Product::with('categories');

        if (!empty($search)) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        return $query->latest()->get();
    }

    public function replaceAsset(int $id, array $data, $imageFile = null)
    {
        $product = $this->productRepository->findById($id);

        if ($imageFile) {
            $extension = $imageFile->getClientOriginalExtension();
            $filename = Str::slug($product->name) . '-' . $product->id . '.' . $extension;

            $path = $imageFile->storeAs('products', $filename, 'public');
            $newPath = '/storage/' . $path;

            $product->update(['image' => $newPath]);

            ActivityLog::log('ASSET_REPLACED', "Replaced asset for product '{$product->name}' at '{$newPath}'.");

            return ['success' => true, 'path' => $newPath, 'message' => "ASSET FOR '{$product->name}' REPLACED SUCCESSFULLY AT '{$newPath}'!"];
        }

        if (!empty($data['image_url'])) {
            $product->update(['image' => $data['image_url']]);

            ActivityLog::log('ASSET_REPLACED', "Updated asset URL for product '{$product->name}'.");

            return ['success' => true, 'path' => $data['image_url'], 'message' => "ASSET URL FOR '{$product->name}' UPDATED SUCCESSFULLY!"];
        }

        return ['success' => false, 'message' => 'PLEASE SELECT AN IMAGE FILE OR ENTER A VALID ASSET URL.'];
    }

    public function getProductsIndexData(?int $editId = null): array
    {
        $this->ensureDefaultCategoriesExist();

        $products = Product::with('categories')->latest()->paginate(15);
        $categories = Category::all();

        $editProduct = null;
        if ($editId) {
            $editProduct = Product::with('categories')->find($editId);
        }

        return compact('products', 'categories', 'editProduct');
    }

    public function storeProduct(array $data, $imageFile = null)
    {
        $imagePath = null;

        if ($imageFile) {
            $path = $imageFile->store('products', 'public');
            $imagePath = '/storage/' . $path;
        } elseif (!empty($data['image_url'])) {
            $imagePath = $data['image_url'];
        }

        $slug = Str::slug($data['name']) . '-' . rand(100, 999);

        $product = Product::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? 'HIGH VOLTAGE PERFORMANCE UNIT.',
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $imagePath ?? 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=400&q=80',
            'is_active' => true,
        ]);

        $categoryIds = array_filter(array_unique((array) ($data['categories'] ?? [])));
        if (!empty($categoryIds)) {
            $product->categories()->sync($categoryIds);
        }

        ActivityLog::log('PRODUCT_CREATED', "Created new product '{$product->name}' with price \${$product->price}.");

        return $product;
    }

    public function updateProduct(array $data, $imageFile = null, int $id)
    {
        $product = $this->productRepository->findById($id);

        $imagePath = $product->image;

        if ($imageFile) {
            $extension = $imageFile->getClientOriginalExtension();
            $filename = Str::slug($data['name']) . '-' . $product->id . '.' . $extension;
            $path = $imageFile->storeAs('products', $filename, 'public');
            $imagePath = '/storage/' . $path;
        } elseif (!empty($data['image_url'])) {
            $imagePath = $data['image_url'];
        }

        $product->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? $product->description,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $imagePath,
        ]);

        $categoryIds = array_filter(array_unique((array) ($data['categories'] ?? [])));
        $product->categories()->sync($categoryIds);

        ActivityLog::log('PRODUCT_UPDATED', "Updated product '{$product->name}' details.");

        return $product;
    }

    public function toggleProductVisibility(int $id)
    {
        $product = $this->productRepository->findById($id);
        $newStatus = !$product->is_active;
        $product->update(['is_active' => $newStatus]);

        $statusStr = $newStatus ? 'ACTIVE (VISIBLE)' : 'HIDDEN (DEACTIVATED)';
        ActivityLog::log('PRODUCT_STATUS_TOGGLED', "Product '{$product->name}' set to {$statusStr}.");

        return $product;
    }

    public function deleteProduct(int $id): string
    {
        $product = $this->productRepository->findById($id);
        $name = $product->name;
        $product->delete();

        ActivityLog::log('PRODUCT_DELETED', "Deleted product '{$name}'.");

        return $name;
    }

    public function getActivityLogData(array $filters): array
    {
        $logs = $this->activityLogRepository->getFilteredLogs($filters, 15);
        $totalRequests24H = $this->activityLogRepository->getTotalRequests24H();
        $failureRate = $this->activityLogRepository->getFailureRate();
        $eventTypes = $this->activityLogRepository->getDistinctEventTypes();

        return compact('logs', 'totalRequests24H', 'failureRate', 'eventTypes');
    }

    public function getReviewsIndexData(int $perPage = 15): array
    {
        $reviews = $this->reviewRepository->getBadReviews($perPage);
        $badCount = Review::where('rating', '<=', 3)->count();
        $avgGlobalRating = Review::avg('rating') ?? 5.0;

        return compact('reviews', 'badCount', 'avgGlobalRating');
    }

    public function exportActivityCsv()
    {
        $fileName = 'volt_tech_activity_log_' . date('Y-m-d_H-i') . '.csv';
        $logs = $this->activityLogRepository->getAllLogs();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Timestamp', 'Event_Type', 'User', 'Details', 'IP_Address', 'User_Agent'];

        $callback = function() use($logs, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($logs as $log) {
                $userName = $log->user ? ($log->user->name ?: $log->user->email) : 'SYSTEM / GUEST';
                fputcsv($file, [
                    $log->id,
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->action,
                    $userName,
                    $log->details,
                    $log->ip_address,
                    $log->user_agent
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function ensureDefaultCategoriesExist()
    {
        $defaultCategories = [
            ['name' => 'Gaming', 'slug' => 'gaming'],
            ['name' => 'Audio', 'slug' => 'audio'],
            ['name' => 'Mobile', 'slug' => 'mobile'],
            ['name' => 'Computing', 'slug' => 'computing'],
            ['name' => 'Accessories', 'slug' => 'accessories'],
        ];

        foreach ($defaultCategories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], ['name' => $cat['name']]);
        }
    }
}
