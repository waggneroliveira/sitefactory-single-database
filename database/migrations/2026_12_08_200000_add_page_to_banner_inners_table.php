<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banner_inners', function (Blueprint $table) {
            $table->enum('page', [
                'sobre',
                'servicos',
                'produtos',
                'contato',
                'empreendimento',
            ])->default('sobre')->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('banner_inners', function (Blueprint $table) {
            $table->dropColumn('page');
        });
    }
};
