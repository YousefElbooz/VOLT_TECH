<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

$urlsFile = 'E:/Projects/penta_shop/Docs/image_urls.txt';
$urls = file($urlsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if (!Storage::disk('public')->exists('products')) {
    Storage::disk('public')->makeDirectory('products');
}

$localImages = [];
foreach ($urls as $index => $url) {
    try {
        $contents = file_get_contents($url);
        if ($contents) {
            $filename = 'products/image_' . ($index + 1) . '.jpg';
            Storage::disk('public')->put($filename, $contents);
            $localImages[] = $filename;
            echo "Downloaded: $filename\n";
        }
    } catch (\Exception $e) {
        echo "Failed to download $url: " . $e->getMessage() . "\n";
    }
}

// Update existing products with random local images
$products = Product::all();
foreach ($products as $product) {
    $product->image = $localImages[array_rand($localImages)];
    $product->save();
}

echo "All done!\n";
