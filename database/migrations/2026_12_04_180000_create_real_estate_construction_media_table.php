<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('real_estate_construction_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')
                ->constrained('tenants')
                ->cascadeOnDelete();
            $table->foreignId('real_estate_id')
                ->constrained('real_estates')
                ->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('file')->nullable();
            $table->text('youtube_url')->nullable();
            $table->timestamps();

            $table->index(['real_estate_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('real_estate_construction_media');
    }
};
