<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductItem;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HighTopProductSeeder extends Seeder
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
        // ─── 1. Find High-Top Sneakers ────────────────────────
        $highTop = Category::where('slug', 'high-top-sneakers')->first();
        if (! $highTop) {
            $this->command->error('❌ "High-Top Sneakers" not found. Run CategorySeeder first.');
            return;
        }

        // ─── 2. Ensure all brands exist ───────────────────────
        $brandNames = [
            'Nike',
            'Adidas',
            'Puma',
            'New Balance',
            'Reebok',
            'Vans',
            'Converse',
            'DC Shoes',   // 👈 new
            'Supra',      // 👈 new
        ];
        $brands = [];
        foreach ($brandNames as $brandName) {
            $brands[$brandName] = Brand::firstOrCreate(
                ['slug' => Str::slug($brandName)],
                ['name' => $brandName, 'is_active' => true]
            );
        }

        // ─── 3. High-top catalogue ────────────────────────────
        $products = [
            // ═══ NIKE ═══
            [
                'sku' => 'SNK-NIK-AJ1-HIGH-OG',
                'name' => 'Nike Air Jordan 1 High OG',
                'brand' => 'Nike',
                'cost_price' => 13000,
                'selling_price' => 19500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 175,
                'views_count' => 810,
                'short_description' => 'The original high-top basketball icon.',
                'description' => 'The Air Jordan 1 High OG is the sneaker that started it all. Premium leather, iconic Wings logo, and Air-Sole cushioning.',
                'colors' => ['Black', 'Red', 'White'],
            ],
            [
                'sku' => 'SNK-NIK-DUNK-HIGH',
                'name' => 'Nike Dunk High',
                'brand' => 'Nike',
                'cost_price' => 9500,
                'selling_price' => 14000,
                'compare_price' => 16000,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => true,
                'sales_count' => 200,
                'views_count' => 780,
                'short_description' => 'The high-top court classic.',
                'description' => 'The Nike Dunk High returns with crisp overlays, original team colours, and a high-top silhouette that defined basketball culture.',
                'colors' => ['White', 'Black', 'Red'],
            ],
            [
                'sku' => 'SNK-NIK-AF1-HIGH-07',
                'name' => "Nike Air Force 1 High '07",
                'brand' => 'Nike',
                'cost_price' => 10000,
                'selling_price' => 14500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 130,
                'views_count' => 560,
                'short_description' => 'Elevated version of the classic.',
                'description' => "The Nike Air Force 1 High '07 takes the legendary AF1 silhouette up a notch with a high-cut collar and adjustable ankle strap.",
                'colors' => ['White', 'Black'],
            ],
            [
                'sku' => 'SNK-NIK-TERMINATOR-HIGH',
                'name' => 'Nike Terminator High',
                'brand' => 'Nike',
                'cost_price' => 8500,
                'selling_price' => 12500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 70,
                'views_count' => 290,
                'short_description' => '1985 college basketball heritage.',
                'description' => 'The Nike Terminator High is a 1985 college basketball classic brought back in premium leather with retro Nike branding.',
                'colors' => ['White', 'Navy'],
            ],

            // ═══ CONVERSE ═══
            [
                'sku' => 'SNK-CON-CHUCK-HIGH',
                'name' => 'Converse Chuck Taylor All Star High',
                'brand' => 'Converse',
                'cost_price' => 4500,
                'selling_price' => 7000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 115,
                'views_count' => 460,
                'short_description' => 'The original high-top.',
                'description' => 'The Converse Chuck Taylor All Star High has been a cultural icon since 1917. Canvas upper, high-cut collar, and signature rubber toe cap.',
                'colors' => ['Black', 'White', 'Red'],
            ],
            [
                'sku' => 'SNK-CON-CHUCK-70-HIGH',
                'name' => 'Converse Chuck 70 High',
                'brand' => 'Converse',
                'cost_price' => 6500,
                'selling_price' => 9500,
                'compare_price' => null,
                'is_new' => true,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 85,
                'views_count' => 380,
                'short_description' => 'Premium upgrade of the original.',
                'description' => "The Converse Chuck 70 High is a faithful reissue of the '70s original — heavier canvas, higher rubber foxing, and vintage details.",
                'colors' => ['Black', 'Cream'],
            ],

            // ═══ ADIDAS ═══
            [
                'sku' => 'SNK-ADI-FORUM-HIGH',
                'name' => 'Adidas Forum High',
                'brand' => 'Adidas',
                'cost_price' => 9000,
                'selling_price' => 13000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 105,
                'views_count' => 450,
                'short_description' => '1984 basketball heritage.',
                'description' => 'The Adidas Forum High is a 1984 basketball classic. Leather upper, adjustable ankle strap, and rubber cupsole.',
                'colors' => ['White', 'Blue'],
            ],
            [
                'sku' => 'SNK-ADI-TOP-TEN-HI',
                'name' => 'Adidas Top Ten Hi',
                'brand' => 'Adidas',
                'cost_price' => 8000,
                'selling_price' => 11500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 75,
                'views_count' => 310,
                'short_description' => 'The original "top ten" all-star.',
                'description' => 'The Adidas Top Ten Hi was originally designed for the top ten NBA players of 1979. Premium leather and timeless design.',
                'colors' => ['White', 'Black'],
            ],
            [
                'sku' => 'SNK-ADI-RIVALRY-HIGH',
                'name' => 'Adidas Rivalry High',
                'brand' => 'Adidas',
                'cost_price' => 7500,
                'selling_price' => 11000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 65,
                'views_count' => 270,
                'short_description' => 'College basketball classic.',
                'description' => 'The Adidas Rivalry High is a reissue of the 1986 college basketball shoe. Leather upper, padded collar, and rubber cupsole.',
                'colors' => ['White', 'Green'],
            ],
            [
                'sku' => 'SNK-ADI-CENTENNIAL-HIGH',
                'name' => 'Adidas Centennial 85 High',
                'brand' => 'Adidas',
                'cost_price' => 8000,
                'selling_price' => 12000,
                'compare_price' => null,
                'is_new' => true,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 55,
                'views_count' => 240,
                'short_description' => 'Reissue of the 1985 classic.',
                'description' => 'The Adidas Centennial 85 High brings back the 1985 basketball shoe with premium leather and iconic 3-Stripes.',
                'colors' => ['White', 'Navy'],
            ],

            // ═══ PUMA ═══
            [
                'sku' => 'SNK-PUM-REBOUND-HIGH',
                'name' => 'Puma Rebound High',
                'brand' => 'Puma',
                'cost_price' => 5000,
                'selling_price' => 7500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 60,
                'views_count' => 220,
                'short_description' => 'Classic court high-top.',
                'description' => 'The Puma Rebound High is a retro basketball-inspired high-top. Synthetic leather upper, padded collar, and rubber outsole.',
                'colors' => ['White', 'Black'],
            ],
            [
                'sku' => 'SNK-PUM-SLIPSTREAM-HI',
                'name' => 'Puma Slipstream Hi',
                'brand' => 'Puma',
                'cost_price' => 6500,
                'selling_price' => 9500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 50,
                'views_count' => 200,
                'short_description' => '1987 court high-top.',
                'description' => 'The Puma Slipstream Hi is a 1987 basketball classic. Leather upper, padded collar, and vintage Puma branding.',
                'colors' => ['White', 'Blue'],
            ],

            // ═══ VANS ═══
            [
                'sku' => 'SNK-VANS-SK8-HI',
                'name' => 'Vans Sk8-Hi',
                'brand' => 'Vans',
                'cost_price' => 5500,
                'selling_price' => 8500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 140,
                'views_count' => 580,
                'short_description' => 'The original skate high-top.',
                'description' => 'The Vans Sk8-Hi is the classic high-top skate shoe. Durable canvas and suede upper, padded collar, and signature rubber waffle outsole.',
                'colors' => ['Black', 'White'],
            ],
            [
                'sku' => 'SNK-VANS-SK8-HI-MTE',
                'name' => 'Vans Sk8-Hi MTE',
                'brand' => 'Vans',
                'cost_price' => 7500,
                'selling_price' => 10500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 65,
                'views_count' => 260,
                'short_description' => 'Weatherized skate high-top.',
                'description' => 'The Vans Sk8-Hi MTE is built for the elements. Water-resistant upper, heat-retention layer, and aggressive reverse-lug outsole.',
                'colors' => ['Black', 'Brown'],
            ],

            // ═══ DC SHOES ═══
            [
                'sku' => 'SNK-DC-PURE-HIGH',
                'name' => 'DC Shoes Pure High-Top',
                'brand' => 'DC Shoes',
                'cost_price' => 4500,
                'selling_price' => 6500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 55,
                'views_count' => 210,
                'short_description' => 'Skate high-top, everyday comfort.',
                'description' => 'The DC Pure High-Top delivers skate-ready durability with a padded tongue and collar for comfort all day.',
                'colors' => ['Black', 'White'],
            ],
            [
                'sku' => 'SNK-DC-MANTECA-4-HIGH',
                'name' => 'DC Shoes Manteca 4 High',
                'brand' => 'DC Shoes',
                'cost_price' => 5500,
                'selling_price' => 8000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 45,
                'views_count' => 180,
                'short_description' => 'Reissue of a DC classic.',
                'description' => 'The DC Manteca 4 High is a reissue of the classic DC high-top skate shoe. Leather and mesh upper with signature DC pill pattern tread.',
                'colors' => ['Black', 'Grey'],
            ],

            // ═══ REEBOK ═══
            [
                'sku' => 'SNK-REEBOK-FREESTYLE-HI',
                'name' => 'Reebok Freestyle Hi',
                'brand' => 'Reebok',
                'cost_price' => 6000,
                'selling_price' => 9000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 70,
                'views_count' => 290,
                'short_description' => 'The original women\'s fitness shoe.',
                'description' => 'The Reebok Freestyle Hi has been a cultural icon since 1982. Soft leather upper, ankle straps, and EVA midsole for all-day comfort.',
                'colors' => ['White', 'Black'],
            ],

            // ═══ NEW BALANCE ═══
            [
                'sku' => 'SNK-NB-650',
                'name' => 'New Balance 650',
                'brand' => 'New Balance',
                'cost_price' => 9000,
                'selling_price' => 13500,
                'compare_price' => null,
                'is_new' => true,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 80,
                'views_count' => 340,
                'short_description' => 'The high-top version of the 550.',
                'description' => "The New Balance 650 is the high-top sibling of the 550. Leather upper, padded collar, and classic '80s basketball design.",
                'colors' => ['White', 'Grey'],
            ],

            // ═══ SUPRA ═══
            [
                'sku' => 'SNK-SUPRA-VAIDER',
                'name' => 'Supra Vaider',
                'brand' => 'Supra',
                'cost_price' => 7000,
                'selling_price' => 10500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 40,
                'views_count' => 160,
                'short_description' => 'Skate high-top with signature style.',
                'description' => 'The Supra Vaider is a skate high-top with a distinctive silhouette. Suede upper, padded collar, and Supra\'s signature SUPRAFOAM midsole.',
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

                'cost_price'        => $data['cost_price'],
                'selling_price'     => $data['selling_price'],
                'compare_price'     => $data['compare_price'],
                'wholesale_price'   => null,

                'current_stock'      => count($data['colors']) * count($this->sizes) * 10,
                'minimum_stock'      => 10,
                'maximum_stock'      => 200,
                'reorder_point'      => 20,
                'safety_stock'       => 5,

                'category_id'         => $highTop->id,
                'brand_id'            => $brands[$data['brand']]->id,
                'primary_supplier_id' => null,
                'primary_warehouse_id' => null,

                'unit'   => 'pair',
                'weight' => 0.9,
                'length' => 34,
                'width'  => 15,
                'height' => 15,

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

        $this->command->info('✅ High-Top products seeded:');
        $this->command->info("   Products created: {$created}");
        $this->command->info("   Variants created: {$variantsCreated}");
        if ($skipped > 0) {
            $this->command->info("   Skipped (already exist): {$skipped}");
        }
    }
}
