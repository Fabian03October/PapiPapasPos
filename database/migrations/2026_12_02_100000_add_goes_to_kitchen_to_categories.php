<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Comanda solo con la comida: cada categoría dice si va a cocina. Bebidas no
 * (el manager lo cambia en Catálogo → Categorías).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('goes_to_kitchen')->default(true);
        });

        DB::table('categories')->where(DB::raw('LOWER(TRIM(name))'), 'bebidas')->update(['goes_to_kitchen' => false]);
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('goes_to_kitchen');
        });
    }
};
