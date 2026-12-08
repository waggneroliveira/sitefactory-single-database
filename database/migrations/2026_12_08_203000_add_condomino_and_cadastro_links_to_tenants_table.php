<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('name_condomino')->nullable();
            $table->string('link_condomino')->nullable();
            $table->string('name_cadastro')->nullable();
            $table->string('link_cadastro')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'name_condomino',
                'link_condomino',
                'name_cadastro',
                'link_cadastro',
            ]);
        });
    }
};
