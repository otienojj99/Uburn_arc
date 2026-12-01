<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AllProductsSeeder extends Seeder
{
    private const SIZES = ['US 8 / EU 41', 'US 9 / EU 42', 'US 10 / EU 43', 'US 11 / EU 44'];

    private array $knownBrands = [
        // ═══════ Multi-word brands FIRST (longest wins) ═══════
        'Ancient Greek Sandals',
        'Christian Louboutin',
        'Salvatore Ferragamo',
        'Alexander McQueen',
        'Gaziano & Girling',
        'Stuart Weitzman',
        'Badgley Mischka',
        'Freed of London',
        'Jackson Ultima',
        'KR Strikeforce',
        'Russian Pointe',
        'Gaynor Minden',
        'Mountain Horse',
        'EMU Australia',
        'The North Face',
        'Safety Jogger',
        'Shoes for Crews',
        'Timberland PRO',
        '5.11 Tactical',
        'Black Diamond',
        'La Sportiva',
        'Johnston & Murphy',
        'Common Projects',
        'Saint Laurent',
        'Spring Court',
        'Superga',
        'Nurse Mates',
        'Steve Madden',
        'Jessica Simpson',
        'Sam Edelman',
        'Dolce Vita',
        'ASOS DESIGN',
        'Air Jordan',
        'NikeCourt',
        'Jack Wolfskin',
        'Under Armour',
        'New Balance',
        'Dr. Martens',
        'L.L.Bean',
        'G.H. Bass',
        'Tory Burch',
        'Michael Kors',
        'Jimmy Choo',
        'Manolo Blahnik',
        'Gianvito Rossi',
        'Valentino Garavani',
        'Hugo Boss',
        'Muck Boot',
        'Le Chameau',
        'Helly Hansen',
        'Body Glove',
        'Five Ten',
        'Red Wing',
        'Caterpillar',
        'Bella Belle',
        'Dearfoams',
        'Castañer',
        'Toni Pons',
        'Manebí',
        'OrthoFeet',
        'Dr. Comfort',
        'Allen Edmonds',
        'Cole Haan',
        'Church\'s',
        'John Lobb',
        'Florsheim',
        'Hush Puppies',
        'Minnetonka',
        'U-Power',
        'Inov-8',
        'So Danca',
        'Supadance',
        'Ray Rose',
        'Stride Rite',
        'Start-Rite',
        'Sun-San',
        'See Kai Run',
        'Two Ten',
        'Giuseppe Zanotti',

        // ═══════ Single-word brands ═══════
        'Jack Wolfskin',
        'Aquazzura',
        'Wolverine',
        'Kamik',
        'Hunter',
        'Bogs',
        'Dunlop',
        'Bekina',
        'Tingley',
        'Honeywell',
        'Alpinestars',
        'Dainese',
        'Ariat',
        'Justin',
        'Tony Lama',
        'Lucchese',
        'Dan Post',
        'Loake',
        'Meermin',
        'Magnanni',
        'Mezlan',
        'Barker',
        'Carmina',
        'Santoni',
        'Havaianas',
        'Ipanema',
        'Crocs',
        'OluKai',
        'Dubarry',
        'Sperry',
        'Sebago',
        'UGG',
        'Tod\'s',
        'Soludos',
        'Dansko',
        'Geox',
        'Rockport',
        'Alegria',
        'OOFOS',
        'Kane',
        'Vionic',
        'Aetrex',
        'Drew',
        'Propet',
        'Speedo',
        'Arena',
        'Astral',
        'NRS',
        'Cressi',
        'Mares',
        'Seac',
        'Scarpa',
        'Evolv',
        'Mammut',
        'Zamberlan',
        'Lowa',
        'Meindl',
        'Sorel',
        'Bloch',
        'Capezio',
        'Sansha',
        'Grishko',
        'Fuego',
        'Riedell',
        'Edea',
        'Risport',
        'Dexter',
        'Brunswick',
        'Storm',
        'Hammer',
        'Simms',
        'Orvis',
        'Korkers',
        'Patagonia',
        'Hodgman',
        'Haix',
        'Globe',
        'Belleville',
        'Altama',
        'Bata',
        'Bobux',
        'Pediped',
        'Robeez',
        'Yonex',
        'Victor',
        'Li-Ning',
        'Joma',
        'Munich',
        'Mizuno',
        'Canterbury',
        'Gilbert',
        'Wilson',
        'FootJoy',
        'Shimano',
        'Giro',
        'Specialized',
        'Fizik',
        'Everlast',
        'Nobull',
        'Rudis',
        'Mozo',
        'Isotoner',
        'Tieks',
        'Rothy\'s',
        'Repetto',
        'Birdies',
        'Camper',
        'Melissa',
        'Franco Sarto',
        'Naturalizer',
        'Veja',
        'Keds',
        'Skechers',
        'TOMS',
        'ECCO',
        'Clarks',
        'Birkenstock',
        'Teva',
        'Keen',
        'Hoka',
        'ASICS',
        'Brooks',
        'Saucony',
        'Nike',
        'Adidas',
        'Puma',
        'Reebok',
        'Vans',
        'Converse',
        'Timberland',
        'Prada',
        'Dior',
        'Chanel',
        'Versace',
        'Gucci',
        'Fila',
        'Aquazzura',
        'Aldo',
        'Schutz',
        'Reef',
        'Guess',
        'Chaco',
    ];
    public function run(): void
    {
        $brands = $this->ensureBrands();
        $categoryMap = Category::whereNotNull('parent_id')->pluck('id', 'slug')->all();
        $existingSkus = ProductItem::pluck('sku')->flip()->all();
        $existingSlugs = ProductItem::pluck('slug')->flip()->all();
        $existingNames = ProductItem::pluck('name')
            ->mapWithKeys(fn($n) => [strtolower(trim($n)) => true])
            ->all();

        $stats = ['products' => 0, 'variants' => 0, 'skipped' => 0, 'no_cat' => 0];

        DB::beginTransaction();

        try {
            foreach ($this->catalog() as $categorySlug => $products) {
                $categoryId = $categoryMap[$categorySlug] ?? null;
                if (!$categoryId) {
                    $this->command->warn("⚠️  '{$categorySlug}' not found");
                    $stats['no_cat'] += count($products);
                    continue;
                }

                $variantBatch = [];

                foreach ($products as $entry) {
                    [$name, $price, $audienceStr] = $entry + [null, 0, 'men,women,unisex'];
                    if (!$name) continue;

                    $brandName = $this->detectBrand($name, $brands);   // 👈 pass $brands by reference
                    $brandId = $brands[$brandName]->id;

                    // 👇 Name-based dedup — first-seen wins
                    $normalizedName = strtolower(trim($name));
                    if (isset($existingNames[$normalizedName])) {
                        $stats['skipped']++;
                        continue;
                    }
                    $existingNames[$normalizedName] = true;


                    $sku = 'SNK-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $brandName), 0, 6))
                        . '-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 15))
                        . '-' . strtoupper(Str::random(4));

                    if (isset($existingSkus[$sku])) {
                        $stats['skipped']++;
                        continue;
                    }

                    $baseSlug = Str::slug($name);
                    $slug = $baseSlug;
                    $i = 1;
                    while (isset($existingSlugs[$slug])) {
                        $slug = $baseSlug . '-' . $i++;
                    }
                    $existingSlugs[$slug] = true;
                    $existingSkus[$sku] = true;

                    $product = ProductItem::create([
                        'sku' => $sku,
                        'name' => $name,
                        'slug' => $slug,
                        'description' => "{$name} — premium {$brandName} footwear, available now at Sneakpeaks.",
                        'short_description' => "{$brandName} {$name}",
                        'cost_price' => round($price * 0.65, 2),
                        'selling_price' => $price,
                        'current_stock' => 60,
                        'minimum_stock' => 5,
                        'maximum_stock' => 200,
                        'reorder_point' => 10,
                        'safety_stock' => 5,
                        'category_id' => $categoryId,
                        'brand_id' => $brandId,
                        'unit' => 'pair',
                        'weight' => 0.8,
                        'length' => 32,
                        'width' => 14,
                        'height' => 12,
                        'is_active' => true,
                        'is_tracked' => true,
                        'allow_backorder' => false,
                        'is_featured' => false,
                        'is_new' => false,
                        'is_on_sale' => false,
                        'tax_class' => 'standard',
                        'hs_code' => '6403.99',
                        'country_of_origin' => 'Vietnam',
                        'meta_title' => "{$name} | Sneakpeaks",
                        'meta_description' => "Buy {$name} online at Sneakpeaks.",
                        'meta_keywords' => strtolower("{$brandName}, {$name}"),
                        'views_count' => rand(50, 500),
                        'sales_count' => rand(10, 200),
                        'attributes' => ['colors' => ['Default']],
                        'audience' => $this->normalizeAudience($audienceStr),
                    ]);

                    foreach (self::SIZES as $idx => $size) {
                        $variantBatch[] = [
                            'product_item_id' => $product->id,
                            'sku' => $sku . '-' . ($idx + 1),
                            'name' => $size,
                            'attributes' => json_encode(['size' => $size, 'color' => 'Default']),
                            'price_adjustment' => 0,
                            'price' => null,
                            'stock' => 15,
                            'is_active' => true,
                            'image_id' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                    $stats['products']++;
                }

                // Bulk insert variants in chunks of 500
                foreach (array_chunk($variantBatch, 500) as $chunk) {
                    DB::table('product_variants')->insert($chunk);
                    $stats['variants'] += count($chunk);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->command->info("✅ Products seeded:");
        $this->command->info("   Products:  {$stats['products']}");
        $this->command->info("   Variants:  {$stats['variants']}");
        $this->command->info("   Skipped:   {$stats['skipped']} (already exist)");
        if ($stats['no_cat']) $this->command->warn("   Missing categories: {$stats['no_cat']}");
    }

    // ═════════════════════════════════════════════════════════
    // THE CATALOGUE
    // Format: 'category-slug' => [ ['Product Name', price, 'audience'], ... ]
    // ═════════════════════════════════════════════════════════

    private function catalog(): array
    {
        return [
            // ═══════════ SPORTS & ATHLETIC (95 products) ═══════════
            'running-shoes' => [
                ['Nike Pegasus 41', 12500, 'men,women'],
                ['Adidas Ultraboost 5', 19500, 'men,women'],
                ['ASICS Gel-Nimbus 27', 18000, 'men,women'],
                ['Brooks Ghost 16', 15000, 'men,women'],
                ['New Balance Fresh Foam 1080 v14', 19000, 'men,women'],
            ],
            'walking-shoes' => [
                ['Skechers GO WALK 7', 8000, 'men,women'],
                ['Skechers Arch Fit 2.0', 8500, 'men,women'],
                ['New Balance 928v3', 14000, 'men,women'],
                ['Hoka Transport', 16000, 'men,women'],
                ['ASICS Gel-Contend 9', 9500, 'men,women'],
            ],
            'training-shoes' => [
                ['Nike Free Metcon 6', 13000, 'men,women'],
                ['Adidas Dropset 3', 14000, 'men,women'],
                ['Reebok Nano X4', 15000, 'men,women'],
                ['Under Armour TriBase Reign 6', 13500, 'men,women'],
                ['Puma Fuse 3.0', 12000, 'men,women'],
            ],
            'gym-shoes' => [
                ['Nike Metcon 9', 15500, 'men,women'],
                ['Adidas Everyset Trainer', 10000, 'men,women'],
                ['Reebok Flexagon Force 4', 8500, 'men,women'],
                ['Under Armour Charged Commit TR 4', 9000, 'men,women'],
                ['Puma PWRFrame TR 3', 10000, 'men,women'],
            ],
            'cross-training-shoes' => [
                // Nike Metcon 9, Reebok Nano X4 already exist → skipped
                ['Under Armour Project Rock 6', 14500, 'men,women'],
                ['Inov-8 F-Lite 260 V2', 13500, 'men,women'],
                ['Nobull Trainer+', 16500, 'men,women'],
            ],
            'basketball-shoes' => [
                ['Nike LeBron 22', 20000, 'men,women'],
                ['Nike KD 17', 17000, 'men,women'],
                ['Air Jordan 39', 22000, 'men,women'],
                ['Adidas Harden Vol. 9', 16500, 'men,women'],
                ['Puma MB.04', 14000, 'men,women'],
            ],
            'football-boots' => [
                ['Nike Mercurial Vapor 16 Elite FG', 26000, 'men,women'],
                ['Adidas Predator Elite FG', 28000, 'men,women'],
                ['Adidas F50 Elite FG', 25000, 'men,women'],
                ['Puma Future 8 Ultimate FG', 27000, 'men,women'],
                ['Nike Phantom GX 2 Elite FG', 26000, 'men,women'],
            ],
            'futsal-shoes' => [
                ['Nike Lunar Gato II', 12000, 'men,women'],
                ['Adidas Top Sala Competition', 11000, 'men,women'],
                ['Joma Top Flex', 8500, 'men,women'],
                ['Munich Continental V2', 10000, 'men,women'],
                ['Puma Ultra Play IT', 9500, 'men,women'],
            ],
            'artificial-turf-football-shoes' => [
                ['Nike Mercurial Vapor 16 Academy TF', 13000, 'men,women'],
                ['Adidas Predator League TF', 14000, 'men,women'],
                ['Adidas F50 League TF', 12000, 'men,women'],
                ['Puma Future 8 Play TT', 10000, 'men,women'],
                ['Nike Tiempo Legend 10 Academy TF', 13000, 'men,women'],
            ],
            'rugby-boots' => [
                ['Adidas Kakari Elite SG', 18000, 'men,women'],
                ['Adidas RS15 Pro SG', 19000, 'men,women'],
                ['Canterbury Phoenix Genesis Elite', 20000, 'men,women'],
                ['Mizuno Waitangi II', 15000, 'men,women'],
                ['Gilbert Kaizen 3.0', 16000, 'men,women'],
            ],
            'tennis-shoes' => [
                ['NikeCourt Air Zoom Vapor 12', 17500, 'men,women'],
                ['Adidas Barricade 13', 16000, 'men,women'],
                ['ASICS Gel-Resolution X', 17000, 'men,women'],
                ['Wilson Rush Pro 4.5', 14000, 'men,women'],
                ['New Balance Fresh Foam X CT-Rally', 15000, 'men,women'],
            ],
            'volleyball-shoes' => [
                ['ASICS Sky Elite FF 3', 18000, 'men,women'],
                ['Mizuno Wave Lightning Z8', 16000, 'men,women'],
                ['Mizuno Wave Momentum 3', 17000, 'men,women'],
                ['Adidas Crazyflight 6', 14000, 'men,women'],
                ['Nike Zoom Hyperset 2', 13000, 'men,women'],
            ],
            'badminton-shoes' => [
                ['Yonex Power Cushion 65 Z4', 15000, 'men,women'],
                ['Yonex Aerus Z2', 17000, 'men,women'],
                ['Victor A970ACE', 14000, 'men,women'],
                ['Li-Ning Ranger Lite', 12000, 'men,women'],
                ['ASICS Gel-Blade 9', 13000, 'men,women'],
            ],
            'athletics-spikes' => [
                ['Nike ZoomX Dragonfly 2', 22000, 'men,women'],
                ['Adidas Adizero Avanti TYO', 20000, 'men,women'],
                ['Puma evoSPEED Distance Nitro Elite+', 18000, 'men,women'],
                ['New Balance FuelCell SuperComp MD-X', 21000, 'men,women'],
                ['ASICS Metaspeed LD 2', 23000, 'men,women'],
            ],
            'track-field-shoes' => [
                ['Nike Zoom Rival Multi', 10000, 'men,women'],
                ['Adidas Adizero Finesse', 9500, 'men,women'],
                ['Puma evoSPEED Sprint 14', 11000, 'men,women'],
                ['New Balance FuelCell SD-X', 10000, 'men,women'],
                ['ASICS Hyper MD 8', 9000, 'men,women'],
            ],
            'golf-shoes' => [
                ['Nike Air Zoom Victory Tour 3', 19000, 'men,women'],
                ['Adidas Tour360 24', 22000, 'men,women'],
                ['FootJoy Pro/SLX', 20000, 'men,women'],
                ['Puma Ignite Elevate', 17000, 'men,women'],
                ['ECCO Biom C4', 21000, 'men,women'],
            ],
            'cycling-shoes' => [
                ['Shimano RC3', 15000, 'men,women'],
                ['Shimano RC7', 25000, 'men,women'],
                ['Giro Cadet', 18000, 'men,women'],
                ['Specialized Torch 2.0', 17000, 'men,women'],
                ['Fizik Tempo Overcurve R5', 16000, 'men,women'],
            ],
            'boxing-shoes' => [
                ['Nike HyperKO 2', 18000, 'men,women'],
                ['Adidas Box Hog 4', 13000, 'men,women'],
                ['Adidas Speedex 23', 12000, 'men,women'],
                ['Everlast Elite 2', 10000, 'men,women'],
                ['ASICS Matflex 7', 9000, 'men,women'],
            ],
            'wrestling-shoes' => [
                ['ASICS Matflex 7', 9000, 'men,women'],
                ['ASICS Snapdown 4', 10000, 'men,women'],
                ['Adidas Combat Speed 5', 11000, 'men,women'],
                ['Nike Inflict 3', 12000, 'men,women'],
                ['Rudis Colt 2.0', 13000, 'men,women'],
            ],

            // ═══════════ CASUAL SHOES (60 products) ═══════════
            'casual-leather-shoes' => [
                ['Clarks Un Costa Lace', 12000, 'men'],
                ['Timberland Bradstreet', 14000, 'men'],
                ['ECCO Soft 7', 16000, 'men,women'],
                ['Rockport Classic Lite', 11000, 'men'],
                ['Geox U Spherica', 13500, 'men'],
            ],
            'canvas-shoes' => [
                // Converse Chuck Taylor All Star, Vans Authentic already exist → skipped by name dedup
                ['Keds Champion', 6000, 'women'],
                ['Superga 2750', 7500, 'men,women,unisex'],
                ['TOMS Alpargata Classic', 7500, 'men,women'],
            ],
            'slip-on-shoes' => [
                // Vans Classic Slip-On already exists → skipped
                ['Skechers Summits', 6500, 'men,women'],
                ['Skechers Equalizer 5.0', 7000, 'men'],
                ['Clarks Cotrell Free', 10000, 'men'],
                ['Merrell Jungle Moc', 12000, 'men,women'],
            ],
            'boat-shoes' => [
                ['Sperry Authentic Original', 12000, 'men,women'],
                ['Sebago Docksides Portland', 15000, 'men,women'],
                ['Timberland Classic Boat Shoe', 14000, 'men,women'],
                ['Clarks ATL Trek Sea', 10000, 'men'],
                ['Rockport Perth', 11000, 'men'],
            ],
            'deck-shoes' => [
                ['Sperry Gold Cup Authentic Original', 18000, 'men,women'],
                ['Sebago Portland Waxed', 16000, 'men'],
                ['Timberland Classic 2-Eye Boat Shoe', 15000, 'men'],
                ['Dubarry Regatta', 20000, 'men,women'],
                ['Helly Hansen Ahiga V4 Hydropower', 13000, 'men,women'],
            ],
            'moccasins' => [
                ['Minnetonka Classic Driver', 10000, 'men,women'],
                ['UGG Ascot', 14000, 'men'],
                ['Clarks Wallabee', 15000, 'men,women'],
                ['L.L.Bean Wicked Good Moccasins', 13000, 'men,women'],
                ['G.H. Bass Larson Moccasin', 12000, 'men'],
            ],
            'driving-shoes' => [
                ["Tod's Gommino", 35000, 'men,women'],
                ['Gucci Jordaan Driving Loafer', 45000, 'men,women'],
                ['Cole Haan Grant Driver', 15000, 'men'],
                ['Geox Moner', 13000, 'men'],
                ['Salvatore Ferragamo Parigi Driver', 38000, 'men'],
            ],
            'casual-loafers' => [
                ['G.H. Bass Weejuns Larson', 12000, 'men,women'],
                ['Clarks Bradley Step', 10000, 'men'],
                ['Skechers Expected Avillo', 8000, 'men'],
                ['ECCO Helsinki 2', 14000, 'men'],
                ['Hush Puppies Leighton', 9500, 'men'],
            ],
            'espadrilles' => [
                ['TOMS Alpargata Rope', 8000, 'men,women'],
                ['Castañer Pablo', 12000, 'men'],
                ['Soludos Original Dali', 9000, 'men,women'],
                ['Toni Pons Teide', 10000, 'men,women'],
                ['Manebí Hamptons', 11000, 'men,women'],
            ],
            'clogs' => [
                ['Crocs Classic Clog', 5000, 'men,women,unisex'],
                ['Birkenstock Boston', 16000, 'men,women,unisex'],
                ['Crocs Bistro Clog', 6500, 'men,women'],
                ['Dansko Professional Clog', 18000, 'men,women'],
                ['Skechers Foamies Arch Fit Clog', 7000, 'men,women'],
            ],
            'casual-lace-up-shoes' => [
                ['Clarks Bradley Walk', 10000, 'men'],
                ['Timberland Davis Square', 13000, 'men'],
                ['ECCO Track 25', 15000, 'men'],
                ['Rockport Eureka', 11000, 'men'],
                ['Geox U Nebula', 12000, 'men'],
            ],
            'everyday-comfort-shoes' => [
                // ECCO Soft 7 & New Balance 928v3 already exist → skipped
                ['Skechers Arch Fit', 8500, 'men,women'],
                ['Clarks Un Loop', 10000, 'men'],
                ['Hush Puppies Power Walker', 9000, 'men,women'],
            ],

            // ═══════════ FORMAL & OFFICIAL (55 products) ═══════════
            'oxford-shoes' => [
                ['Clarks Tilden Cap', 12000, 'men'],
                ['Allen Edmonds Park Avenue', 35000, 'men'],
                ["Johnston & Murphy Melton", 20000, 'men'],
                ['Cole Haan Lenox Hill', 18000, 'men'],
                ["Church's Consul", 45000, 'men'],
            ],
            'derby-shoes' => [
                ['Clarks Batcombe Cap', 13000, 'men'],
                ['Dr. Martens 1461', 14000, 'men,women'],
                ['ECCO Citytray Derby', 16000, 'men'],
                ['Loake 1880 Aldwych Derby', 30000, 'men'],
                ['Meermin Classic Derby', 22000, 'men'],
            ],
            'brogue-shoes' => [
                ['Clarks Banbury Walk', 12000, 'men'],
                ['Allen Edmonds Strand', 32000, 'men'],
                ["Church's Grafton", 48000, 'men'],
                ['Loake 1880 Buckingham', 31000, 'men'],
                ['Barker McClean', 28000, 'men'],
            ],
            'monk-strap-shoes' => [
                ['Magnanni Marco', 38000, 'men'],
                ['Mezlan Double Monk', 25000, 'men'],
                ['Allen Edmonds Mora 2.0', 33000, 'men'],
                ['Loake 1880 Pimlico', 29000, 'men'],
                ["Church's Monkton", 50000, 'men'],
            ],
            'formal-loafers' => [
                ['Gucci Jordaan Loafer', 42000, 'men,women'],
                ['G.H. Bass Weejuns', 12000, 'men,women'],
                ["Tod's City Gommino Loafer", 34000, 'men'],
                ['Salvatore Ferragamo Gancini Loafer', 40000, 'men'],
                ['Cole Haan Pinch Penny Loafer', 16000, 'men'],
            ],
            'wholecut-shoes' => [
                ['Gaziano & Girling Deco', 65000, 'men'],
                ['Carmina Wholecut Oxford', 40000, 'men'],
                ['John Lobb William II Wholecut', 70000, 'men'],
                ['Meermin Wholecut Oxford', 24000, 'men'],
                ['Santoni Wholecut Oxford', 42000, 'men'],
            ],
            'formal-lace-up-shoes' => [
                ['Clarks Tilden Walk', 11000, 'men'],
                ['Rockport Total Motion', 14000, 'men'],
                ['Hush Puppies Expert', 10000, 'men'],
                ["Johnston & Murphy XC4", 18000, 'men'],
            ],
            'formal-slip-on-shoes' => [
                ['Clarks Tilden Free', 11000, 'men'],
                ['Florsheim Midtown', 14000, 'men'],
                ['Rockport Style Leader 2', 13000, 'men'],
                ['ECCO Helsinki Slip-On', 15000, 'men'],
                ['Hush Puppies Gil', 10000, 'men'],
            ],
            'wedding-shoes' => [
                ['Jimmy Choo Romy', 62000, 'women'],
                ['Manolo Blahnik Hangisi', 85000, 'women'],
                ['Christian Louboutin So Kate', 75000, 'women'],
                // Magnanni Marco exists in Monk Strap → skipped
                ['Salvatore Ferragamo Tramezza Oxford', 55000, 'men'],
            ],
            'corporate-shoes' => [
                // Clarks Tilden Cap, ECCO Helsinki 2, Hush Puppies Expert, Florsheim Midtown — all already created → skipped
                ['Rockport Essential Details', 12000, 'men'],
            ],
            'dress-shoes' => [
                ['Allen Edmonds Fifth Avenue', 36000, 'men'],
                ["Church's Shannon", 46000, 'men'],
                // Magnanni Marco exists → skipped
                ['Salvatore Ferragamo Tramezza', 50000, 'men'],
                ['Hugo Boss Kensington', 22000, 'men'],
            ],

            // ═══════════ WOMEN'S HEELS (60 products) ═══════════
            'high-heels' => [
                ['Christian Louboutin Kate 100', 82000, 'women'],
                ['Jimmy Choo Anouk 100', 70000, 'women'],
                ['Manolo Blahnik BB 105', 78000, 'women'],
                ['Gianvito Rossi Gianvito 105', 65000, 'women'],
                ['Aquazzura So Nude 105', 60000, 'women'],
            ],
            'stiletto-heels' => [
                ['Christian Louboutin So Kate', 75000, 'women'],
                ['Jimmy Choo Romy 100', 68000, 'women'],
                ['Gianvito Rossi Plexi 105', 62000, 'women'],
                ['Steve Madden Daisie', 12000, 'women'],
                ['Aldo Stessy', 10000, 'women'],
            ],
            'block-heels' => [
                ['Clarks Kataleyna Rose', 14000, 'women'],
                ['Naturalizer Vera', 13000, 'women'],
                ['Steve Madden Irenee', 15000, 'women'],
                ['Aldo Stessy Block', 11000, 'women'],
                ['Nine West Tatiana Block', 12000, 'women'],
            ],
            'kitten-heels' => [
                ["Dior J'Adior Slingback", 85000, 'women'],
                ['Prada Brushed Leather Slingbacks', 78000, 'women'],
                ['Stuart Weitzman Anny 50', 55000, 'women'],
                ['Sam Edelman Bianka', 13000, 'women'],
                ['Aldo Kedarith', 10000, 'women'],
            ],
            'wedge-heels' => [
                ['Clarks Annadel Eirwyn', 14000, 'women'],
                ['Skechers Beverlee', 10000, 'women'],
                ['TOMS Monica Wedge', 12000, 'women'],
                ['Naturalizer Bristol', 13000, 'women'],
                ['Steve Madden Kimmie', 15000, 'women'],
            ],
            'platform-heels' => [
                ['Steve Madden Skylar', 17000, 'women'],
                ['Versace Medusa Aevitas', 95000, 'women'],
                ['Valentino Garavani Tan-Go', 88000, 'women'],
                ['Gucci Signoria Platform', 75000, 'women'],
                ['Jessica Simpson Calie', 14000, 'women'],
            ],
            'court-shoes' => [
                ['Clarks Linvale Jerica', 14000, 'women'],
                ['Naturalizer Michelle', 13000, 'women'],
                ['Nine West Tatiana', 12000, 'women'],
                ['Sam Edelman Hazel', 15000, 'women'],
                // Aldo Stessy already exists in Stiletto Heels → skipped
            ],
            'slingback-heels' => [
                ['Chanel Two-Tone Slingbacks', 120000, 'women'],
                // Dior J'Adior Slingback already exists in Kitten Heels → skipped
                ['Prada Patent Leather Slingbacks', 80000, 'women'],
                ['Valentino Garavani VLogo Slingback', 90000, 'women'],
                ['Jimmy Choo Saeda Slingback', 72000, 'women'],
            ],
            'peep-toe-heels' => [
                ['Michael Kors Berkley Peep-Toe', 18000, 'women'],
                ['Jessica Simpson Calie Peep-Toe', 14000, 'women'],
                ['Nine West Flax Peep-Toe', 12000, 'women'],
                ['Steve Madden Carrson', 15000, 'women'],
                ['Naturalizer Bristol Peep-Toe', 13000, 'women'],
            ],
            'ankle-strap-heels' => [
                ['Stuart Weitzman Nudistcurve', 58000, 'women'],
                ['Jimmy Choo Minny', 65000, 'women'],
                // Steve Madden Carrson already exists in Peep-Toe → skipped
                ['Aldo Abiralia', 11000, 'women'],
                ['Badgley Mischka Kiara', 32000, 'women'],
            ],
            'party-heels' => [
                ['Steve Madden Vinetta', 15000, 'women'],
                ['Jessica Simpson Prizma', 13000, 'women'],
                ['Aldo Aferawien', 12000, 'women'],
                ['Schutz Keefa', 28000, 'women'],
                ['Badgley Mischka Giana', 30000, 'women'],
            ],
            'wedding-heels' => [
                // Jimmy Choo Romy, Manolo Blahnik Hangisi already exist in batch 2 → skipped
                // Badgley Mischka Kiara exists in Ankle-Strap → skipped
                ['Bella Belle Etta', 25000, 'women'],
                ['Stuart Weitzman Bridal Nudist', 60000, 'women'],
            ],

            // ═══════════ FLATS & EVERYDAY WOMEN'S SHOES (45 products) ═══════════
            'ballet-flats' => [
                ['Tieks Classic Ballet Flat', 30000, 'women'],
                ["Rothy's The Flat", 22000, 'women'],
                ['Sam Edelman Felicia', 12000, 'women'],
                ['Tory Burch Minnie Travel Ballet Flat', 28000, 'women'],
                ['Repetto Cendrillon', 32000, 'women'],
            ],
            'pointed-toe-flats' => [
                ['Sam Edelman Michaela', 13000, 'women'],
                ["Rothy's The Point", 22000, 'women'],
                ['Birdies The Starling', 25000, 'women'],
                // Tory Burch Minnie Travel Ballet Flat exists in Ballet Flats → skipped
                ['Naturalizer Flexy', 11000, 'women'],
            ],
            'mary-jane-shoes' => [
                ['Dr. Martens Polley', 18000, 'women'],
                ['Camper Right Nina', 16000, 'women'],
                ['Clarks Orinoco 2 Mary Jane', 14000, 'women'],
                ['Melissa Ultragirl', 9000, 'women'],
                ["Rothy's The Mary Jane", 22000, 'women'],
            ],
            'flat-loafers' => [
                // Gucci Jordaan Loafer exists in Formal Loafers (batch 2) → skipped
                ['Tory Burch Minnie Travel Loafer', 28000, 'women'],
                ['G.H. Bass Whitney Weejuns', 14000, 'women'],
                ['Sam Edelman Loraine', 13000, 'women'],
                // Cole Haan Pinch Penny Loafer exists in Formal Loafers (batch 2) → skipped
            ],
            'womens-moccasins' => [
                ['Minnetonka Kilty Suede Moccasin', 10000, 'women'],
                ['UGG Ansley', 14000, 'women'],
                // L.L.Bean Wicked Good Moccasins exists in Moccasins (batch 2) → skipped
                ['Clarks Pure Tone Moccasin', 11000, 'women'],
                ['Dearfoams Moccasin Slipper', 6000, 'women'],
            ],
            'womens-slip-on-shoes' => [
                ['Skechers GO WALK Flex', 8000, 'women'],
                // Vans Classic Slip-On exists (batch 1) → skipped
                ['Skechers Ultra Flex 3.0', 8500, 'women'],
                ['TOMS Alpargata', 7500, 'women'],
                ['Clarks Sillian Paz', 10000, 'women'],
            ],
            'womens-casual-lace-ups' => [
                ['Clarks Nalle Lace', 10000, 'women'],
                ["ECCO Soft 7 Women's", 16000, 'women'],
                ['Geox D Jaysen', 12000, 'women'],
                ['Skechers Bobs B Cute', 7000, 'women'],
                ['Naturalizer Morrison', 11000, 'women'],
            ],
            'womens-dress-flats' => [
                // Tory Burch Minnie, Sam Edelman Michaela already exist → skipped
                ['Michael Kors Lillie Ballet Flat', 22000, 'women'],
                ['Cole Haan Tali Bow Ballet Flat', 18000, 'women'],
                ['Naturalizer Vivienne', 12000, 'women'],
            ],
            'womens-comfort-shoes' => [
                // Skechers Arch Fit 2.0, Clarks Un Loop, ECCO Soft 7, Hush Puppies Power Walker, New Balance 928v3 — all exist → skipped
                ['Clarks Un Rio Tie', 11000, 'women'],
            ],

            // ═══════════ SANDALS (70 products) ═══════════
            'flat-sandals' => [
                ['Birkenstock Arizona', 12000, 'men,women,unisex'],
                ['Teva Original Universal', 9000, 'men,women'],
                ['Clarks Mira Bay', 10000, 'women'],
                ['Reef Cushion Bounce', 8500, 'men,women'],
                ['ECCO Flowt', 11000, 'men,women'],
            ],
            'leather-sandals' => [
                ['Birkenstock Arizona Leather', 16000, 'men,women'],
                ['Clarks Brixby Shore', 12000, 'men'],
                ['Teva Universal Leather', 11000, 'men,women'],
                ['ECCO Offroad', 13000, 'men,women'],
                ['OluKai Ohana Leather', 14000, 'men,women'],
            ],
            'fashion-sandals' => [
                ['Steve Madden Hadyn', 12000, 'women'],
                // Aldo Abiralia exists in Ankle-Strap Heels (batch 3) → skipped
                ['Guess Ederla', 14000, 'women'],
                ['Michael Kors Kenzie', 18000, 'women'],
                ['Schutz Arissa', 22000, 'women'],
            ],
            'gladiator-sandals' => [
                ['Ancient Greek Sandals Ikaria', 22000, 'women'],
                ['Stuart Weitzman Nudist Gladiator', 55000, 'women'],
                ['Steve Madden Greece', 13000, 'women'],
                ['ASOS DESIGN Gladiator Sandals', 8000, 'women'],
                ['Dolce Vita Noles', 14000, 'women'],
            ],
            'fisherman-sandals' => [
                ['Birkenstock Milano', 14000, 'men,women'],
                ['Clarks Brixby Fisherman', 12000, 'men'],
                ['Teva Omnium 2', 13000, 'men'],
                ['Keen Newport H2', 15000, 'men,women'],
                ['Dr. Martens Voss Fisherman', 16000, 'women'],
            ],
            'sport-sandals' => [
                ['Teva Hurricane XLT2', 11000, 'men,women'],
                // Keen Newport H2 exists in Fisherman Sandals → skipped
                ['Merrell Kahuna Web', 10000, 'men,women'],
                ['Adidas Terrex Hydroterra', 12000, 'men,women'],
                ['Columbia Konos TRS', 10500, 'men,women'],
            ],
            'hiking-sandals' => [
                ['Teva Terra Fi 5 Universal', 13000, 'men,women'],
                // Keen Newport H2 exists → skipped
                ['Merrell All Out Blaze Sieve', 11000, 'men,women'],
                ['Chaco Z/Cloud', 14000, 'men,women'],
                ['ECCO Yucatan', 15000, 'men,women'],
            ],
            'slide-sandals' => [
                ['Adidas Adilette Aqua', 4000, 'men,women'],
                ['Nike Victori One', 4500, 'men,women'],
                ['Puma Cool Cat 2.0', 4500, 'men,women'],
                ['Under Armour Ignite Pro', 5000, 'men,women'],
                ['Crocs Mellow Slide', 6000, 'men,women'],
            ],
            'flip-flops' => [
                ['Havaianas Top', 3500, 'men,women'],
                // Adidas Adilette Comfort appears in Open-Toe Slippers & Indoor Slides — first-seen will land in Flip-Flops
                ['Adidas Adilette Comfort', 5000, 'men,women'],
                ['Nike Kawa Slide', 4500, 'men,women'],
                ['Reef Fanning', 7000, 'men'],
                ['Ipanema Classic', 4000, 'women'],
            ],
            'platform-sandals' => [
                ['Crocs Brooklyn Platform', 8500, 'women'],
                // Steve Madden Kimmie exists in Wedge Heels (batch 3) → skipped
                ['Melissa Possession Platform', 11000, 'women'],
                ['Dr. Martens Voss Quad', 16000, 'women'],
                ['Teva Flatform Universal', 13000, 'women'],
            ],
            'wedge-sandals' => [
                // Clarks Annadel Eirwyn, TOMS Monica Wedge, Skechers Beverlee, Naturalizer Bristol — all exist in Wedge Heels (batch 3) → skipped
                ['Vionic Amber', 14000, 'women'],
            ],
            'dress-sandals' => [
                // Steve Madden Irenee, Naturalizer Vera, Aldo Stessy, Badgley Mischka Giana — all exist in batch 3 → skipped
                ['Stuart Weitzman Nudist', 58000, 'women'],
            ],
            'strappy-sandals' => [
                // Steve Madden Carrson, Aldo Aferawien, Schutz Keefa — exist in batch 3 → skipped
                ['Sam Edelman Bay', 13000, 'women'],
                ['Ancient Greek Sandals Clio', 20000, 'women'],
            ],
            'beach-sandals' => [
                ['Havaianas Slim', 4000, 'women'],
                ['Reef Santa Ana', 7500, 'men,women'],
                // Adidas Adilette Shower appears in Bathroom, Shower, Swimming Pool — first-seen will land here if not earlier
                ['Adidas Adilette Shower', 4500, 'men,women'],
                ['Crocs Classic Sandal', 5500, 'men,women'],
                ['Ipanema Anatômica', 4500, 'women'],
            ],

            // ═══════════ SLIPPERS & INDOOR FOOTWEAR (45 products) ═══════════
            'house-slippers' => [
                ['UGG Scuffette II', 12000, 'women'],
                ['UGG Scuff', 12000, 'men'],
                ['Dearfoams Fireside Sydney', 6000, 'women'],
                ['Hush Puppies Slipper', 7000, 'men'],
                ['Crocs Classic Slipper', 5000, 'men,women'],
            ],
            'bedroom-slippers' => [
                ['UGG Tasman', 14000, 'men,women'],
                ['UGG Disquette', 13000, 'women'],
                ['Sorel Nakiska Slide II', 11000, 'women'],
                ['Dearfoams Memory Foam Clog', 6500, 'men,women'],
                ['Isotoner Microsuede Slipper', 5500, 'men,women'],
            ],
            'open-toe-slippers' => [
                // Adidas Adilette Comfort exists in Flip-Flops → skipped
                // Nike Victori One exists in Slide Sandals → skipped
                // Puma Cool Cat 2.0 exists in Slide Sandals → skipped
                ['Crocs Classic Slide', 5000, 'men,women'],
                // Under Armour Ignite Pro exists in Slide Sandals → skipped
            ],
            'closed-toe-slippers' => [
                // UGG Scuffette II, UGG Ascot — UGG Scuffette in House Slippers, UGG Ascot in Moccasins (batch 2) → skipped
                ['Dearfoams Fireside Moc', 6500, 'men,women'],
                ['Minnetonka Chesney', 9000, 'women'],
                ['Isotoner Classic Moccasin', 6000, 'men,women'],
            ],
            'bathroom-slippers' => [
                // Adidas Adilette Aqua exists in Slide Sandals → skipped
                ['Nike Kawa Shower', 4500, 'men,women'],
                // Crocs Classic Slide exists in Open-Toe Slippers → skipped
                ['Puma Divecat v2', 4500, 'men,women'],
                // Havaianas Top exists in Flip-Flops → skipped
            ],
            'shower-slippers' => [
                // Adidas Adilette Shower exists in Beach Sandals → skipped
                ['Nike Victori One Shower', 5000, 'men,women'],
                ['Under Armour Locker IV', 4500, 'men,women'],
                // Puma Divecat v2 exists in Bathroom Slippers → skipped
                ['Speedo Atami II', 4000, 'men,women'],
            ],
            'memory-foam-slippers' => [
                ['Skechers Keepsakes Ice Angel', 7500, 'women'],
                ['Skechers Keepsakes Lite', 7000, 'women'],
                // Dearfoams Memory Foam Clog exists in Bedroom Slippers → skipped
                ['Isotoner Memory Foam Slipper', 6000, 'men,women'],
                ['Vionic Gemma Mule', 14000, 'women'],
            ],
            'fur-slippers' => [
                ['UGG Fluff Yeah', 15000, 'women'],
                ['UGG Oh Yeah', 14000, 'women'],
                ['Steve Madden Fuzz', 8000, 'women'],
                // Sorel Nakiska Slide II exists in Bedroom Slippers → skipped
                ['EMU Australia Mayberry', 11000, 'women'],
            ],
            'indoor-slides' => [
                // Adidas Adilette Comfort exists in Flip-Flops → skipped
                ['Nike Calm Slide', 5500, 'men,women'],
                // Crocs Mellow Slide exists in Slide Sandals → skipped
                ['Puma Leadcat 2.0', 4500, 'men,women'],
                ['Under Armour Ignite Select', 5000, 'men,women'],
            ],

            // ═══════════ BOOTS (85 products) ═══════════
            'ankle-boots' => [
                ['Dr. Martens 1460 Pascal', 18000, 'men,women'],
                ['Clarks Orinoco Club', 14000, 'women'],
                ['Timberland Nellie Chukka', 16000, 'women'],
                ['ECCO Sculpted LX 35', 18000, 'women'],
                ['Steve Madden Troopa', 14000, 'women'],
            ],
            'chelsea-boots' => [
                ['Blundstone 500', 22000, 'men,women'],
                ['Dr. Martens 2976', 19000, 'men,women'],
                ['Timberland Courmayeur Valley', 17000, 'women'],
                ['Clarks Clarkdale Chelsea', 15000, 'men,women'],
                ['RM Williams Craftsman', 45000, 'men'],
            ],
            'chukka-boots' => [
                ['Clarks Desert Boot', 14000, 'men,women'],
                ['Timberland Davis Square Chukka', 16000, 'men'],
                ['ECCO Turn Chukka', 15000, 'men'],
                ['Rockport Rugged Bucks', 13000, 'men'],
                ['Thursday Scout', 18000, 'men'],
            ],
            'desert-boots' => [
                ['Clarks Originals Desert Boot', 15000, 'men,women'],
                ['Clarks Desert Trek', 14000, 'men,women'],
                ['Astorflex Greenflex', 18000, 'men'],
                ['Sanders Military Desert Boot', 25000, 'men'],
                ['Hush Puppies Desert Boot', 12000, 'men'],
            ],
            'combat-boots' => [
                ['Dr. Martens 1460', 20000, 'men,women'],
                ['Timberland 6-Inch Premium Boot', 24000, 'men,women'],
                ['Palladium Pampa Hi', 13000, 'men,women'],
                ['Steve Madden Troopa 2.0', 16000, 'women'],
                ['Caterpillar Colorado', 18000, 'men,women'],
            ],
            'tactical-boots' => [
                ['5.11 Tactical ATAC 2.0', 18000, 'men,women'],
                ['Salomon Quest 4D Forces 2', 28000, 'men,women'],
                ['Under Armour Valsetz RTS 1.5', 15000, 'men,women'],
                ['Merrell Moab 3 Tactical', 16000, 'men,women'],
                ['Bates GX-8', 17000, 'men,women'],
            ],
            'hiking-boots' => [
                ['Merrell Moab 3 Mid', 16000, 'men,women'],
                ['Salomon X Ultra 4 Mid GTX', 22000, 'men,women'],
                ['Columbia Newton Ridge Plus II', 14000, 'men,women'],
                ['Keen Targhee III Mid', 18000, 'men,women'],
                ['The North Face Hedgehog 3 Mid', 17000, 'men,women'],
            ],
            'trekking-boots' => [
                ['Salomon Quest 4 GTX', 26000, 'men,women'],
                ['Lowa Renegade GTX Mid', 28000, 'men,women'],
                ['Scarpa Zodiac Plus GTX', 30000, 'men,women'],
                ['La Sportiva TX5 GTX', 29000, 'men,women'],
                ['Meindl Bhutan MFS', 32000, 'men,women'],
            ],
            'work-boots' => [
                ['Caterpillar Second Shift', 15000, 'men'],
                ['Timberland PRO Pit Boss', 17000, 'men'],
                ['Red Wing Classic Moc', 32000, 'men'],
                ['Wolverine Floorhand', 14000, 'men'],
                ['KEEN Utility Cincinnati', 20000, 'men,women'],
            ],
            'safety-boots' => [
                ['Caterpillar Threshold', 16000, 'men'],
                ['Timberland PRO Boondock', 22000, 'men,women'],
                ['Red Wing King Toe', 34000, 'men'],
                // KEEN Utility Pittsburgh appears below in Work Boots too — first-seen lands here
                ['KEEN Utility Pittsburgh', 21000, 'men,women'],
                ['Wolverine Raider', 15000, 'men'],
            ],
            'motorcycle-boots' => [
                ['Alpinestars SMX-6 V2', 28000, 'men,women'],
                ['Dainese Torque 3 Out', 32000, 'men,women'],
                ['TCX Street 3 WP', 22000, 'men,women'],
                ['Forma Adventure Low', 20000, 'men,women'],
                ["REV'IT! Discovery GTX", 26000, 'men,women'],
            ],
            'cowboy-boots' => [
                ['Ariat Heritage R Toe', 24000, 'men'],
                ['Justin Bent Rail', 22000, 'men'],
                ['Tony Lama Signature Series', 28000, 'men'],
                ['Lucchese Classic', 45000, 'men,women'],
                ['Dan Post Milwaukee', 20000, 'men'],
            ],
            'knee-high-boots' => [
                ['Stuart Weitzman 5050', 68000, 'women'],
                ['Sam Edelman Penny', 22000, 'women'],
                ['Steve Madden Gable', 18000, 'women'],
                ['Naturalizer Jessie', 16000, 'women'],
                ['Franco Sarto Meyer', 20000, 'women'],
            ],
            'thigh-high-boots' => [
                ['Stuart Weitzman Tieland', 82000, 'women'],
                ['Stuart Weitzman Lowland', 75000, 'women'],
                ['Steve Madden Gorgeous', 24000, 'women'],
                ['Schutz Maryana', 28000, 'women'],
                ['Giuseppe Zanotti Thigh-High Boot', 95000, 'women'],
            ],
            'rain-boots' => [
                ['Hunter Original Tall', 18000, 'men,women'],
                ['Hunter Original Short', 15000, 'men,women'],
                ['Joules Wellibob', 12000, 'women'],
                ['Bogs Classic High', 14000, 'men,women'],
                ['Kamik Heidi', 11000, 'women'],
            ],
            'gumboots' => [
                ['Dunlop Purofort', 13000, 'men,women'],
                ['Hunter Original Play Boot', 14000, 'men,women'],
                ['Bata Industrials PWR 312', 9000, 'men'],
                ['Bekina StepliteX', 12000, 'men,women'],
                ['Gumleaf Field Welly', 10000, 'men,women'],
            ],
            'insulated-boots' => [
                ['Sorel Caribou', 22000, 'men,women'],
                ['Columbia Bugaboot III', 18000, 'men,women'],
                ['The North Face Chilkat V 400', 20000, 'men,women'],
                ['Merrell Thermo Chill Mid', 17000, 'men,women'],
                ['Kamik NationPlus', 15000, 'men'],
            ],

            // ═══════════ SCHOOL SHOES (50 products) ═══════════
            'boys-school-shoes' => [
                ['Clarks Garsden Lace', 10000, 'boys'],
                ['Start-Rite Smart', 9500, 'boys'],
                ['Bata School Smart', 6000, 'boys'],
                ['Geox Federico', 12000, 'boys'],
                ['Hush Puppies Ben', 8500, 'boys'],
            ],
            'girls-school-shoes' => [
                ['Clarks Scala Tap', 10000, 'girls'],
                ['Start-Rite T-Bar', 9500, 'girls'],
                ['Bata School Girls Mary Jane', 6500, 'girls'],
                ['Geox Plie', 11500, 'girls'],
                ['Hush Puppies Sadie', 8500, 'girls'],
            ],
            'black-leather-school-shoes' => [
                // Clarks Garsden Lace, Clarks Scala Tap, Start-Rite Smart, Geox Federico already exist → skipped
                ['Bata Ambassador', 7000, 'men,boys'],
            ],
            'school-loafers' => [
                ['Clarks Scala Loafer', 11000, 'girls'],
                ['Start-Rite Loafer', 9500, 'boys'],
                ['Bata Ambassador Loafer', 7000, 'men,boys'],
                ['Hush Puppies School Loafer', 8500, 'boys'],
                ['Geox Agata', 12000, 'girls'],
            ],
            'school-lace-up-shoes' => [
                // Clarks Garsden Lace, Start-Rite Smart, Geox Federico, Hush Puppies Ben already exist → skipped
                ['Bata School Lace-Up', 6000, 'boys'],
            ],
            'school-buckle-shoes' => [
                // Clarks Scala Tap, Start-Rite T-Bar, Geox Plie, Hush Puppies Sadie already exist → skipped
                ['Bata School Buckle', 6500, 'girls'],
            ],
            'mary-jane-school-shoes' => [
                // All already exist from boys/girls/buckle categories
                ['Bata Mary Jane School Shoe', 6500, 'girls'],
            ],
            'school-sneakers' => [
                ['Adidas Tensaur Sport 2.0', 6500, 'boys,girls'],
                ['Nike Revolution 7', 7000, 'boys,girls'],
                ['Puma Smash 3.0', 6000, 'boys,girls'],
                ['New Balance 574 Kids', 8000, 'boys,girls'],
                ['Skechers Microspec', 5500, 'boys,girls'],
            ],
            'school-sandals' => [
                ['Bata School Sandal', 5000, 'boys,girls'],
                ['Clarks Crown Bloom', 8000, 'girls'],
                ['Geox Karly', 9000, 'girls'],
                ['Start-Rite School Sandal', 7500, 'boys,girls'],
                ['Hush Puppies Kids Sandal', 6500, 'boys,girls'],
            ],
            'school-boots' => [
                ['Dr. Martens 1460 Kids', 12000, 'boys,girls'],
                ['Clarks Astrol', 8500, 'boys'],
                ['Start-Rite School Ankle Boot', 9000, 'boys,girls'],
                ['Geox Casey', 10000, 'girls'],
                ['Timberland 6-Inch Premium Kids', 14000, 'boys,girls'],
            ],

            // ═══════════ KIDS' & BABY FOOTWEAR (60 products) ═══════════
            'baby-shoes' => [
                ['Nike Crib Bootie', 4500, 'unisex'],
                ['Adidas Superstar 360 Infant', 5000, 'unisex'],
                ['Converse Chuck Taylor Cribster', 4000, 'unisex'],
                ['Robeez Soft Soles', 3500, 'unisex'],
                ['Clarks Tiny Gem', 4500, 'girls'],
            ],
            'pre-walker-shoes' => [
                ['Robeez Mini Shoez', 4000, 'unisex'],
                ['Clarks Tiny Toes', 5000, 'unisex'],
                ['Start-Rite Pre-Walker', 4500, 'unisex'],
                ['Pediped Originals', 4800, 'unisex'],
                ['Bobux Soft Sole', 4200, 'unisex'],
            ],
            'first-walker-shoes' => [
                ['Clarks Roamer Star', 6500, 'unisex'],
                ['Bobux Step Up', 5500, 'unisex'],
                ['Stride Rite Soft Motion', 6000, 'unisex'],
                ["Pediped Grip 'n' Go", 5800, 'unisex'],
                ['Start-Rite First Shoes', 5500, 'unisex'],
            ],
            'toddler-shoes' => [
                ['Nike Flex Runner 3', 5500, 'boys,girls'],
                ['Adidas Tensaur Sport 2.0 CF', 5000, 'boys,girls'],
                ['Puma Fun Racer 2', 4500, 'boys,girls'],
                // Skechers Microspec & New Balance 574 Kids already exist in School Sneakers → skipped
            ],
            'kids-sneakers' => [
                ['Nike Air Force 1 Kids', 8000, 'boys,girls'],
                ['Adidas Grand Court 2.0 Kids', 6000, 'boys,girls'],
                ['Puma Smash 3.0 Kids', 5500, 'boys,girls'],
                ['Converse Chuck Taylor Kids', 6000, 'boys,girls'],
                // New Balance 574 Kids already exists → skipped
            ],
            'kids-sports-shoes' => [
                ['Nike Revolution 7 Kids', 6500, 'boys,girls'],
                ['Adidas Runfalcon 5 Kids', 6000, 'boys,girls'],
                ['Puma Flyer Runner Kids', 5500, 'boys,girls'],
                ['ASICS Contend 9 Kids', 6000, 'boys,girls'],
                ['New Balance Fresh Foam Arishi Kids', 7000, 'boys,girls'],
            ],
            'kids-casual-shoes' => [
                ['Vans Old Skool Kids', 6500, 'boys,girls'],
                ['Adidas Grand Court Kids', 5500, 'boys,girls'],
                // Converse Chuck Taylor Kids exists in Kids' Sneakers → skipped
                ['Skechers S-Lights', 6000, 'boys,girls'],
                ['Crocs Classic Clog Kids', 4500, 'boys,girls'],
            ],
            'kids-formal-shoes' => [
                // Clarks Scala Tap, Clarks Garsden Lace, Start-Rite Smart, Geox Federico, Hush Puppies Sadie — all exist from School Shoes → skipped
            ],
            'kids-sandals' => [
                ['Crocs Classic Sandal Kids', 4500, 'boys,girls'],
                ['Teva Hurricane XLT2 Kids', 5500, 'boys,girls'],
                ['Keen Newport H2 Kids', 6500, 'boys,girls'],
                ['Adidas Adilette Aqua Kids', 3500, 'boys,girls'],
                // Clarks Crown Bloom exists in School Sandals → skipped
            ],
            'kids-slippers' => [
                ['Crocs Classic Slipper Kids', 4000, 'boys,girls'],
                ['Skechers Foamies Kids', 4500, 'boys,girls'],
                ['Adidas Adilette Shower Kids', 3500, 'boys,girls'],
                ['Havaianas Kids Top', 3000, 'boys,girls'],
                ['Dearfoams Kids Slipper', 3500, 'boys,girls'],
            ],
            'kids-boots' => [
                // Timberland 6-Inch Premium Kids, Dr. Martens 1460 Kids, Clarks Astrol — exist in School Boots → skipped
                ['Sorel Yoot Pac Nylon', 8000, 'boys,girls'],
                ['Hunter Kids Original', 7000, 'boys,girls'],
            ],
            'kids-school-shoes' => [
                // Bata School Smart, Clarks Garsden Lace, Clarks Scala Tap, Start-Rite Smart, Geox Federico — all exist → skipped
                ['Bata School Smart Kids', 5500, 'boys,girls'],
            ],

            // ═══════════ WORK, INDUSTRIAL & SAFETY (70 products) ═══════════
            'steel-toe-boots' => [
                // Timberland PRO Pit Boss, Red Wing King Toe, KEEN Utility Pittsburgh, Wolverine Raider — exist in batch 5 → skipped
                ['Caterpillar Second Shift Steel Toe', 16000, 'men'],
                ['Wolverine Raider Steel Toe', 15000, 'men'],
            ],
            'composite-toe-boots' => [
                // Timberland PRO Boondock, KEEN Utility Cincinnati — exist in batch 5 → skipped
                ['Reebok Sublite Cushion Work', 14000, 'men,women'],
                ['Wolverine I-90 EPX', 16000, 'men'],
                ['CAT Excavator XL', 15000, 'men'],
            ],
            'safety-shoes' => [
                ['Skechers Work Cankton', 10000, 'men'],
                ['Reebok Work Sublite', 12000, 'men,women'],
                ['Puma Safety Velocity 2.0', 13000, 'men,women'],
                ['U-Power Red Lion', 14000, 'men,women'],
                ['Safety Jogger X0500', 11000, 'men,women'],
            ],
            'protective-work-boots' => [
                ['Caterpillar Diagnostic', 17000, 'men'],
                // Timberland PRO Boondock exists (batch 5) → skipped
                ['Red Wing SuperSole 2.0', 34000, 'men'],
                ['Wolverine Overpass', 15000, 'men'],
                ['KEEN Utility Dover', 19000, 'men,women'],
            ],
            'industrial-gumboots' => [
                ['Dunlop Purofort+', 14000, 'men,women'],
                // Bekina StepliteX, Bogs Classic High, Bata Industrials PWR 312 — exist in batch 5 → skipped
                ['Tingley Airgo', 12000, 'men,women'],
            ],
            'electrical-safety-shoes' => [
                ['Timberland PRO Endurance', 22000, 'men'],
                ['KEEN Utility Flint II', 20000, 'men,women'],
                ['Red Wing King Toe Electrical Hazard', 36000, 'men'],
                ['Wolverine Floorhand EH', 16000, 'men'],
                ['CAT Diagnostic EH', 18000, 'men'],
            ],
            'anti-slip-shoes' => [
                ['Skechers Work Sure Track', 9000, 'men,women'],
                ['Shoes for Crews Old School Low Rider', 8500, 'men,women'],
                ['Crocs Bistro Pro', 6500, 'men,women'],
                ['Birkenstock Profi-Birki', 16000, 'men,women'],
                ['New Balance 626v2', 12000, 'men,women'],
            ],
            'oil-resistant-shoes' => [
                ['Timberland PRO Powertrain Sport', 18000, 'men,women'],
                // Skechers Work Cankton exists in Safety Shoes → skipped
                ['Reebok Work Sublite Cushion', 13000, 'men,women'],
                ['Shoes for Crews Evolution II', 9000, 'men,women'],
                ['Puma Safety Airtwist', 14000, 'men,women'],
            ],
            'chemical-resistant-boots' => [
                ['Dunlop Purofort Thermo+', 18000, 'men,women'],
                ['Bekina StepliteX SolidGrip', 15000, 'men,women'],
                ['Tingley HazProof', 17000, 'men,women'],
                ['Honeywell Servus XTP', 16000, 'men,women'],
                ['Muck Boot Chore Classic', 14000, 'men,women'],
            ],
            'construction-boots' => [
                ['CAT Second Shift', 14000, 'men'],
                // Timberland PRO Pit Boss, Wolverine Raider — exist → skipped
                ['Red Wing Traction Tred Lite', 32000, 'men'],
                // KEEN Utility Cincinnati exists → skipped
            ],
            'agricultural-boots' => [
                ['Dunlop Purofort FieldPRO', 16000, 'men,women'],
                // Muck Boot Chore Classic exists in Chemical-Resistant → skipped
                // Bogs Classic High exists in batch 5 → skipped
                ['Le Chameau Vierzonord', 32000, 'men,women'],
                ['Hunter Balmoral', 22000, 'men,women'],
            ],
            'chef-shoes' => [
                // Crocs Bistro Pro, Birkenstock Profi-Birki, Shoes for Crews Old School Low Rider — exist in Anti-Slip → skipped
                ['Skechers Work Squad SR', 9000, 'men,women'],
                ['Mozo Forza', 10000, 'men,women'],
            ],
            'medical-shoes' => [
                ['Skechers Work Relaxed Fit', 10000, 'men,women'],
                ['Dansko Professional', 19000, 'men,women'],
                ['Birkenstock Super-Birki', 17000, 'men,women'],
                ['Alegria Keli', 15000, 'women'],
                ['Nurse Mates Dove', 11000, 'women'],
            ],
            'nursing-shoes' => [
                ['Dansko XP 2.0', 20000, 'men,women'],
                ['Alegria Debra', 16000, 'women'],
                // Nurse Mates Dove exists in Medical Shoes → skipped
                ['Skechers Max Cushioning Elite SR', 12000, 'men,women'],
                ['Hoka Bondi SR', 22000, 'men,women'],
            ],

            // ═══════════ OUTDOOR & ADVENTURE (45 products) ═══════════
            'trail-running-shoes' => [
                ['Salomon Speedcross 6', 18000, 'men,women'],
                ['Hoka Speedgoat 6', 20000, 'men,women'],
                ['Nike Pegasus Trail 5', 16000, 'men,women'],
                ['ASICS Gel-Trabuco 13', 15000, 'men,women'],
                ['Brooks Cascadia 18', 17000, 'men,women'],
            ],
            'hiking-shoes' => [
                ['Merrell Moab 3', 14000, 'men,women'],
                ['Salomon X Ultra 4', 18000, 'men,women'],
                ['Columbia Crestwood', 10000, 'men,women'],
                ['Keen Targhee III Low', 16000, 'men,women'],
                ['The North Face Vectiv Exploris 2', 17000, 'men,women'],
            ],
            'trekking-shoes' => [
                ['Salomon X Ultra 4 GTX', 20000, 'men,women'],
                ['Lowa Innox Pro GTX', 22000, 'men,women'],
                ['Merrell MQM 3', 15000, 'men,women'],
                ['Scarpa Rush 2 Pro', 19000, 'men,women'],
                ['Adidas Terrex Swift R3', 17000, 'men,women'],
            ],
            'mountaineering-boots' => [
                ['La Sportiva Nepal Cube GTX', 45000, 'men,women'],
                ['Scarpa Mont Blanc Pro GTX', 42000, 'men,women'],
                ['Lowa Alpine Expert II GTX', 44000, 'men,women'],
                ['Mammut Taiss Pro High GTX', 48000, 'men,women'],
                ['Zamberlan Expert Pro GTX', 46000, 'men,women'],
            ],
            'safari-shoes' => [
                // Merrell Moab 3 Mid, Salomon Quest 4 GTX, Columbia Newton Ridge Plus II, Keen Targhee III Mid — exist in Hiking Boots (batch 5) → skipped
                ['Timberland White Ledge Mid', 13000, 'men,women'],
            ],
            'camping-shoes' => [
                ['Merrell Hut Moc 2', 9500, 'men,women'],
                ['Teva ReEmber', 8500, 'men,women'],
                ['North Face ThermoBall Traction Mule', 11000, 'men,women'],
                // Crocs Classic Clog exists in Clogs (batch 2) → skipped
                ['Keen Howser III', 10000, 'men,women'],
            ],
            'water-shoes' => [
                ['Speedo Surfwalker Pro 3.0', 5500, 'men,women'],
                ['Adidas Terrex Climacool Jawpaw', 12000, 'men,women'],
                // Keen Newport H2 exists in Fisherman Sandals (batch 4) → skipped
                ['Merrell Hydro Moc', 8500, 'men,women'],
                ['Columbia Drainmaker XTR', 10000, 'men,women'],
            ],
            'water-sandals' => [
                // Keen Newport H2, Teva Hurricane XLT2, Chaco Z/Cloud, Merrell Kahuna Web, Adidas Terrex Hydroterra — ALL exist in Sport/Hiking Sandals (batch 4) → all skipped
            ],
            'climbing-shoes' => [
                ['La Sportiva Tarantulace', 14000, 'men,women'],
                ['Scarpa Instinct VS', 22000, 'men,women'],
                ['Five Ten Hiangle', 18000, 'men,women'],
                ['Evolv Shaman', 20000, 'men,women'],
                ['Black Diamond Momentum', 12000, 'men,women'],
            ],

            // ═══════════ TRADITIONAL & CULTURAL (30 products) ═══════════
            'maasai-sandals' => [
                ['Maasai Classic Leather Sandal', 4500, 'men,women'],
                ['Maasai Beaded Leather Sandal', 5500, 'men,women'],
                ['Maasai Two-Strap Sandal', 4000, 'men,women'],
                ['Maasai Open-Toe Leather Sandal', 4200, 'men,women'],
                ['Maasai Handmade Warrior Sandal', 6000, 'men,women'],
            ],
            'handmade-leather-sandals' => [
                ['Kenyan Handmade Leather Sandal', 3500, 'men,women'],
                ['Artisan Cross-Strap Leather Sandal', 3800, 'men,women'],
                ['Handstitched Leather Slide', 3200, 'men,women'],
                ['Leather Fisherman Sandal', 4200, 'men,women'],
                ['Handmade Leather T-Bar Sandal', 4000, 'men,women'],
            ],
            'african-leather-sandals' => [
                ['African Heritage Leather Sandal', 4500, 'men,women'],
                ['Ethiopian Handmade Leather Sandal', 4000, 'men,women'],
                ['Kenyan Artisan Leather Sandal', 4200, 'men,women'],
                ['Moroccan Leather Babouche Sandal', 5000, 'men,women'],
                ['Tanzanian Traditional Leather Sandal', 4500, 'men,women'],
            ],
            'akala-recycled-tyre-sandals' => [
                ['Classic Akala Sandal', 2500, 'men,women'],
                ['Akala Double-Strap Sandal', 2800, 'men,women'],
                ['Akala Closed-Toe Sandal', 3200, 'men,women'],
                ['Recycled-Tyre Outdoor Sandal', 3000, 'men,women'],
                ['Handcrafted Akala Trek Sandal', 3500, 'men,women'],
            ],
            'traditional-slip-on-shoes' => [
                ['Moroccan Babouche', 5000, 'men,women'],
                ['Turkish Yemeni Slip-On', 4500, 'men,women'],
                ['Ethiopian Traditional Leather Slip-On', 4800, 'men,women'],
                ['African Handcrafted Leather Mule', 5500, 'men,women'],
                ['Berber Leather Babouche', 5200, 'men,women'],
            ],
            'handcrafted-traditional-shoes' => [
                ['Handwoven African Leather Shoe', 6500, 'men,women'],
                ['Artisan Beaded Leather Shoe', 7500, 'men,women'],
                ['Traditional Embroidered Leather Shoe', 7000, 'men,women'],
                ['Handmade African Leather Loafer', 6000, 'men,women'],
                ['Handcrafted Heritage Slip-On', 5800, 'men,women'],
            ],

            // ═══════════ MEDICAL & COMFORT (40 products) ═══════════
            'orthopedic-shoes' => [
                ['Orthofeet Coral', 18000, 'women'],
                ['Orthofeet Lava', 18000, 'men'],
                ['Drew Force V', 20000, 'men'],
                ['Propet Stability X Strap', 15000, 'men,women'],
                ['Dr. Comfort Performance', 16000, 'men,women'],
            ],
            'diabetic-friendly-shoes' => [
                ['Dr. Comfort Winner', 17000, 'men'],
                ['Dr. Comfort Annie', 17000, 'women'],
                ['Orthofeet Asheville', 19000, 'men'],
                // Orthofeet Coral exists in Orthopedic → skipped
                ['Propet LifeWalker Strap', 14000, 'men,women'],
            ],
            'arch-support-shoes' => [
                ['Vionic Walker Classic', 16000, 'men,women'],
                ['Aetrex Chase', 17000, 'men'],
                ['Brooks Addiction Walker 2', 18000, 'men,women'],
                ['ASICS Gel-Kayano 31', 22000, 'men,women'],
                ['Saucony Guide 18', 19000, 'men,women'],
            ],
            'wide-fit-shoes' => [
                ['New Balance 990v6 Wide', 24000, 'men,women'],
                ['Brooks Ghost 16 Wide', 16000, 'men,women'],
                ['Skechers Arch Fit Wide Fit', 10000, 'men,women'],
                // ASICS Gel-Nimbus 27 Wide — different name from ASICS Gel-Nimbus 27 → new
                ['ASICS Gel-Nimbus 27 Wide', 19000, 'men,women'],
                ['Hoka Bondi 9 Wide', 22000, 'men,women'],
            ],
            'recovery-shoes' => [
                ['OOFOS OOahh Slide', 12000, 'men,women'],
                ['Hoka Ora Recovery Slide 3', 14000, 'men,women'],
                ['Kane Revive', 10000, 'men,women'],
                ['Crocs Mellow Recovery Clog', 7500, 'men,women'],
                ['Adidas Adilette 22', 8000, 'men,women'],
            ],
            'therapeutic-sandals' => [
                ['Vionic Tide II', 14000, 'women'],
                ['OrthoFeet Naples', 15000, 'men'],
                ['Aetrex Jillian', 16000, 'women'],
                // Birkenstock Arizona Soft Footbed — different slug from Birkenstock Arizona → new
                ['Birkenstock Arizona Soft Footbed', 15000, 'men,women'],
                ['Propet TravelActiv', 11000, 'men,women'],
            ],
            'comfort-walking-shoes' => [
                ['Hoka Bondi 9', 22000, 'men,women'],
                ['Skechers Max Cushioning Elite', 11000, 'men,women'],
                ['New Balance 990v6', 24000, 'men,women'],
                ['Brooks Glycerin 22', 20000, 'men,women'],
                // ASICS Gel-Nimbus 27 exists in Running Shoes → skipped
            ],
            'pressure-relief-shoes' => [
                // Orthofeet Asheville exists in Diabetic-Friendly → skipped
                // Orthofeet Coral exists in Orthopedic → skipped
                // Dr. Comfort Winner exists in Diabetic-Friendly → skipped
                // Dr. Comfort Annie exists in Diabetic-Friendly → skipped
                ['Drew Rockford', 21000, 'men'],
            ],

            // ═══════════ DANCE & PERFORMANCE (35 products) ═══════════
            'ballet-shoes' => [
                ['Bloch Performa', 8000, 'women,girls'],
                ['Capezio Hanami', 7500, 'women,girls'],
                ['Sansha Pro 1C', 6500, 'women,girls'],
                ['Grishko Dream Stretch', 9000, 'women,girls'],
                ['So Danca SD16', 7000, 'women,girls'],
            ],
            'jazz-shoes' => [
                ['Capezio EJ2', 8500, 'men,women'],
                ['Bloch Neo-Flex', 9000, 'men,women'],
                ['Sansha Salsette', 7500, 'men,women'],
                ['So Danca TA05', 7000, 'men,women'],
                ['Capezio E-Series Jazz Slip-On', 8000, 'men,women'],
            ],
            'tap-shoes' => [
                ['Capezio Jr. Tyette', 6500, 'girls,boys'],
                ['Bloch Jason Samuels Smith', 14000, 'men,women'],
                ['Capezio CG19', 10000, 'women'],
                ['So Danca TA800', 9500, 'men,women'],
                ['Sansha T-Move', 8500, 'men,women'],
            ],
            'ballroom-dance-shoes' => [
                ['Supadance 1008', 18000, 'women'],
                ['Ray Rose 800', 17000, 'women'],
                ['International Dance Shoes Elite', 19000, 'men'],
                ['Freed of London Ballroom Shoe', 20000, 'men,women'],
                ['Capezio Ballroom Shoe', 12000, 'men,women'],
            ],
            'dance-sneakers' => [
                ['Bloch Boost DRT', 10000, 'men,women'],
                ['Capezio DS24 Rockit', 9500, 'men,women'],
                ['Sansha Salsette 2', 8500, 'men,women'],
                ['Fuego Dance Sneaker', 9000, 'men,women'],
                ['So Danca BL180', 8000, 'men,women'],
            ],
            'character-shoes' => [
                ['Capezio Jr. Footlight', 8500, 'women,girls'],
                ['Bloch Charleston', 9500, 'women,girls'],
                ['So Danca CH52', 8000, 'women,girls'],
                ['Capezio Broadway Hi', 9000, 'women'],
                ['Sansha T-Strap Character Shoe', 7500, 'women,girls'],
            ],
            'pointe-shoes' => [
                ['Bloch Heritage', 12000, 'women'],
                ['Capezio Airess', 11500, 'women'],
                ['Grishko 2007', 13000, 'women'],
                ['Russian Pointe Rubin', 12500, 'women'],
                ['Gaynor Minden Classic Fit', 15000, 'women'],
            ],

            // ═══════════ WATER & BEACH (25 products) ═══════════
            'aqua-shoes' => [
                // Speedo Surfwalker Pro 3.0, Adidas Terrex Jawpaw, Merrell Hydro Moc, Columbia Drainmaker XTR — exist in Water Shoes (batch 8) → skipped
                ['Body Glove 3T Barefoot Cinch', 6000, 'men,women'],
            ],
            'water-sports-shoes' => [
                ['Astral Loyak', 12000, 'men,women'],
                // Adidas Terrex Climacool Jawpaw, Keen Newport H2 — exist in batch 8/4 → skipped
                ['NRS Paddle Wetshoe', 10000, 'men,women'],
                ['Body Glove Dynamo', 7000, 'men,women'],
            ],
            'reef-shoes' => [
                // Speedo Surfwalker Pro (different from Pro 3.0) → new
                ['Speedo Surfwalker Pro', 5000, 'men,women'],
                ['Cressi Minorca', 6500, 'men,women'],
                ['Mares Equator', 6000, 'men,women'],
                ['Seac Reef', 5500, 'men,women'],
                // Body Glove 3T Barefoot Cinch exists in Aqua Shoes → skipped
            ],
            'beach-slides' => [
                // Adidas Adilette Aqua, Nike Calm Slide, Crocs Mellow Slide, Puma Cool Cat 2.0, Havaianas Top — all exist in batch 4 → skipped
                // Nothing new in this category
            ],
            'swimming-pool-shoes' => [
                ['Speedo Pool Surfer', 4500, 'men,women'],
                // Adidas Adilette Shower, Nike Victori One Shower, Under Armour Locker IV — exist in batch 4 → skipped
                ['Arena Hydrosoft II', 5000, 'men,women'],
            ],

            // ═══════════ SPECIALITY (50 products) ═══════════
            'equestrian-riding-shoes' => [
                ['Ariat Heritage IV Paddock', 22000, 'men,women'],
                ['Dublin Evolution Zip Paddock', 14000, 'women'],
                ['Tredstep Donatello II', 24000, 'men,women'],
                ['Mountain Horse Sovereign', 26000, 'men,women'],
                ['Horze Rover Paddock Boot', 15000, 'men,women'],
            ],
            'military-footwear' => [
                ['Belleville 390 TROP', 18000, 'men,women'],
                ['Danner Tachyon 8', 20000, 'men,women'],
                ['Rocky S2V', 22000, 'men,women'],
                // Bates GX-8 exists in Tactical Boots (batch 5) → skipped
                ['Altama OTB Maritime Assault', 16000, 'men,women'],
            ],
            'police-footwear' => [
                // Bates GX-8, 5.11 A.T.A.C. 2.0, Danner Tachyon — all exist in batch 5 → skipped
                ['Magnum Stealth Force 8.0', 17000, 'men,women'],
                ['Rocky Code Blue', 18000, 'men,women'],
            ],
            'security-shoes' => [
                ['Magnum Panther 8.0', 16000, 'men'],
                ['5.11 Norris Tactical', 17000, 'men,women'],
                // Bates GX-8 exists in Tactical Boots → skipped
                // Skechers Work Cankton exists in Safety Shoes → skipped
                ['Rockport Works RK673', 12000, 'men'],
            ],
            'uniform-shoes' => [
                // Clarks Tilden Cap, Rockport Essential Details, Hush Puppies Expert — exist in batch 2 → skipped
                // ECCO Helsinki 2 exists in Casual Loafers → skipped
                ['Dr. Martens 1461', 14000, 'men,women'],
            ],
            'firefighter-boots' => [
                ['Haix Fire Eagle', 42000, 'men,women'],
                ['Haix Fire Flash Gamma', 38000, 'men,women'],
                ['Black Diamond Firefighter Boot', 32000, 'men,women'],
                ['Honeywell Ranger Fire', 28000, 'men,women'],
                ['Globe Supreme', 26000, 'men,women'],
            ],
            'fishing-boots' => [
                ['Simms G3 Guide Boot', 32000, 'men,women'],
                ['Orvis Pro Wading Boot', 28000, 'men,women'],
                ["Korkers Devil's Canyon", 22000, 'men,women'],
                ['Patagonia Forra Wading Boot', 26000, 'men,women'],
                ['Hodgman H3 Wading Boot', 14000, 'men,women'],
            ],
            'bowling-shoes' => [
                ['Dexter SST 8 Pro', 16000, 'men,women'],
                ['Brunswick Vapor', 14000, 'men,women'],
                ['Storm SP3', 15000, 'men,women'],
                ['KR Strikeforce Flyer Mesh', 10000, 'men,women'],
                ['Hammer Power Diesel', 12000, 'men,women'],
            ],
            'skating-shoes' => [
                ['Riedell 120 Celebrity', 24000, 'women'],
                ['Jackson Ultima Mystique', 22000, 'women,girls'],
                ['Edea Overture', 28000, 'women,girls'],
                ['Risport Electra', 26000, 'women,girls'],
                ['Riedell 111 Opal', 20000, 'women,girls'],
            ],
            'snow-boots' => [
                // Sorel Caribou, Columbia Bugaboot III, The North Face Chilkat V 400, Kamik NationPlus, Merrell Thermo Chill Mid — all exist in Insulated Boots (batch 5) → skipped
                // Nothing new in this category
            ],
        ];
    }

    // ═════════════════════════════════════════════════════════
    // HELPERS
    // ═════════════════════════════════════════════════════════

    private function ensureBrands(): array
    {
        $brands = [];
        foreach (array_unique($this->knownBrands) as $name) {
            $brands[$name] = Brand::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true]
            );
        }
        return $brands;
    }

    private function detectBrand(string $productName, array &$brands): string
    {
        $sorted = $this->knownBrands;
        usort($sorted, fn($a, $b) => strlen($b) - strlen($a));

        foreach ($sorted as $brand) {
            if (stripos($productName, $brand) === 0) {
                return $brand;
            }
        }

        // Fallback: first word — with soft-delete awareness
        $fallback = explode(' ', $productName)[0];

        if (!isset($brands[$fallback])) {
            $existing = Brand::withTrashed()
                ->where('slug', Str::slug($fallback))
                ->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $brands[$fallback] = $existing;
            } else {
                $brands[$fallback] = Brand::create([
                    'slug'      => Str::slug($fallback),
                    'name'      => $fallback,
                    'is_active' => true,
                ]);
                $this->command->warn("   ⚠️  Auto-created brand: {$fallback}");
            }
        }

        return $fallback;
    }
    private function normalizeAudience(string $input): array
    {
        $map = [
            'men' => 'men',
            'women' => 'women',
            'unisex' => 'unisex',
            'boys' => 'kids',
            'girls' => 'kids',
            'kids' => 'kids'
        ];
        $result = [];
        foreach (array_map('trim', explode(',', strtolower($input))) as $p) {
            $m = $map[$p] ?? null;
            if ($m && !in_array($m, $result)) $result[] = $m;
        }
        return $result ?: ['men', 'women', 'unisex'];
    }
}
