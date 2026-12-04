<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_galleries', function (Blueprint $table) {
            $table->foreignId('real_estate_id')
                ->nullable()
                ->after('product_id')
                ->constrained('real_estates')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('product_galleries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('real_estate_id');
        });
    }
};
