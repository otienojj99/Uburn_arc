<?php

namespace App\Services;

use App\Models\ProductItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductService
{
    /**
     * Get paginated products with filters.
     */

    public function getPaginated(array $filters = [], int $perPage = 25)
    {
        $query = ProductItem::with([
            'category',
            'brand',
            'primarySupplier',
            'primaryWarehouse',
            'images',
            'variants',
        ])
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'ilike', "%{$search}%")
                        ->orWhere('sku', 'ilike', "%{$search}%")
                        ->orWhere('barcode', 'ilike', "%{$search}%")
                        ->orWhere('short_description', 'ilike', "%{$search}%");
                });
            })
            ->when($filters['category_id'] ?? null, fn($q, $catId) => $q->where('category_id', $catId))
            ->when($filters['brand_id'] ?? null, fn($q, $brandId) => $q->where('brand_id', $brandId))
            ->when($filters['is_active'] ?? null, fn($q, $active) => $q->where('is_active', $active))
            ->when($filters['min_price'] ?? null, fn($q, $price) => $q->where('selling_price', '>=', $price))
            ->when($filters['max_price'] ?? null, fn($q, $price) => $q->where('selling_price', '<=', $price))
            ->when($filters['low_stock'] ?? false, fn($q) => $q->lowStock())
            ->when($filters['out_of_stock'] ?? false, fn($q) => $q->outOfStock())
            ->when($filters['trashed'] ?? false, fn($q) => $q->onlyTrashed());

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Create a new product.
     */

    public function create(array $data): ProductItem
    {
        // Auto-generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Ensure unique slug by appending random suffix if needed

        $originalSlug = $data['slug'];
        $count = 1;

        while (ProductItem::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $count++;
        }

        $product = ProductItem::create($data);
        return $product;
    }

    /**
     * Update an existing product.
     */

    public function update(ProductItem $product, array $data): ProductItem
    {
        // Handle slug regeneration only if name changed and slug not provided

        if (empty($data['slug']) && isset($data['name']) && $data['name'] != $product->name) {
            $data['slug'] = Str::slug($data['name']);
            // Check uniqueness and adjust
            $originalSlug = $data['slug'];
            $count = 1;
            while (ProductItem::where('slug', $data['slug'])->where('id', '!=', $product->id)->exists()) {
                $data['slug'] = $originalSlug . '-' . $count++;
            }
        }
        $product->update($data);

        return $product;
    }

    /**
     * Soft delete a product.
     */

    public function delete(ProductItem $product): bool
    {
        // Optionally check if product has sales/purchase references
        if ($product->saleItems()->exists() || $product->purchaseItems()->exists()) {
            throw new \Exception('Cannot delete product with associated sales or purchases.');
        }
        return $product->delete();
    }

    /**
     * Restore a soft-deleted product.
     */

    public function restore(int $id): bool
    {
        $product = ProductItem::onlyTrashed()->findOrFail($id);
        return $product->restore();
    }

    /**
     * Toggle active status.
     */

    public function toggleActive(ProductItem $product): bool
    {
        $product->is_active = !$product->is_active;
        return $product->save();
    }

    public function getFacets(): array
    {
        $colors = DB::table('product_variants')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->selectRaw("attributes->>'color' as value")
            ->whereRaw("attributes->>'color' IS NOT NULL")
            ->whereRaw("attributes->>'color' <> ''")
            ->distinct()
            ->orderBy('value')
            ->pluck('value');


        $sizes = DB::table('product_variants')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->selectRaw("attributes->>'size' as value")
            ->whereRaw("attributes->>'size' IS NOT NULL")
            ->whereRaw("attributes->>'size' <> ''")
            ->distinct()
            ->orderBy('value')
            ->pluck('value');

        $range = DB::table('product_items')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->selectRaw('MIN(selling_price) as min, MAX(selling_price) as max')
            ->first();


        return [
            'colors' => $colors,
            'sizes'  => $sizes,
            'price_range' => [
                'min' => (int) ($range->min ?? 0),
                'max' => (int) ($range->max ?? 0),
            ]
        ];
    }
}
