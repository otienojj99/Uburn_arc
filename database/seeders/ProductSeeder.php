<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductItem;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Sizes + price adjustments (bigger sizes cost slightly more).
     */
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
        // ─── 1. Find Low-Top Sneakers ─────────────────────────
        $lowTop = Category::where('slug', 'low-top-sneakers')->first();
        if (! $lowTop) {
            $this->command->error('❌ "Low-Top Sneakers" not found. Run CategorySeeder first.');
            return;
        }

        // ─── 2. Ensure brands exist ───────────────────────────
        $brandNames = ['Nike', 'Adidas', 'Puma', 'New Balance', 'Reebok', 'Vans', 'Converse'];
        $brands = [];
        foreach ($brandNames as $brandName) {
            $brands[$brandName] = Brand::firstOrCreate(
                ['slug' => Str::slug($brandName)],
                ['name' => $brandName, 'is_active' => true]
            );
        }

        // ─── 3. Product catalogue ─────────────────────────────
        $products = [
            // ═══ NIKE ═══
            [
                'sku' => 'SNK-NIK-AF1-07',
                'name' => "Nike Air Force 1 '07",
                'brand' => 'Nike',
                'cost_price' => 8000,
                'selling_price' => 12000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 180,
                'views_count' => 720,
                'short_description' => 'The classic low-top that started it all.',
                'description' => "The radiance lives on in the Nike Air Force 1 '07 — the basketball original that puts a fresh spin on what you know best: crisp leather, bold details, and the perfect amount of flash.",
                'colors' => ['White', 'Black'],
            ],
            [
                'sku' => 'SNK-NIK-DUNK-LOW',
                'name' => 'Nike Dunk Low',
                'brand' => 'Nike',
                'cost_price' => 9000,
                'selling_price' => 13000,
                'compare_price' => 15000,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => true,
                'sales_count' => 220,
                'views_count' => 890,
                'short_description' => 'The street icon returns with fresh colourways.',
                'description' => 'Created for the hardwood but taken to the streets, the Nike Dunk Low Retro returns with crisp overlays and original team colours.',
                'colors' => ['White', 'Black', 'Grey'],
            ],
            [
                'sku' => 'SNK-NIK-AJ1-LOW',
                'name' => 'Air Jordan 1 Low',
                'brand' => 'Nike',
                'cost_price' => 10500,
                'selling_price' => 15000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 140,
                'views_count' => 650,
                'short_description' => 'Heritage style, low-top silhouette.',
                'description' => 'The Air Jordan 1 Low brings a classic silhouette and iconic style. Premium leather and Air-Sole cushioning deliver heritage comfort.',
                'colors' => ['Black', 'Red'],
            ],
            [
                'sku' => 'SNK-NIK-CV-LOW',
                'name' => 'Nike Court Vision Low',
                'brand' => 'Nike',
                'cost_price' => 5500,
                'selling_price' => 8500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 95,
                'views_count' => 410,
                'short_description' => 'Classic court style for everyday wear.',
                'description' => 'The Nike Court Vision Low brings back 80s basketball style. A mix of synthetic leather and fabric keeps it breathable and durable.',
                'colors' => ['White', 'Black'],
            ],

            // ═══ ADIDAS ═══
            [
                'sku' => 'SNK-ADI-SAMBA-OG',
                'name' => 'Adidas Samba OG',
                'brand' => 'Adidas',
                'cost_price' => 7500,
                'selling_price' => 11000,
                'compare_price' => null,
                'is_new' => true,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 160,
                'views_count' => 780,
                'short_description' => 'The timeless terrace classic.',
                'description' => "Born on the soccer pitch in the '50s, the Adidas Samba OG has become a streetwear icon. Leather upper, suede toe, and gum sole.",
                'colors' => ['White', 'Black'],
            ],
            [
                'sku' => 'SNK-ADI-GAZELLE',
                'name' => 'Adidas Gazelle',
                'brand' => 'Adidas',
                'cost_price' => 7000,
                'selling_price' => 10500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 85,
                'views_count' => 320,
                'short_description' => 'A 1968 classic reinvented.',
                'description' => 'The Adidas Gazelle is a reissue of the 1991 trainer. Suede upper, soft lining, and rubber outsole.',
                'colors' => ['Green', 'Black', 'White'],
            ],
            [
                'sku' => 'SNK-ADI-STAN-SMITH',
                'name' => 'Adidas Stan Smith',
                'brand' => 'Adidas',
                'cost_price' => 6500,
                'selling_price' => 9500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 120,
                'views_count' => 480,
                'short_description' => 'The original sustainable sneaker.',
                'description' => 'The Adidas Stan Smith is one of the most iconic shoes of all time. Clean leather upper, perforated 3-Stripes, and signature heel tab.',
                'colors' => ['White', 'Green'],
            ],
            [
                'sku' => 'SNK-ADI-SUPERSTAR',
                'name' => 'Adidas Superstar',
                'brand' => 'Adidas',
                'cost_price' => 6000,
                'selling_price' => 9000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 110,
                'views_count' => 390,
                'short_description' => 'The shell-toe legend.',
                'description' => "Originally made for basketball courts in the '70s, the Adidas Superstar is now a streetwear staple. Leather upper and rubber shell toe.",
                'colors' => ['White', 'Black'],
            ],
            [
                'sku' => 'SNK-ADI-CAMPUS-00S',
                'name' => 'Adidas Campus 00s',
                'brand' => 'Adidas',
                'cost_price' => 8000,
                'selling_price' => 11500,
                'compare_price' => null,
                'is_new' => true,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 150,
                'views_count' => 690,
                'short_description' => 'Skate-inspired, street-ready.',
                'description' => 'The Adidas Campus 00s brings the 2000s skate aesthetic into the modern era. Suede upper, chunky silhouette, and retro branding.',
                'colors' => ['Black', 'Grey'],
            ],
            [
                'sku' => 'SNK-ADI-HANDBALL-SPEZIAL',
                'name' => 'Adidas Handball Spezial',
                'brand' => 'Adidas',
                'cost_price' => 7000,
                'selling_price' => 10000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 90,
                'views_count' => 350,
                'short_description' => 'A 1979 handball classic.',
                'description' => 'Originally designed for handball players in 1979, the Adidas Handball Spezial is now a terrace legend. Suede upper and gum outsole.',
                'colors' => ['Blue', 'Red', 'Black'],
            ],

            // ═══ PUMA ═══
            [
                'sku' => 'SNK-PUM-SUEDE-CLASSIC',
                'name' => 'Puma Suede Classic',
                'brand' => 'Puma',
                'cost_price' => 5000,
                'selling_price' => 7500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 75,
                'views_count' => 280,
                'short_description' => 'A 1968 icon.',
                'description' => 'The Puma Suede Classic is a true sneaker legend. Suede upper, padded collar, and rubber outsole.',
                'colors' => ['Black', 'Red'],
            ],
            [
                'sku' => 'SNK-PUM-PALERMO',
                'name' => 'Puma Palermo',
                'brand' => 'Puma',
                'cost_price' => 5500,
                'selling_price' => 8500,
                'compare_price' => null,
                'is_new' => true,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 65,
                'views_count' => 310,
                'short_description' => 'Terrace culture revival.',
                'description' => 'The Puma Palermo is a revival of the 1980s football terrace trainer. Suede upper, contrast formstrip, and gum sole.',
                'colors' => ['White', 'Green'],
            ],
            [
                'sku' => 'SNK-PUM-CA-PRO',
                'name' => 'Puma CA Pro',
                'brand' => 'Puma',
                'cost_price' => 4500,
                'selling_price' => 7000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 55,
                'views_count' => 210,
                'short_description' => 'Court-inspired, everyday comfort.',
                'description' => 'The Puma CA Pro is a modern take on the classic court shoe. Leather upper, cushioned midsole, and durable rubber outsole.',
                'colors' => ['White', 'Black'],
            ],

            // ═══ NEW BALANCE ═══
            [
                'sku' => 'SNK-NB-574',
                'name' => 'New Balance 574',
                'brand' => 'New Balance',
                'cost_price' => 7500,
                'selling_price' => 11000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 130,
                'views_count' => 520,
                'short_description' => 'The everyday classic.',
                'description' => "The New Balance 574 is the quintessential '80s running shoe. Suede and mesh upper, ENCAP midsole, and durable outsole.",
                'colors' => ['Grey', 'Black', 'Navy'],
            ],
            [
                'sku' => 'SNK-NB-327',
                'name' => 'New Balance 327',
                'brand' => 'New Balance',
                'cost_price' => 8500,
                'selling_price' => 12500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => true,
                'is_on_sale' => false,
                'sales_count' => 145,
                'views_count' => 610,
                'short_description' => 'Retro running, modern reissue.',
                'description' => "The New Balance 327 reimagines the '70s running shoe with an asymmetrical upper, oversized 'N' branding, and rubber wrap-around sole.",
                'colors' => ['White', 'Grey'],
            ],
            [
                'sku' => 'SNK-NB-530',
                'name' => 'New Balance 530',
                'brand' => 'New Balance',
                'cost_price' => 8000,
                'selling_price' => 11500,
                'compare_price' => null,
                'is_new' => true,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 105,
                'views_count' => 470,
                'short_description' => 'Y2K running aesthetic.',
                'description' => 'The New Balance 530 returns with its retro running look. Leather and mesh upper, ABZORB cushioning, and durable rubber outsole.',
                'colors' => ['White', 'Silver'],
            ],

            // ═══ REEBOK ═══
            [
                'sku' => 'SNK-REEBOK-CLUB-C85',
                'name' => 'Reebok Club C 85',
                'brand' => 'Reebok',
                'cost_price' => 5500,
                'selling_price' => 8500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 80,
                'views_count' => 300,
                'short_description' => 'Timeless tennis style.',
                'description' => 'The Reebok Club C 85 is a direct reissue of the 1985 tennis shoe. Soft leather upper, EVA midsole, and non-marking rubber outsole.',
                'colors' => ['White', 'Green'],
            ],

            // ═══ VANS ═══
            [
                'sku' => 'SNK-VANS-OLD-SKOOL',
                'name' => 'Vans Old Skool',
                'brand' => 'Vans',
                'cost_price' => 5000,
                'selling_price' => 8000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 115,
                'views_count' => 430,
                'short_description' => 'The original skate shoe.',
                'description' => 'The Vans Old Skool is the first Vans to feature the iconic side stripe. Durable canvas and suede upper with the signature rubber waffle outsole.',
                'colors' => ['Black', 'Navy'],
            ],
            [
                'sku' => 'SNK-VANS-AUTHENTIC',
                'name' => 'Vans Authentic',
                'brand' => 'Vans',
                'cost_price' => 4000,
                'selling_price' => 6500,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 100,
                'views_count' => 380,
                'short_description' => 'The original Vans.',
                'description' => "The Vans Authentic is the original Vans skate shoe. Durable canvas upper, metal eyelets, and Vans' signature rubber waffle outsole.",
                'colors' => ['White', 'Black', 'Red'],
            ],

            // ═══ CONVERSE ═══
            [
                'sku' => 'SNK-CON-CHUCK-70-LOW',
                'name' => 'Converse Chuck Taylor All Star Low',
                'brand' => 'Converse',
                'cost_price' => 4500,
                'selling_price' => 7000,
                'compare_price' => null,
                'is_new' => false,
                'is_featured' => false,
                'is_on_sale' => false,
                'sales_count' => 88,
                'views_count' => 340,
                'short_description' => 'The original basketball shoe.',
                'description' => 'The Converse Chuck Taylor All Star Low has been a cultural icon since 1917. Canvas upper, OrthoLite cushioning, and signature rubber toe cap.',
                'colors' => ['Black', 'White', 'Red'],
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

                // Pricing
                'cost_price'        => $data['cost_price'],
                'selling_price'     => $data['selling_price'],
                'compare_price'     => $data['compare_price'],
                'wholesale_price'   => null,

                // Stock — 6 sizes × 2-3 colours × 10 units each
                'current_stock'     => count($data['colors']) * count($this->sizes) * 10,
                'minimum_stock'     => 10,
                'maximum_stock'     => 200,
                'reorder_point'     => 20,
                'safety_stock'      => 5,

                // Relations
                'category_id'         => $lowTop->id,
                'brand_id'            => $brands[$data['brand']]->id,
                'primary_supplier_id' => null,
                'primary_warehouse_id' => null,

                // Physical
                'unit'   => 'pair',
                'weight' => 0.8,
                'length' => 32,
                'width'  => 14,
                'height' => 12,

                // Flags
                'is_active'       => true,
                'is_tracked'      => true,
                'allow_backorder' => false,
                'is_featured'     => $data['is_featured'],
                'is_new'          => $data['is_new'],
                'is_on_sale'      => $data['is_on_sale'],

                // Tax / Customs
                'tax_class'         => 'standard',
                'hs_code'           => '6403.99',
                'country_of_origin' => 'Vietnam',

                // Identifiers
                'barcode' => null,

                // SEO
                'meta_title'       => $data['name'] . ' | Sneakpeaks',
                'meta_description' => $data['short_description'],
                'meta_keywords'    => strtolower($data['brand']) . ', ' . strtolower($data['name']),

                // Media (you'll add images later)
                'featured_image' => null,
                'gallery_images' => null,

                // Stats
                'views_count' => $data['views_count'],
                'sales_count' => $data['sales_count'],

                // JSON attributes
                'attributes' => ['colors' => $data['colors']],
                'variations' => null,
            ]);

            // Create variants for each colour × size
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

        $this->command->info('✅ Products seeded:');
        $this->command->info("   Products created: {$created}");
        $this->command->info("   Variants created: {$variantsCreated}");
        if ($skipped > 0) {
            $this->command->info("   Skipped (already exist): {$skipped}");
        }
    }
}
