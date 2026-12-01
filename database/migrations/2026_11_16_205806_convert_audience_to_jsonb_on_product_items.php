<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        // 1. Drop the old scalar CHECK constraint
        DB::statement('
            ALTER TABLE product_items
            DROP CONSTRAINT IF EXISTS product_items_audience_check
        ');

        // 2. Convert audience from varchar → jsonb
        //    - null         → null
        //    - ''           → '[]'::jsonb
        //    - already JSON → parse as-is
        //    - scalar 'men' → '["men"]'::jsonb
        DB::statement("
            ALTER TABLE product_items
            ALTER COLUMN audience TYPE jsonb
            USING CASE
                WHEN audience IS NULL THEN NULL
                WHEN audience = '' THEN '[]'::jsonb
                WHEN trim(audience) LIKE '[%]' THEN audience::jsonb
                ELSE jsonb_build_array(audience)
            END
        ");

        // 3. Add JSONB-aware CHECK constraint
        DB::statement("
            ALTER TABLE product_items
            ADD CONSTRAINT product_items_audience_check
            CHECK (
                audience IS NULL
                OR audience = '[]'::jsonb
                OR (
                    jsonb_typeof(audience) = 'array'
                    AND audience <@ '[\"men\", \"women\", \"kids\", \"unisex\"]'::jsonb
                )
            )
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('
            ALTER TABLE product_items
            DROP CONSTRAINT IF EXISTS product_items_audience_check
        ');

        DB::statement("
            ALTER TABLE product_items
            ALTER COLUMN audience TYPE varchar(255)
            USING audience::text
        ");

        DB::statement("
            ALTER TABLE product_items
            ADD CONSTRAINT product_items_audience_check
            CHECK ((audience)::text = ANY (
                (ARRAY['men','women','kids','unisex'])::text[]
            ))
        ");
    }
};
