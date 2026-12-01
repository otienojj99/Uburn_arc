<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductItem;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RemainingSneakersSeeder extends Seeder
{
    private array $sizes = [
        ['label' => 'US 7 / EU 40',  'adjust' => 0],
        ['label' => 'US 8 / EU 41',  'adjust' => 0],
        ['label' => 'US 9 / EU 42',  'adjust' => 0],
        ['label' => 'US 10 / EU 43', 'adjust' => 0],
        ['label' => 'US 11 / EU 44', 'adjust' => 500],
        ['label' => 'US 12 / EU 45', 'adjust' => 500],
    ];

    private array $brandNames = [
        'Nike',
        'Adidas',
        'Puma',
        'New Balance',
        'Reebok',
        'Vans',
        'Converse',
        'DC Shoes',
        'Supra',
        'Fila',
        'ASICS',
        'Veja',
        'Common Projects',
        'Gucci',
        'Alexander McQueen',
        'Saint Laurent',
        'Balenciaga',
        'Keds',
        'Superga',
        'Skechers',
        'TOMS',
    ];

    public function run(): void
    {
        $brands = [];
        foreach ($this->brandNames as $name) {
            $brands[$name] = Brand::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true]
            );
        }

        $catalog = [
            'mid-top-sneakers' => [
                // ═══ Already exist from MidTopProductSeeder — SKUs match, they'll be skipped ═══
                ['sku' => 'SNK-NIK-DUNK-MID',    'name' => 'Nike Dunk Mid',           'brand' => 'Nike',   'price' => 13500, 'colors' => ['White', 'Black', 'Grey']],
                ['sku' => 'SNK-NIK-AF1-MID-07',  'name' => "Nike Air Force 1 Mid '07", 'brand' => 'Nike',   'price' => 14000, 'colors' => ['White', 'Black']],
                ['sku' => 'SNK-ADI-FORUM-MID',   'name' => 'Adidas Forum Mid',        'brand' => 'Adidas', 'price' => 12500, 'colors' => ['White', 'Blue']],
                ['sku' => 'SNK-PUM-REBOUND-MID', 'name' => 'Puma Rebound Mid',        'brand' => 'Puma',   'price' => 7500,  'colors' => ['White', 'Black']],
                ['sku' => 'SNK-VANS-SK8-MID',    'name' => 'Vans Sk8-Mid',            'brand' => 'Vans',   'price' => 7500,  'colors' => ['Black', 'White']],
            ],

            'chunky-sneakers' => [
                ['sku' => 'SNK-NB-9060',          'name' => 'New Balance 9060',      'brand' => 'New Balance', 'price' => 16500, 'colors' => ['White', 'Grey']],
                ['sku' => 'SNK-FIL-DISRUPTOR-II', 'name' => 'Fila Disruptor II',     'brand' => 'Fila',        'price' => 8500,  'colors' => ['White', 'Black']],
                ['sku' => 'SNK-ADI-OZWEEGO',      'name' => 'Adidas Ozweego',        'brand' => 'Adidas',      'price' => 10500, 'colors' => ['White', 'Black', 'Grey']],
                ['sku' => 'SNK-NIK-M2K-TEKNO',    'name' => 'Nike M2K Tekno',        'brand' => 'Nike',        'price' => 11500, 'colors' => ['White', 'Grey']],
                ['sku' => 'SNK-PUM-RS-X',         'name' => 'Puma RS-X',             'brand' => 'Puma',        'price' => 10000, 'colors' => ['White', 'Blue', 'Red']],
            ],

            'classic-sneakers' => [
                ['sku' => 'SNK-ADI-SUPERSTAR',       'name' => 'Adidas Superstar',               'brand' => 'Adidas',   'price' => 9000,  'colors' => ['White', 'Black']],
                ['sku' => 'SNK-ADI-STAN-SMITH',      'name' => 'Adidas Stan Smith',              'brand' => 'Adidas',   'price' => 9500,  'colors' => ['White', 'Green']],
                ['sku' => 'SNK-NIK-CORTEZ',          'name' => 'Nike Cortez',                    'brand' => 'Nike',     'price' => 10000, 'colors' => ['White', 'Black', 'Red']],
                ['sku' => 'SNK-PUM-SUEDE-CLASSIC',   'name' => 'Puma Suede Classic',             'brand' => 'Puma',     'price' => 7500,  'colors' => ['Black', 'Red']],
                ['sku' => 'SNK-CON-CHUCK-TAYLOR',    'name' => 'Converse Chuck Taylor All Star', 'brand' => 'Converse', 'price' => 7000,  'colors' => ['Black', 'White', 'Red']],
            ],

            'retro-sneakers' => [
                ['sku' => 'SNK-NB-574',              'name' => 'New Balance 574',       'brand' => 'New Balance', 'price' => 11000, 'colors' => ['Grey', 'Black', 'Navy']],
                ['sku' => 'SNK-ADI-SL-72',           'name' => 'Adidas SL 72',          'brand' => 'Adidas',      'price' => 10500, 'colors' => ['White', 'Blue']],
                ['sku' => 'SNK-NIK-P-6000',          'name' => 'Nike P-6000',           'brand' => 'Nike',        'price' => 11500, 'colors' => ['White', 'Silver']],
                ['sku' => 'SNK-ASC-GEL-1130',        'name' => 'ASICS GEL-1130',        'brand' => 'ASICS',       'price' => 12500, 'colors' => ['White', 'Grey']],
                ['sku' => 'SNK-ADI-GAZELLE',         'name' => 'Adidas Gazelle',        'brand' => 'Adidas',      'price' => 10500, 'colors' => ['Green', 'Black', 'White']],
            ],

            'minimalist-sneakers' => [
                ['sku' => 'SNK-ADI-ADVANTAGE-2',      'name' => 'Adidas Advantage 2.0',           'brand' => 'Adidas',          'price' => 7500,  'colors' => ['White', 'Black']],
                ['sku' => 'SNK-REEBOK-CLUB-C85',      'name' => 'Reebok Club C 85',               'brand' => 'Reebok',          'price' => 8500,  'colors' => ['White', 'Green']],
                ['sku' => 'SNK-NIK-KILLSHOT-2',       'name' => 'Nike Killshot 2',                'brand' => 'Nike',            'price' => 10500, 'colors' => ['White', 'Gum']],
                ['sku' => 'SNK-VEJ-CAMPO',            'name' => 'Veja Campo',                     'brand' => 'Veja',            'price' => 15500, 'colors' => ['White', 'Black']],
                ['sku' => 'SNK-CP-ACHILLES-LOW',      'name' => 'Common Projects Achilles Low',   'brand' => 'Common Projects', 'price' => 45000, 'colors' => ['White', 'Black']],
            ],

            'canvas-sneakers' => [
                ['sku' => 'SNK-CON-CHUCK-70-LOW-NA',  'name' => 'Converse Chuck 70 Low',                    'brand' => 'Converse', 'price' => 9500, 'colors' => ['Black', 'Cream']],
                ['sku' => 'SNK-VANS-AUTHENTIC',       'name' => 'Vans Authentic',                           'brand' => 'Vans',     'price' => 6500, 'colors' => ['White', 'Black', 'Red']],
                ['sku' => 'SNK-KED-CHAMPION',         'name' => 'Keds Champion',                            'brand' => 'Keds',     'price' => 6000, 'colors' => ['White', 'Navy']],
                ['sku' => 'SNK-SPR-2750',             'name' => 'Superga 2750',                             'brand' => 'Superga',  'price' => 7500, 'colors' => ['White', 'Black']],
                ['sku' => 'SNK-CON-CHUCK-70-LOW',     'name' => 'Converse Chuck Taylor All Star Low',       'brand' => 'Converse', 'price' => 7000, 'colors' => ['Black', 'White', 'Red']],
            ],

            'leather-sneakers' => [
                ['sku' => 'SNK-NIK-AF1-07',        'name' => "Nike Air Force 1 '07",       'brand' => 'Nike',     'price' => 12000, 'colors' => ['White', 'Black']],
                ['sku' => 'SNK-ADI-STAN-SMITH',    'name' => 'Adidas Stan Smith',          'brand' => 'Adidas',   'price' => 9500,  'colors' => ['White', 'Green']],
                ['sku' => 'SNK-REEBOK-CLUB-C85',   'name' => 'Reebok Club C 85',           'brand' => 'Reebok',   'price' => 8500,  'colors' => ['White', 'Green']],
                ['sku' => 'SNK-NIK-CV-LOW',        'name' => 'Nike Court Vision Low',      'brand' => 'Nike',     'price' => 8500,  'colors' => ['White', 'Black']],
                ['sku' => 'SNK-ADI-ADVANTAGE',     'name' => 'Adidas Advantage',           'brand' => 'Adidas',   'price' => 7000,  'colors' => ['White', 'Black']],
            ],

            'slip-on-sneakers' => [
                ['sku' => 'SNK-VAN-CLASSIC-SLIP-ON',    'name' => 'Vans Classic Slip-On',       'brand' => 'Vans',     'price' => 7000,  'colors' => ['Black', 'White', 'Checkerboard']],
                ['sku' => 'SNK-SKE-SUMMITS',            'name' => 'Skechers Summits',           'brand' => 'Skechers', 'price' => 6500,  'colors' => ['Black', 'Navy']],
                ['sku' => 'SNK-TOM-ALPARGATA',          'name' => 'TOMS Alpargata',             'brand' => 'TOMS',     'price' => 7500,  'colors' => ['Black', 'Grey']],
                ['sku' => 'SNK-SKE-GO-WALK-FLEX',       'name' => 'Skechers GO WALK Flex',      'brand' => 'Skechers', 'price' => 8000,  'colors' => ['Black', 'Grey', 'Navy']],
                ['sku' => 'SNK-ADI-LITE-RACER-ADAPT',   'name' => 'Adidas Lite Racer Adapt',    'brand' => 'Adidas',   'price' => 7000,  'colors' => ['Black', 'White']],
            ],

            'platform-sneakers' => [
                ['sku' => 'SNK-CON-CHUCK-LIFT',           'name' => 'Converse Chuck Taylor All Star Lift', 'brand' => 'Converse', 'price' => 9500,  'colors' => ['White', 'Black']],
                ['sku' => 'SNK-PUM-MAYZE',                'name' => 'Puma Mayze',                          'brand' => 'Puma',     'price' => 10000, 'colors' => ['White', 'Pink', 'Black']],
                ['sku' => 'SNK-ADI-NIZZA-PLATFORM',       'name' => 'Adidas Nizza Platform',               'brand' => 'Adidas',   'price' => 8500,  'colors' => ['White', 'Black']],
                ['sku' => 'SNK-VAN-OLD-SKOOL-STACKFORM',  'name' => 'Vans Old Skool Stackform',            'brand' => 'Vans',     'price' => 9500,  'colors' => ['Black', 'White']],
                ['sku' => 'SNK-SPR-2790',                 'name' => 'Superga 2790',                        'brand' => 'Superga',  'price' => 8500,  'colors' => ['White', 'Black']],
            ],

            'skate-sneakers' => [
                ['sku' => 'SNK-VANS-OLD-SKOOL',      'name' => 'Vans Old Skool',        'brand' => 'Vans',     'price' => 8000,  'colors' => ['Black', 'Navy']],
                ['sku' => 'SNK-NIK-SB-CHRON-2',      'name' => 'Nike SB Chron 2',       'brand' => 'Nike',     'price' => 9500,  'colors' => ['Black', 'White', 'Grey']],
                ['sku' => 'SNK-NIK-SB-DUNK-LOW',     'name' => 'Nike SB Dunk Low',      'brand' => 'Nike',     'price' => 13500, 'colors' => ['Black', 'White', 'Red', 'Green']],
                ['sku' => 'SNK-ADI-BUSENITZ',        'name' => 'Adidas Busenitz',       'brand' => 'Adidas',   'price' => 10500, 'colors' => ['Black', 'White']],
                ['sku' => 'SNK-DC-COURT-GRAFFIK',    'name' => 'DC Court Graffik',      'brand' => 'DC Shoes', 'price' => 7500,  'colors' => ['Black', 'White', 'Grey']],
            ],

            'fashion-sneakers' => [
                ['sku' => 'SNK-NIK-DUNK-LOW',        'name' => 'Nike Dunk Low',         'brand' => 'Nike',        'price' => 13000, 'colors' => ['White', 'Black', 'Grey']],
                ['sku' => 'SNK-ADI-SAMBA-OG',        'name' => 'Adidas Samba OG',       'brand' => 'Adidas',      'price' => 11000, 'colors' => ['White', 'Black']],
                ['sku' => 'SNK-PUM-PALERMO',         'name' => 'Puma Palermo',          'brand' => 'Puma',        'price' => 8500,  'colors' => ['White', 'Green']],
                ['sku' => 'SNK-NB-530',              'name' => 'New Balance 530',       'brand' => 'New Balance', 'price' => 11500, 'colors' => ['White', 'Silver']],
                ['sku' => 'SNK-ASC-GEL-KAYANO-14',   'name' => 'ASICS GEL-Kayano 14',   'brand' => 'ASICS',       'price' => 16500, 'colors' => ['White', 'Silver', 'Blue']],
            ],

            'lifestyle-sneakers' => [
                ['sku' => 'SNK-NIK-AIR-MAX-90',      'name' => 'Nike Air Max 90',          'brand' => 'Nike',        'price' => 14000, 'colors' => ['White', 'Black', 'Red']],
                ['sku' => 'SNK-ADI-CAMPUS-00S',      'name' => 'Adidas Campus 00s',        'brand' => 'Adidas',      'price' => 11500, 'colors' => ['Black', 'Grey']],
                ['sku' => 'SNK-NB-2002R',            'name' => 'New Balance 2002R',        'brand' => 'New Balance', 'price' => 15500, 'colors' => ['Grey', 'Black', 'Navy']],
                ['sku' => 'SNK-ASC-GEL-NYC',         'name' => 'ASICS GEL-NYC',            'brand' => 'ASICS',       'price' => 14500, 'colors' => ['White', 'Silver']],
                ['sku' => 'SNK-ADI-ULTRABOOST-5',    'name' => 'Adidas Ultraboost 5',      'brand' => 'Adidas',      'price' => 19500, 'colors' => ['Black', 'White', 'Blue']],
            ],

            'designer-sneakers' => [
                ['sku' => 'SNK-GUC-ACE',             'name' => 'Gucci Ace',                       'brand' => 'Gucci',             'price' => 65000, 'colors' => ['White', 'Black']],
                ['sku' => 'SNK-AMQ-OVERSIZED',       'name' => 'Alexander McQueen Oversized Sneaker', 'brand' => 'Alexander McQueen', 'price' => 58000, 'colors' => ['White', 'Black']],
                ['sku' => 'SNK-SL-SL-06',            'name' => 'Saint Laurent SL/06',             'brand' => 'Saint Laurent',     'price' => 55000, 'colors' => ['White', 'Black']],
                ['sku' => 'SNK-BAL-TRIPLE-S',        'name' => 'Balenciaga Triple S',             'brand' => 'Balenciaga',        'price' => 85000, 'colors' => ['White', 'Grey', 'Black']],
                ['sku' => 'SNK-CP-ACHILLES-LOW',     'name' => 'Common Projects Achilles Low',    'brand' => 'Common Projects',   'price' => 45000, 'colors' => ['White', 'Black']],
            ],
        ];

        $created = 0;
        $variantsCreated = 0;
        $skipped = 0;

        foreach ($catalog as $categorySlug => $products) {
            $category = Category::where('slug', $categorySlug)->first();
            if (! $category) {
                $this->command->warn("⚠️  Category '{$categorySlug}' not found — skipping.");
                continue;
            }

            $this->command->info("\n📂 {$category->name}");

            foreach ($products as $p) {
                // SKU already exists → skip
                if (ProductItem::where('sku', $p['sku'])->exists()) {
                    $this->command->line("   ⏭  Skipped  {$p['name']}");
                    $skipped++;
                    continue;
                }

                // Unique slug
                $baseSlug = Str::slug($p['name']);
                $slug = $baseSlug;
                $suffix = 1;
                while (ProductItem::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $suffix++;
                }

                $product = ProductItem::create([
                    'sku'               => $p['sku'],
                    'name'              => $p['name'],
                    'slug'              => $slug,
                    'description'       => $p['description'] ?? "Discover the {$p['name']} — a standout piece from our {$category->name} collection at Sneakpeaks.",
                    'short_description' => $p['short_description'] ?? "Premium {$p['name']} from {$p['brand']}.",

                    'cost_price'      => round($p['price'] * 0.65, 2),
                    'selling_price'   => $p['price'],
                    'compare_price'   => $p['compare_price'] ?? null,
                    'wholesale_price' => null,

                    'current_stock' => count($p['colors']) * count($this->sizes) * 10,
                    'minimum_stock' => 10,
                    'maximum_stock' => 200,
                    'reorder_point' => 20,
                    'safety_stock'  => 5,

                    'category_id'         => $category->id,
                    'brand_id'            => $brands[$p['brand']]->id,
                    'primary_supplier_id' => null,
                    'primary_warehouse_id' => null,

                    'unit'   => 'pair',
                    'weight' => 0.85,
                    'length' => 33,
                    'width'  => 14.5,
                    'height' => 14,

                    'is_active'       => true,
                    'is_tracked'      => true,
                    'allow_backorder' => false,
                    'is_featured'     => $p['is_featured'] ?? false,
                    'is_new'          => $p['is_new'] ?? false,
                    'is_on_sale'      => $p['is_on_sale'] ?? false,

                    'tax_class'         => 'standard',
                    'hs_code'           => '6403.99',
                    'country_of_origin' => 'Vietnam',
                    'barcode'           => null,

                    'meta_title'       => $p['name'] . ' | Sneakpeaks',
                    'meta_description' => $p['short_description'] ?? '',
                    'meta_keywords'    => strtolower($p['brand']) . ', ' . strtolower($p['name']),

                    'featured_image' => null,
                    'gallery_images' => null,

                    'views_count' => rand(100, 900),
                    'sales_count' => rand(30, 250),

                    'attributes' => ['colors' => $p['colors']],
                    'variations' => null,

                    // 👇 audience array
                    'audience' => $p['audience'] ?? ['men', 'women', 'unisex'],
                ]);

                // Variants
                $variantIdx = 1;
                foreach ($p['colors'] as $color) {
                    foreach ($this->sizes as $size) {
                        ProductVariant::create([
                            'product_item_id'  => $product->id,
                            'sku'              => $p['sku'] . '-' . $variantIdx,
                            'name'             => $size['label'],
                            'attributes'       => json_encode([
                                'size'  => $size['label'],
                                'color' => $color,
                            ]),
                            'price_adjustment' => $size['adjust'],
                            'price'            => null,
                            'stock'            => 10,
                            'is_active'        => true,
                            'image_id'         => null,
                        ]);
                        $variantIdx++;
                        $variantsCreated++;
                    }
                }

                $this->command->line("   ✅ Created  {$p['name']} ({$p['brand']})");
                $created++;
            }
        }

        $this->command->info("\n═══════════════════════════════════════");
        $this->command->info("📊 Summary");
        $this->command->info("   Products created: {$created}");
        $this->command->info("   Variants created: {$variantsCreated}");
        $this->command->info("   Skipped (already exist): {$skipped}");
        $this->command->info("═══════════════════════════════════════");
    }
}
