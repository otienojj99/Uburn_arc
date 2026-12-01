<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('
            ALTER TABLE product_items
            DROP CONSTRAINT IF EXISTS product_items_audience_check
        ');

        // The column is still varchar here, but existing rows may already contain JSON arrays.
        DB::statement("
            ALTER TABLE product_items
            ADD CONSTRAINT product_items_audience_check
            CHECK (
                audience IS NULL
                OR (audience)::text = ANY (
                    (ARRAY['men','women','kids','unisex'])::text[]
                )
                OR (
                    jsonb_typeof(audience::jsonb) = 'array'
                    AND audience::jsonb <@ '[\"men\", \"women\", \"kids\", \"unisex\"]'::jsonb
                )
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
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
            ADD CONSTRAINT product_items_audience_check
            CHECK ((audience)::text = ANY (
                (ARRAY['men','women','kids','unisex'])::text[]
            ))
        ");
    }
};
