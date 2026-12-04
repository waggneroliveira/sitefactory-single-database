<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('real_estates', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        $usedSlugs = [];

        DB::table('real_estates')
            ->select(['id', 'tenant_id', 'title'])
            ->orderBy('id')
            ->chunkById(100, function ($realEstates) use (&$usedSlugs): void {
                foreach ($realEstates as $realEstate) {
                    $tenantKey = (string) $realEstate->tenant_id;
                    $usedSlugs[$tenantKey] ??= [];
                    $baseSlug = Str::slug($realEstate->title ?? '') ?: 'imovel';
                    $slug = $baseSlug;
                    $suffix = 2;

                    while (isset($usedSlugs[$tenantKey][$slug])) {
                        $slug = $baseSlug.'-'.$suffix++;
                    }

                    $usedSlugs[$tenantKey][$slug] = true;
                    DB::table('real_estates')
                        ->where('id', $realEstate->id)
                        ->update(['slug' => $slug]);
                }
            });

        Schema::table('real_estates', function (Blueprint $table) {
            $table->unique(['tenant_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::table('real_estates', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'slug']);
            $table->dropColumn('slug');
        });
    }
};
