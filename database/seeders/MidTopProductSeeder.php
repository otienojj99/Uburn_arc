<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductItem;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MidTopProductSeeder extends Seeder
{
    private array $sizes = [
        ['label' => 'US 7 / EU 40',  'adjust' => 0],
        ['label' => 'US 8 / EU 41',  'adjust' => 0],
        ['label' => 'US 9 / EU 42',  'adjust' => 0],
        ['label' => 'US 10 / EU 43', 'adjust' => 0],
        ['label' => 'US 11 / EU 44', 'adjust' => 500],
        ['label' => 'US 12 / EU 45', 'adjust' => 500],
    ];

    public function run(): void
    {
        // ─── 1. Find Mid-Top Sneakers ─────────────────────────
        $midTop = Category::where('slug', 'mid-top-sneakers')->first();
        if (! $midTop) {
            $this->command->error('❌ "Mid-Top Sneakers" not found. Run CategorySeeder first.');
            return;
        }

        // ─── 2. Ensure brands exist ───────────────────────────
        $brandNames = ['Nike', 'Adidas', 'Puma', 'New Balance', 'Reebok', 'Vans', 'Converse', 'Supra'];
        $brands = [];
        foreach ($brandNames as $brandName) {
            $brands[$brandName] = Brand::firstOrCreate(
                ['slug' => Str::slug($brandName)],
                ['name' => $brandName, 'is_active' => true]
            );
        }

        // ─── 3. Mid-top catalogue ─────────────────────────────
        $products = [
            // ═══ NIKE ═══
            [
                'sku' => 'SNK-NIK-DUNK-MID',
                'name' => 'Nike Dunk Mid',
                'brand' => 'Nike',
                'cost_price' => 9500,
                'selling_price' => 13500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 165,
                'views_count' => 720,
                'short_description' => 'The mid-cut Dunk for elevated style.',
                'description' => 'The Nike Dunk Mid brings the classic court silhouette up to mid-top height. Premium leather upper, padded collar, and Air-Sole cushioning.',
                'colors' => ['White', 'Black', 'Grey'],
            ],
            [
                'sku' => 'SNK-NIK-AF1-MID-07',
                'name' => "Nike Air Force 1 Mid '07",
                'brand' => 'Nike',
                'cost_price' => 10000,
                'selling_price' => 14000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 145,
                'views_count' => 640,
                'short_description' => 'Mid-cut version of the AF1 legend.',
                'description' => "The Nike Air Force 1 Mid '07 takes the classic AF1 to mid-top height. Leather upper, adjustable ankle strap, and Air-Sole cushioning.",
                'colors' => ['White', 'Black'],
            ],
            [
                'sku' => 'SNK-NIK-AJ1-MID',
                'name' => 'Air Jordan 1 Mid',
                'brand' => 'Nike',
                'cost_price' => 11000,
                'selling_price' => 16000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 190,
                'views_count' => 850,
                'short_description' => 'Iconic AJ1 style in a mid-top cut.',
                'description' => 'The Air Jordan 1 Mid brings heritage AJ1 style to a mid-top silhouette. Premium leather, iconic Wings logo, and Air-Sole cushioning.',
                'colors' => ['Black', 'Red', 'White'],
            ],

            // ═══ ADIDAS ═══
            [
                'sku' => 'SNK-ADI-FORUM-MID',
                'name' => 'Adidas Forum Mid',
                'brand' => 'Adidas',
                'cost_price' => 8500,
                'selling_price' => 12500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 95,
                'views_count' => 400,
                'short_description' => '1984 basketball heritage in mid-cut.',
                'description' => 'The Adidas Forum Mid is the mid-top version of the 1984 basketball classic. Leather upper, ankle strap, and rubber cupsole.',
                'colors' => ['White', 'Blue'],
            ],

            // ═══ PUMA ═══
            [
                'sku' => 'SNK-PUM-REBOUND-MID',
                'name' => 'Puma Rebound Mid',
                'brand' => 'Puma',
                'cost_price' => 5000,
                'selling_price' => 7500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 55,
                'views_count' => 210,
                'short_description' => 'Court-inspired mid-top comfort.',
                'description' => 'The Puma Rebound Mid is a retro basketball-inspired mid-top. Synthetic leather upper, padded collar, and rubber outsole.',
                'colors' => ['White', 'Black'],
            ],

            // ═══ VANS ═══
            [
                'sku' => 'SNK-VANS-SK8-MID',
                'name' => 'Vans Sk8-Mid',
                'brand' => 'Vans',
                'cost_price' => 5000,
                'selling_price' => 7500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 85,
                'views_count' => 350,
                'short_description' => 'Mid-cut version of the Sk8 classic.',
                'description' => 'The Vans Sk8-Mid is the mid-top sibling of the Sk8-Hi. Durable canvas and suede upper, padded collar, and signature rubber waffle outsole.',
                'colors' => ['Black', 'White'],
            ],

            // ═══ CONVERSE ═══
            [
                'sku' => 'SNK-CON-PRO-BLAZE-MID',
                'name' => 'Converse Pro Blaze Mid',
                'brand' => 'Converse',
                'cost_price' => 5500,
                'selling_price' => 8000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 60,
                'views_count' => 240,
                'short_description' => 'Sport-inspired mid-top.',
                'description' => 'The Converse Pro Blaze Mid blends vintage court styling with modern comfort. Leather upper, padded collar, and OrthoLite cushioning.',
                'colors' => ['White', 'Black'],
            ],

            // ═══ REEBOK ═══
            [
                'sku' => 'SNK-REEBOK-PUMP-OMNI-LITE',
                'name' => 'Reebok Pump Omni Lite',
                'brand' => 'Reebok',
                'cost_price' => 9000,
                'selling_price' => 13500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 70,
                'views_count' => 320,
                'short_description' => 'The original Pump technology.',
                'description' => 'The Reebok Pump Omni Lite returns with the legendary Pump technology. Leather upper, inflatable tongue, and retro court design.',
                'colors' => ['White', 'Black'],
            ],

            // ═══ NEW BALANCE ═══
            // [
            //     'sku' => 'SNK-NB-650-MID',
            //     'name' => 'New Balance 650',
            //     'brand' => 'New Balance',
            //     'cost_price' => 9000,
            //     'selling_price' => 13500,
            //     'compare_price' => null,
            //     'is_new' => true,
            //     'is_featured' => false,
            //     'is_on_sale' => false,
            //     'sales_count' => 75,
            //     'views_count' => 300,
            //     'short_description' => 'The high-top sibling of the 550.',
            //     'description' => "The New Balance 650 is the high-top sibling of the 550...",
            //     'colors' => ['White', 'Grey'],
            // ],

            // ═══ SUPRA ═══
            [
                'sku' => 'SNK-SUPRA-SKYTOP',
                'name' => 'Supra Skytop',
                'brand' => 'Supra',
                'cost_price' => 8000,
                'selling_price' => 12000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 45,
                'views_count' => 180,
                'short_description' => 'Skate high-top with signature style.',
                'description' => 'The Supra Skytop is a skate mid-top with a distinctive silhouette. Suede upper, padded collar, and Supra\'s signature SUPRAFOAM midsole.',
                'colors' => ['Black', 'White'],
            ],
        ];

        // ─── 4. Create products + variants ────────────────────
        $created = 0;
        $variantsCreated = 0;
        $skipped = 0;

        foreach ($products as $data) {
            if (ProductItem::where('sku', $data['sku'])->exists()) {
                $skipped++;
                continue;
            }

            $product = ProductItem::create([
                'sku'               => $data['sku'],
                'name'              => $data['name'],
                'slug'              => Str::slug($data['name']),
                'description'       => $data['description'],
                'short_description' => $data['short_description'],

                'cost_price'      => $data['cost_price'],
                'selling_price'   => $data['selling_price'],
                'compare_price'   => $data['compare_price'],
                'wholesale_price' => null,

                'current_stock' => count($data['colors']) * count($this->sizes) * 10,
                'minimum_stock' => 10,
                'maximum_stock' => 200,
                'reorder_point' => 20,
                'safety_stock'  => 5,

                'category_id'         => $midTop->id,
                'brand_id'            => $brands[$data['brand']]->id,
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
                'is_featured'     => $data['is_featured'],
                'is_new'          => $data['is_new'],
                'is_on_sale'      => $data['is_on_sale'],

                'tax_class'         => 'standard',
                'hs_code'           => '6403.99',
                'country_of_origin' => 'Vietnam',

                'barcode' => null,

                'meta_title'       => $data['name'] . ' | Sneakpeaks',
                'meta_description' => $data['short_description'],
                'meta_keywords'    => strtolower($data['brand']) . ', ' . strtolower($data['name']),

                'featured_image' => null,
                'gallery_images' => null,

                'views_count' => $data['views_count'],
                'sales_count' => $data['sales_count'],

                'attributes' => ['colors' => $data['colors']],
                'variations' => null,
            ]);

            $variantIdx = 1;
            foreach ($data['colors'] as $color) {
                foreach ($this->sizes as $size) {
                    ProductVariant::create([
                        'product_item_id'  => $product->id,
                        'sku'              => $data['sku'] . '-' . $variantIdx,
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

            $created++;
        }

        $this->command->info('✅ Mid-Top products seeded:');
        $this->command->info("   Products created: {$created}");
        $this->command->info("   Variants created: {$variantsCreated}");
        if ($skipped > 0) {
            $this->command->info("   Skipped (already exist): {$skipped}");
        }
    }
}
