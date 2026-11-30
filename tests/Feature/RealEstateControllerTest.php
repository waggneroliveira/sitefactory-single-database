<?php

namespace Tests\Feature;

use App\Http\Controllers\RealEstateController;
use App\Http\Controllers\TagController;
use App\Models\RealEstate;
use App\Models\RealEstateSection;
use App\Models\Tag;
use App\Services\ModulePermissionService;
use App\Services\ThemeManager;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RealEstateControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => true,
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->boolean('active')->default(false);
            $table->integer('sorting')->default(0);
            $table->timestamps();
        });

        Schema::create('real_estates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tag_id')->nullable()->constrained('tags')->nullOnDelete();
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->json('features')->nullable();
            $table->string('feature_price_title')->nullable();
            $table->decimal('feature_price', 10, 2)->nullable();
            $table->text('maps')->nullable();
            $table->string('about_title')->nullable();
            $table->string('about_subtitle')->nullable();
            $table->text('about_text')->nullable();
            $table->text('about_path_image')->nullable();
            $table->string('reason_title')->nullable();
            $table->string('reason_subtitle')->nullable();
            $table->text('reason_text')->nullable();
            $table->text('reason_path_image')->nullable();
            $table->timestamps();
        });

        Schema::create('property_constructions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('real_estate_id')->constrained()->cascadeOnDelete();
            $table->string('title')->default('Andamento da Obra');
            $table->string('reference_month')->nullable();
            $table->unsignedTinyInteger('overall_progress')->default(0);
            $table->timestamps();
        });

        Schema::create('property_construction_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_construction_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        Schema::create('real_estate_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('tag')->nullable();
            $table->string('description')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
        });

        $this->mock(ModulePermissionService::class)
            ->shouldReceive('checkPermission')
            ->andReturn(true);
    }

    public function test_it_creates_updates_and_deletes_a_property_with_its_construction_steps(): void
    {
        $tagId = DB::table('tags')->insertGetId([
            'name' => 'Lançamento',
            'slug' => 'lancamento',
            'active' => true,
            'sorting' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $controller = new RealEstateController;
        $themeManager = \Mockery::mock(ThemeManager::class);

        $controller->store(Request::create('/painel/imoveis', 'POST', [
            'tag_id' => $tagId,
            'title' => 'Residencial Horizonte',
            'features' => "Piscina\nAcademia",
            'feature_price' => '450000.00',
            'construction' => [
                'title' => 'Obra',
                'reference_month' => 'Novembro/2026',
                'overall_progress' => 45,
            ],
            'steps' => [
                ['name' => 'Fundação', 'progress' => 100, 'order' => 0],
                ['name' => 'Estrutura', 'progress' => 45, 'order' => 1],
            ],
        ]), $themeManager);

        $realEstate = RealEstate::with('construction.steps')->firstOrFail();
        $this->assertSame('Residencial Horizonte', $realEstate->title);
        $this->assertSame(['Piscina', 'Academia'], $realEstate->features);
        $this->assertSame('450000.00', $realEstate->feature_price);
        $this->assertSame(2, $realEstate->construction->steps->count());
        $this->assertSame('Estrutura', $realEstate->construction->steps[1]->name);

        $controller->update(Request::create('/painel/imoveis/'.$realEstate->id, 'PUT', [
            'tag_id' => $tagId,
            'title' => 'Residencial Horizonte II',
            'features' => "Piscina\nQuadra",
            'construction' => [
                'title' => 'Andamento',
                'reference_month' => 'Dezembro/2026',
                'overall_progress' => 60,
            ],
            'steps' => [
                ['name' => 'Estrutura', 'progress' => 60, 'order' => 0],
            ],
        ]), $realEstate, $themeManager);

        $realEstate->refresh()->load('construction.steps');
        $this->assertSame('Residencial Horizonte II', $realEstate->title);
        $this->assertSame(['Piscina', 'Quadra'], $realEstate->features);
        $this->assertSame(60, $realEstate->construction->overall_progress);
        $this->assertCount(1, $realEstate->construction->steps);
        $this->assertSame('Estrutura', $realEstate->construction->steps[0]->name);

        $controller->destroy($realEstate);

        $this->assertDatabaseMissing('real_estates', ['id' => $realEstate->id]);
        $this->assertDatabaseMissing('property_constructions', ['real_estate_id' => $realEstate->id]);
        $this->assertDatabaseCount('property_construction_steps', 0);
    }

    public function test_it_manages_tags_and_clears_the_property_reference_when_a_tag_is_deleted(): void
    {
        $controller = new TagController;

        $controller->store(Request::create('/painel/tags', 'POST', [
            'name' => 'Novidade',
            'active' => '1',
        ]));

        $tag = Tag::where('slug', 'novidade')->firstOrFail();
        $realEstateId = DB::table('real_estates')->insertGetId([
            'tag_id' => $tag->id,
            'title' => 'Imóvel em destaque',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $controller->update(Request::create('/painel/tags/'.$tag->id, 'PUT', [
            'name' => 'Lançamento',
            'active' => '1',
            'sorting' => 2,
        ]), $tag);

        $tag->refresh();
        $this->assertSame('lancamento', $tag->slug);
        $this->assertSame(2, $tag->sorting);

        $controller->destroy($tag);

        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
        $this->assertDatabaseHas('real_estates', [
            'id' => $realEstateId,
            'tag_id' => null,
        ]);
    }

    public function test_it_creates_the_session_information_once_and_updates_it_on_later_saves(): void
    {
        $controller = new RealEstateController;

        $controller->saveSection(Request::create('/painel/imoveis/informacao-sessao', 'POST', [
            'title' => 'Nossos imóveis',
            'tag' => 'Encontre seu novo lar',
            'description' => 'Confira os empreendimentos disponíveis.',
            'active' => '1',
        ]));

        $section = RealEstateSection::firstOrFail();
        $this->assertSame('Nossos imóveis', $section->title);
        $this->assertTrue($section->active);

        $controller->saveSection(Request::create('/painel/imoveis/informacao-sessao', 'POST', [
            'title' => 'Empreendimentos',
            'tag' => 'Novidades',
            'description' => 'Veja nossos lançamentos.',
        ]));

        $this->assertDatabaseCount('real_estate_sections', 1);
        $this->assertDatabaseHas('real_estate_sections', [
            'id' => $section->id,
            'title' => 'Empreendimentos',
            'active' => false,
        ]);
    }
}
