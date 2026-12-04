<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('real_estate_contact_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')
                ->constrained('tenants')
                ->cascadeOnDelete()
                ->unique();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('description');
            $table->string('button_text')->nullable();
            $table->string('privacy_text')->nullable();
            $table->string('image_eyebrow')->nullable();
            $table->string('image_title')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('real_estate_contact_sections');
    }
};
