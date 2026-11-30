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
        Schema::create('real_estates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')
                ->constrained('tenants')
                ->cascadeOnDelete();
            $table->foreignId('tag_id')
            ->nullable()
            ->constrained('tags')
            ->nullOnDelete();
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->json('features')->nullable();
            $table->string('feature_price_title')->nullable();
            $table->decimal('feature_price', 10, 2)->nullable();
            $table->text('maps')->nullable();
            $table->boolean('active')->default(0);
            $table->boolean('highlights')->default(0);

            // about
            $table->string('about_title')->nullable();
            $table->string('about_subtitle')->nullable();
            $table->text('about_text')->nullable();
            $table->text('about_path_image')->nullable();

            // Motivos
            $table->string('reason_title')->nullable();
            $table->string('reason_subtitle')->nullable();
            $table->text('reason_text')->nullable();
            $table->text('reason_path_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('real_estates');
    }
};
