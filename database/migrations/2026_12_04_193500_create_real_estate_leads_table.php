<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('real_estate_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')
                ->constrained('tenants')
                ->cascadeOnDelete();
            $table->foreignId('real_estate_id')
                ->constrained('real_estates')
                ->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 50);
            $table->string('interest');
            $table->boolean('is_read')->default(false);
            $table->boolean('is_responded')->default(false);
            $table->timestamps();

            $table->index(['tenant_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('real_estate_leads');
    }
};
