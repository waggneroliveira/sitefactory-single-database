<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('slides', function (Blueprint $table) {
            $table->string('tag')->nullable();
            $table->string('feature_title')->nullable();
            $table->string('feature_description')->nullable();
            $table->string('feature_link')->nullable();
            $table->string('feature_btn_title')->nullable();
            $table->string('feature_price_title')->nullable();
            $table->decimal('feature_price', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slides', function (Blueprint $table) {
            //
        });
    }
};
