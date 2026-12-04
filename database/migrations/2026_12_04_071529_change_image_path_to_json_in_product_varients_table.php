<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('product_variants')
            ->whereNotNull('image_path')
            ->update([
                'image_path' => DB::raw(
                    "JSON_ARRAY(image_path)"
                ),
            ]);

        DB::statement(
            'ALTER TABLE product_variants MODIFY image_path JSON NULL'
        );
    }

    public function down(): void
    {
        DB::statement(
            'ALTER TABLE product_variants MODIFY image_path VARCHAR(255) NULL'
        );
    }
};
