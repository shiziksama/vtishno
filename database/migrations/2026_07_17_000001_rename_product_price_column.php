<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('products', 'price_usd_cents') && ! Schema::hasColumn('products', 'price')) {
            Schema::table('products', fn ($table) => $table->renameColumn('price_usd_cents', 'price'));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'price') && ! Schema::hasColumn('products', 'price_usd_cents')) {
            Schema::table('products', fn ($table) => $table->renameColumn('price', 'price_usd_cents'));
        }
    }
};
