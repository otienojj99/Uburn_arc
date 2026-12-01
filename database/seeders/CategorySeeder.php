<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Full category tree: [parent_name => [children...]]
     */
    private array $tree = [
        'Sneakers' => [
            'Low-Top Sneakers',
            'High-Top Sneakers',
            'Mid-Top Sneakers',
            'Chunky Sneakers',
            'Classic Sneakers',
            'Retro Sneakers',
            'Minimalist Sneakers',
            'Canvas Sneakers',
            'Leather Sneakers',
            'Slip-On Sneakers',
            'Platform Sneakers',
            'Skate Sneakers',
            'Fashion Sneakers',
            'Lifestyle Sneakers',
            'Designer Sneakers',
        ],
        'Sports & Athletic Shoes' => [
            'Running Shoes',
            'Walking Shoes',
            'Training Shoes',
            'Gym Shoes',
            'Cross-Training Shoes',
            'Basketball Shoes',
            'Football Boots',
            'Futsal Shoes',
            'Artificial Turf Football Shoes',
            'Rugby Boots',
            'Tennis Shoes',
            'Volleyball Shoes',
            'Badminton Shoes',
            'Athletics Spikes',
            'Track & Field Shoes',
            'Golf Shoes',
            'Cycling Shoes',
            'Boxing Shoes',
            'Wrestling Shoes',
        ],
        'Casual Shoes' => [
            'Casual Leather Shoes',
            'Canvas Shoes',
            'Slip-On Shoes',
            'Boat Shoes',
            'Deck Shoes',
            'Moccasins',
            'Driving Shoes',
            'Casual Loafers',
            'Espadrilles',
            'Clogs',
            'Casual Lace-Up Shoes',
            'Everyday Comfort Shoes',
        ],
        'Formal & Official Shoes' => [
            'Oxford Shoes',
            'Derby Shoes',
            'Brogue Shoes',
            'Monk Strap Shoes',
            'Formal Loafers',
            'Wholecut Shoes',
            'Formal Lace-Up Shoes',
            'Formal Slip-On Shoes',
            'Wedding Shoes',
            'Corporate Shoes',
            'Dress Shoes',
        ],
        "Women's Heels" => [
            'High Heels',
            'Stiletto Heels',
            'Block Heels',
            'Kitten Heels',
            'Wedge Heels',
            'Platform Heels',
            'Court Shoes',
            'Slingback Heels',
            'Peep-Toe Heels',
            'Ankle-Strap Heels',
            'Party Heels',
            'Wedding Heels',
        ],
        "Flats & Everyday Women's Shoes" => [
            'Ballet Flats',
            'Pointed-Toe Flats',
            'Mary Jane Shoes',
            'Flat Loafers',
            "Women's Moccasins",
            "Women's Slip-On Shoes",
            "Women's Casual Lace-Ups",
            "Women's Dress Flats",
            "Women's Comfort Shoes",
        ],
        'Sandals' => [
            'Flat Sandals',
            'Leather Sandals',
            'Fashion Sandals',
            'Gladiator Sandals',
            'Fisherman Sandals',
            'Sport Sandals',
            'Hiking Sandals',
            'Slide Sandals',
            'Flip-Flops',
            'Platform Sandals',
            'Wedge Sandals',
            'Dress Sandals',
            'Strappy Sandals',
            'Beach Sandals',
        ],
        'Slippers & Indoor Footwear' => [
            'House Slippers',
            'Bedroom Slippers',
            'Open-Toe Slippers',
            'Closed-Toe Slippers',
            'Bathroom Slippers',
            'Shower Slippers',
            'Memory Foam Slippers',
            'Fur Slippers',
            'Indoor Slides',
        ],
        'Boots' => [
            'Ankle Boots',
            'Chelsea Boots',
            'Chukka Boots',
            'Desert Boots',
            'Combat Boots',
            'Tactical Boots',
            'Hiking Boots',
            'Trekking Boots',
            'Work Boots',
            'Safety Boots',
            'Motorcycle Boots',
            'Cowboy Boots',
            'Knee-High Boots',
            'Thigh-High Boots',
            'Rain Boots',
            'Gumboots',
            'Insulated Boots',
        ],
        'School Shoes' => [
            "Boys' School Shoes",
            "Girls' School Shoes",
            'Black Leather School Shoes',
            'School Loafers',
            'School Lace-Up Shoes',
            'School Buckle Shoes',
            'Mary Jane School Shoes',
            'School Sneakers',
            'School Sandals',
            'School Boots',
        ],
        "Kids' & Baby Footwear" => [
            'Baby Shoes',
            'Pre-Walker Shoes',
            'First-Walker Shoes',
            'Toddler Shoes',
            "Kids' Sneakers",
            "Kids' Sports Shoes",
            "Kids' Casual Shoes",
            "Kids' Formal Shoes",
            "Kids' Sandals",
            "Kids' Slippers",
            "Kids' Boots",
            "Kids' School Shoes",
        ],
        'Work, Industrial & Safety Footwear' => [
            'Steel-Toe Boots',
            'Composite-Toe Boots',
            'Safety Shoes',
            'Protective Work Boots',
            'Industrial Gumboots',
            'Electrical Safety Shoes',
            'Anti-Slip Shoes',
            'Oil-Resistant Shoes',
            'Chemical-Resistant Boots',
            'Construction Boots',
            'Agricultural Boots',
            'Chef Shoes',
            'Medical Shoes',
            'Nursing Shoes',
        ],
        'Outdoor & Adventure Footwear' => [
            'Trail Running Shoes',
            'Hiking Shoes',
            'Trekking Shoes',
            'Mountaineering Boots',
            'Safari Shoes',
            'Camping Shoes',
            'Water Shoes',
            'Water Sandals',
            'Climbing Shoes',
        ],
        'Traditional & Cultural Footwear' => [
            'Maasai Sandals',
            'Handmade Leather Sandals',
            'African Leather Sandals',
            'Akala / Recycled-Tyre Sandals',
            'Traditional Slip-On Shoes',
            'Handcrafted Traditional Shoes',
        ],
        'Medical & Comfort Footwear' => [
            'Orthopedic Shoes',
            'Diabetic-Friendly Shoes',
            'Arch-Support Shoes',
            'Wide-Fit Shoes',
            'Recovery Shoes',
            'Therapeutic Sandals',
            'Comfort Walking Shoes',
            'Pressure-Relief Shoes',
        ],
        'Dance & Performance Footwear' => [
            'Ballet Shoes',
            'Jazz Shoes',
            'Tap Shoes',
            'Ballroom Dance Shoes',
            'Dance Sneakers',
            'Character Shoes',
            'Pointe Shoes',
        ],
        'Water & Beach Footwear' => [
            'Aqua Shoes',
            'Water Sports Shoes',
            'Reef Shoes',
            'Beach Slides',
            'Swimming Pool Shoes',
        ],
        'Speciality Footwear' => [
            'Equestrian / Riding Shoes',
            'Military Footwear',
            'Police Footwear',
            'Security Shoes',
            'Uniform Shoes',
            'Firefighter Boots',
            'Fishing Boots',
            'Bowling Shoes',
            'Skating Shoes',
            'Snow Boots',
        ],
    ];

    public function run(): void
    {
        $parentsCreated = 0;
        $childrenCreated = 0;

        foreach ($this->tree as $parentName => $children) {
            // Create parent (root category)
            $parent = Category::firstOrCreate(
                ['slug' => Str::slug($parentName)],
                [
                    'name'       => $parentName,
                    'parent_id'  => null,
                    'is_active'  => true,
                    'sort_order' => $this->nextRootSortOrder(),
                ]
            );

            if ($parent->wasRecentlyCreated) {
                $parentsCreated++;
            }

            // Create children under this parent
            foreach ($children as $index => $childName) {
                $childSlug = Str::slug($childName);

                // Ensure uniqueness across the whole table
                $existing = Category::where('slug', $childSlug)->first();
                if ($existing) {
                    continue; // skip if slug already used
                }

                Category::create([
                    'name'       => $childName,
                    'slug'       => $childSlug,
                    'parent_id'  => $parent->id,
                    'is_active'  => true,
                    'sort_order' => $index,
                ]);
                $childrenCreated++;
            }
        }

        $this->command->info("✅ Categories seeded:");
        $this->command->info("   Parents created:  {$parentsCreated}");
        $this->command->info("   Children created: {$childrenCreated}");
    }

    /**
     * Increment sort order for root categories as we create them.
     */
    private function nextRootSortOrder(): int
    {
        static $order = -1;
        return ++$order;
    }
}
