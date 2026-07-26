<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository
{
    public function getFilteredProducts(array $filters, int $perPage = 12)
    {
        $query = Product::query()->where('is_active', true);

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['category'])) {
            $categories = is_array($filters['category']) ? array_filter($filters['category']) : [$filters['category']];
            if (!empty($categories)) {
                $query->whereHas('categories', function($q) use ($categories) {
                    $q->whereIn('categories.id', $categories)
                      ->orWhereIn('categories.slug', $categories);
                });
            }
        }

        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findBySlug(string $slug)
    {
        return Product::with(['categories', 'reviews' => function($q) {
            $q->latest();
        }, 'reviews.user'])->where('slug', $slug)->firstOrFail();
    }

    public function getRelatedProducts(int $productId, int $limit = 4)
    {
        $currentProduct = Product::with('categories')->find($productId);
        if (!$currentProduct) {
            return Product::where('id', '!=', $productId)->latest()->take($limit)->get();
        }

        $categoryIds = $currentProduct->categories->pluck('id')->toArray();
        $nameLower = strtolower($currentProduct->name . ' ' . $currentProduct->description);

        // Hardware functionality keyword matching
        $keywords = ['keyboard', 'key', 'mouse', 'headset', 'headphone', 'earbuds', 'buds', 'gpu', 'rtx', 'tower', 'mic', 'caster', 'watch', 'mat'];
        $matchedKeyword = null;
        foreach ($keywords as $kw) {
            if (str_contains($nameLower, $kw)) {
                $matchedKeyword = $kw;
                if (in_array($kw, ['headset', 'headphone', 'earbuds', 'buds'])) {
                    $matchedKeyword = 'head';
                }
                if (in_array($kw, ['keyboard', 'key'])) {
                    $matchedKeyword = 'key';
                }
                break;
            }
        }

        // Candidates pool
        $allCandidates = Product::with('categories')
            ->where('id', '!=', $productId)
            ->where('is_active', true)
            ->get();

        // Calculate relevance score
        $ranked = $allCandidates->map(function ($candidate) use ($categoryIds, $matchedKeyword) {
            $score = 0;
            $candNameLower = strtolower($candidate->name . ' ' . $candidate->description);

            // 1. Same functionality / hardware type match (Highest Priority)
            if ($matchedKeyword && str_contains($candNameLower, $matchedKeyword)) {
                $score += 50;
            }

            // 2. Shared categories match
            $candCatIds = $candidate->categories->pluck('id')->toArray();
            $sharedCats = array_intersect($categoryIds, $candCatIds);
            $score += (count($sharedCats) * 10);

            $candidate->relevance_score = $score;
            return $candidate;
        })
        ->sortByDesc('relevance_score')
        ->take($limit)
        ->values();

        return $ranked;
    }

    public function findById(int $id)
    {
        return Product::findOrFail($id);
    }
}
