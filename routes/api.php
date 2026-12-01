<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\PasskeyController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\ProductVariantController;
use App\Http\Controllers\Api\ProductCollectionController;
use App\Http\Controllers\Api\ProductLaunchController;
use App\Http\Controllers\Api\PromotionController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\DiscountController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\BarcodeController;
use App\Http\Controllers\Api\StockAlertController;
use App\Http\Controllers\Api\StockTransactionController;
use App\Http\Controllers\Api\InventoryCountController;
use App\Http\Controllers\Api\InventoryCountItemController;
use App\Http\Controllers\Api\Admin\ProductLaunchAdminController;
use App\Http\Controllers\Api\Admin\DiscountAdminController;

// ═══════════════════════════════════════════════════════════
// PUBLIC STOREFRONT — no auth
// ═══════════════════════════════════════════════════════════

Route::get('/products/facets', [ProductController::class, 'facets']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/products/{product}/variants', [ProductVariantController::class, 'index']); // public!

Route::get('/categories/tree', [CategoryController::class, 'tree']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

Route::get('/brands', [BrandController::class, 'index']);
Route::get('/brands/{brand}', [BrandController::class, 'show']);

Route::get('/products/{productId}/images', [ProductImageController::class, 'index']);
Route::get('/product-images/{product_image}', [ProductImageController::class, 'show']);

Route::prefix('collections')->group(function () {
    Route::get('new-arrivals', [ProductCollectionController::class, 'newArrivals']);
    Route::get('best-sellers', [ProductCollectionController::class, 'bestSellers']);
    Route::get('trending',     [ProductCollectionController::class, 'trending']);
    Route::get('featured',     [ProductCollectionController::class, 'featured']);
});

Route::prefix('launches')->group(function () {
    Route::get('current',  [ProductLaunchController::class, 'current']);
    Route::get('upcoming', [ProductLaunchController::class, 'upcoming']);
});

Route::prefix('promotions')->group(function () {
    Route::get('banners', [PromotionController::class, 'banners']);
    Route::get('deals',   [PromotionController::class, 'deals']);
    Route::get('product-discounts/{product}', [PromotionController::class, 'productDiscounts']);
});

// ═══════════════════════════════════════════════════════════
// CUSTOMER AUTH — public (token-based, no prefix)
// ═══════════════════════════════════════════════════════════

Route::prefix('customers')->group(function () {
    Route::post('register', [CustomerAuthController::class, 'register']);
    Route::post('login',    [CustomerAuthController::class, 'login'])->middleware('throttle:customer-login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [CustomerAuthController::class, 'logout']);
        Route::get('me',      [CustomerAuthController::class, 'me']);
        Route::put('me',      [CustomerAuthController::class, 'updateProfile']);
    });
});

// ═══════════════════════════════════════════════════════════
// ADMIN — everything under the secret prefix
// ═══════════════════════════════════════════════════════════

Route::middleware(['auth:sanctum', 'role:super_admin,admin1,admin2', 'hide.admin'])
    ->group(function () {
        Route::apiResource('users', UserController::class);
        // ... etc
    });
Route::prefix(config('admin.route_prefix'))->group(function () {

    // ─── Public within the prefix: admin login ────────────
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:admin-login');

    Route::middleware('web')->group(function () {
        Route::post('/passkeys/authentication/options', [PasskeyController::class, 'authenticationOptions'])
            ->middleware('throttle:admin-login');
        Route::post('/passkeys/authentication', [PasskeyController::class, 'authenticate'])
            ->middleware('throttle:admin-login');
    });

    // ─── Authenticated admin routes ───────────────────────
    Route::middleware(['auth:sanctum', 'role:super_admin,admin1,admin2,admin2'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);

        Route::middleware('web')->group(function () {
            Route::get('/passkeys', [PasskeyController::class, 'index']);
            Route::post('/passkeys/options', [PasskeyController::class, 'registrationOptions']);
            Route::post('/passkeys', [PasskeyController::class, 'register']);
            Route::delete('/passkeys/{id}', [PasskeyController::class, 'destroy']);
        });
    });

    // ─── Admin full CRUD (super_admin + admin1) ───────────
    Route::middleware(['auth:sanctum', 'role:super_admin,admin1'])->group(function () {

        // Products
        Route::post('/products', [ProductController::class, 'store']);
        Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);
        Route::patch('/products/{product}/toggle-active', [ProductController::class, 'toggleActive']);
        Route::post('/products/{id}/restore', [ProductController::class, 'restore']);

        // Categories
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::match(['put', 'patch'], '/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
        Route::patch('/categories/{category}/toggle-active', [CategoryController::class, 'toggleActive']);
        Route::post('/categories/{id}/restore', [CategoryController::class, 'restore']);

        // Brands
        Route::post('/brands', [BrandController::class, 'store']);
        Route::match(['put', 'patch'], '/brands/{brand}', [BrandController::class, 'update']);
        Route::delete('/brands/{brand}', [BrandController::class, 'destroy']);
        Route::patch('/brands/{brand}/toggle-active', [BrandController::class, 'toggleActive']);
        Route::post('/brands/{id}/restore', [BrandController::class, 'restore']);

        // Images
        Route::post('/products/{productId}/images', [ProductImageController::class, 'store']);
        Route::delete('/products/{productId}/images/{product_image}', [ProductImageController::class, 'destroy']);
        Route::patch('/products/{productId}/images/{product_image}/primary', [ProductImageController::class, 'setPrimary']);
        Route::post('/products/{productId}/images/reorder', [ProductImageController::class, 'reorder']);

        // Variants (mutations)
        Route::post('/products/{product}/variants', [ProductVariantController::class, 'store']);
        Route::put('/products/{product}/variants/{productVariant}', [ProductVariantController::class, 'update']);
        Route::delete('/products/{product}/variants/{productVariant}', [ProductVariantController::class, 'destroy']);
        Route::patch('/products/{product}/variants/{productVariant}/toggle-active', [ProductVariantController::class, 'toggleActive']);
        Route::post('/products/{product}/variants/{productVariant}/restore', [ProductVariantController::class, 'restore']);

        // Suppliers, warehouses, discounts
        Route::apiResource('suppliers', SupplierController::class);
        Route::patch('suppliers/{supplier}/toggle-active', [SupplierController::class, 'toggleActive']);
        Route::patch('suppliers/{supplier}/toggle-preferred', [SupplierController::class, 'togglePreferred']);
        Route::post('suppliers/{id}/restore', [SupplierController::class, 'restore']);

        Route::apiResource('warehouses', WarehouseController::class);
        Route::patch('warehouses/{warehouse}/toggle-active', [WarehouseController::class, 'toggleActive']);
        Route::patch('warehouses/{warehouse}/toggle-primary', [WarehouseController::class, 'togglePrimary']);
        Route::post('warehouses/{id}/restore', [WarehouseController::class, 'restore']);

        Route::apiResource('discounts', DiscountController::class);
        Route::patch('discounts/{discount}/toggle-active', [DiscountController::class, 'toggleActive']);
        Route::post('discounts/{id}/restore', [DiscountController::class, 'restore']);

        Route::prefix('admin/launches')->group(function () {
            Route::get('/',              [ProductLaunchAdminController::class, 'index']);
            Route::post('/',             [ProductLaunchAdminController::class, 'store']);
            Route::get('/{launch}',      [ProductLaunchAdminController::class, 'show']);
            Route::put('/{launch}',      [ProductLaunchAdminController::class, 'update']);
            Route::delete('/{launch}',   [ProductLaunchAdminController::class, 'destroy']);
            Route::post('/{id}/restore', [ProductLaunchAdminController::class, 'restore']);
            Route::patch('/{launch}/toggle-active', [ProductLaunchAdminController::class, 'toggleActive']);
        });

        Route::apiResource('admin/discounts', DiscountAdminController::class);
    });

    // ─── Admin view-only (super_admin, admin1, admin2) ────
    Route::middleware(['auth:sanctum', 'role:super_admin,admin1,admin2'])->group(function () {
        Route::apiResource('users', UserController::class);
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive']);

        Route::get('barcodes/lookup', [BarcodeController::class, 'lookup']);
        Route::post('scan', [BarcodeController::class, 'scan']);
        Route::apiResource('barcodes', BarcodeController::class);

        Route::apiResource('stock-alerts', StockAlertController::class);
        Route::apiResource('inventory-counts', InventoryCountController::class);
        Route::apiResource('inventory-count-items', InventoryCountItemController::class);
        Route::apiResource('stock-transactions', StockTransactionController::class);
        Route::apiResource('customers', CustomerController::class);
    });
});
