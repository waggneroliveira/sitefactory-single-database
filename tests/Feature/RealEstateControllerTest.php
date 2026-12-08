<?php

namespace Tests\Feature;

use App\Http\Controllers\RealEstateController;
use App\Http\Controllers\TagController;
use App\Models\RealEstate;
use App\Models\RealEstateConstructionMedia;
use App\Models\RealEstateContactSection;
use App\Models\RealEstateFloorPlan;
use App\Models\RealEstateLead;
use App\Models\RealEstateSection;
use App\Models\ProductGallery;
use App\Models\Tag;
use App\Modules\Client\Business\RealEstatePageService;
use App\Services\ModulePermissionService;
use App\Services\ThemeManager;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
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
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->foreignId('tag_id')->nullable()->constrained('tags')->nullOnDelete();
            $table->string('title')->nullable();
            $table->string('slug')->nullable();
            $table->string('description')->nullable();
            $table->json('features')->nullable();
            $table->string('feature_price_title')->nullable();
            $table->decimal('feature_price', 10, 2)->nullable();
            $table->text('maps')->nullable();
            $table->boolean('active')->default(false);
            $table->boolean('highlights')->default(false);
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

        Schema::create('product_galleries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('real_estate_id')->nullable();
            $table->text('file')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('sorting')->default(0);
            $table->timestamps();
        });

        Schema::create('activity_log', function (Blueprint $table) {
            $table->id();
            $table->string('log_name')->nullable();
            $table->text('description');
            $table->nullableMorphs('subject');
            $table->nullableMorphs('causer');
            $table->json('properties')->nullable();
            $table->string('event')->nullable();
            $table->uuid('batch_uuid')->nullable();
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

        Schema::create('real_estate_construction_media', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->foreignId('real_estate_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('file')->nullable();
            $table->text('youtube_url')->nullable();
            $table->timestamps();
        });

        Schema::create('real_estate_floor_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->foreignId('real_estate_id')->constrained()->cascadeOnDelete();
            $table->string('file');
            $table->timestamps();
        });

        Schema::create('real_estate_leads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->foreignId('real_estate_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 50);
            $table->string('interest');
            $table->boolean('is_read')->default(false);
            $table->boolean('is_responded')->default(false);
            $table->timestamps();
        });

        Schema::create('real_estate_contact_sections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->unique();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->string('button_text')->nullable();
            $table->string('privacy_text')->nullable();
            $table->string('image_eyebrow')->nullable();
            $table->string('image_title')->nullable();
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

        Schema::create('banner_inners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('page')->default('sobre');
            $table->text('description')->nullable();
            $table->string('path_image')->nullable();
            $table->timestamps();
        });

        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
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
            'feature_price' => '450.000,00',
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
        $stableSlug = $realEstate->slug;
        $this->assertSame('residencial-horizonte', $stableSlug);
        $this->assertSame(['Piscina', 'Academia'], $realEstate->features);
        $this->assertSame('450000.00', $realEstate->feature_price);
        $this->assertSame(2, $realEstate->construction->steps->count());
        $this->assertSame('Estrutura', $realEstate->construction->steps[1]->name);
        $this->assertSame(73, $realEstate->construction->overall_progress);
        $this->assertSame(73, $realEstate->construction->calculated_overall_progress);

        $controller->update(Request::create('/painel/imoveis/'.$realEstate->id, 'PUT', [
            'tag_id' => $tagId,
            'title' => 'Residencial Horizonte II',
            'features' => "Piscina\nQuadra",
            'construction' => [
                'title' => 'Andamento',
                'reference_month' => 'Dezembro/2026',
                'overall_progress' => 99,
            ],
            'steps' => [
                ['name' => 'Estrutura', 'progress' => 60, 'order' => 0],
            ],
        ]), $realEstate, $themeManager);

        $realEstate->refresh()->load('construction.steps');
        $this->assertSame('Residencial Horizonte II', $realEstate->title);
        $this->assertSame($stableSlug, $realEstate->slug);
        $this->assertSame(['Piscina', 'Quadra'], $realEstate->features);
        $this->assertSame(60, $realEstate->construction->overall_progress);
        $this->assertSame(60, $realEstate->construction->calculated_overall_progress);
        $this->assertCount(1, $realEstate->construction->steps);
        $this->assertSame('Estrutura', $realEstate->construction->steps[0]->name);

        $controller->update(Request::create('/painel/imoveis/'.$realEstate->id, 'PUT', [
            'title' => 'Residencial Horizonte II',
            'construction' => ['overall_progress' => 100],
            'steps' => [
                ['name' => ' ', 'progress' => 80, 'order' => 0],
            ],
        ]), $realEstate, $themeManager);

        $realEstate->refresh()->load('construction.steps');
        $this->assertSame(0, $realEstate->construction->overall_progress);
        $this->assertCount(0, $realEstate->construction->steps);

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

    public function test_it_receives_property_leads_and_tracks_read_and_response_statuses(): void
    {
        $realEstate = RealEstate::create([
            'title' => 'Residencial Horizonte',
            'active' => true,
        ]);
        $controller = new RealEstateController;

        $response = $controller->storeLead(Request::create('/imovel/'.$realEstate->slug.'/contato', 'POST', [
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'phone' => '(11) 99999-0000',
            'interest' => 'Agendar uma visita',
        ]), $realEstate->slug);

        $lead = RealEstateLead::firstOrFail();
        $this->assertSame($realEstate->id, $lead->real_estate_id);
        $this->assertSame('Ana Silva', $lead->name);
        $this->assertFalse($lead->is_read);
        $this->assertFalse($lead->is_responded);
        $this->assertSame(route('imovel.detail', ['slug' => $realEstate->slug]).'#interest-form', $response->getTargetUrl());

        $controller->markLeadRead($lead);
        $this->assertTrue($lead->fresh()->is_read);

        $controller->updateLeadResponse(Request::create('/painel/imoveis/leads/'.$lead->id.'/respondido', 'PATCH', [
            'is_responded' => '1',
        ]), $lead);
        $this->assertTrue($lead->fresh()->is_responded);

        $controller->updateLeadResponse(Request::create('/painel/imoveis/leads/'.$lead->id.'/respondido', 'PATCH', [
            'is_responded' => '0',
        ]), $lead);
        $this->assertFalse($lead->fresh()->is_responded);
        $this->assertSame(0, RealEstateLead::where('is_read', false)->count());
    }

    public function test_property_lead_submission_returns_json_for_ajax_requests(): void
    {
        $realEstate = RealEstate::create([
            'title' => 'Residencial Horizonte',
            'active' => true,
        ]);
        $request = Request::create(
            '/imovel/'.$realEstate->slug.'/contato',
            'POST',
            [
                'name' => 'Ana Silva',
                'email' => 'ana@example.com',
                'phone' => '(11) 99999-0000',
                'interest' => 'Conhecer o empreendimento',
            ],
            [],
            [],
            [
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
            ]
        );

        $response = (new RealEstateController())->storeLead($request, $realEstate->slug);

        $this->assertSame(201, $response->getStatusCode());
        $this->assertTrue($response->getData(true)['success']);
        $this->assertDatabaseCount('real_estate_leads', 1);
    }

    public function test_it_saves_contact_section_content_once_and_updates_it(): void
    {
        Storage::fake('public');
        $controller = new RealEstateController;
        $themeManager = \Mockery::mock(ThemeManager::class);
        $themeManager->shouldReceive('current')->andReturn('corretora');
        $themeManager->shouldReceive('variation')->andReturn('tp-01');

        $controller->saveContactSection(Request::create('/painel/imoveis/contato-sessao', 'POST', [
            'eyebrow' => 'Fale com um especialista',
            'title' => 'Vamos conversar?',
            'description' => 'Deixe seus dados para receber informações.',
            'button_text' => 'Quero saber mais',
            'privacy_text' => 'Usaremos seus dados para contato.',
            'image_eyebrow' => 'Seu próximo endereço',
            'image_title' => 'Viva bem.',
        ], [], [
            'image' => UploadedFile::fake()->image('contato.jpg'),
        ]), $themeManager);

        $contactSection = RealEstateContactSection::firstOrFail();
        $oldImagePath = $contactSection->image_path;
        $this->assertSame('Vamos conversar?', $contactSection->title);
        $this->assertSame('Quero saber mais', $contactSection->button_text);
        Storage::disk('public')->assertExists($oldImagePath);

        $controller->saveContactSection(Request::create('/painel/imoveis/contato-sessao', 'POST', [
            'eyebrow' => 'Atendimento',
            'title' => 'Fale conosco',
            'description' => 'Nossa equipe está disponível.',
            'button_text' => 'Enviar contato',
            'privacy_text' => 'Dados protegidos.',
            'image_eyebrow' => 'Seu futuro',
            'image_title' => 'Um novo começo.',
        ], [], [
            'image' => UploadedFile::fake()->image('contato-atualizado.jpg'),
        ]), $themeManager);

        $this->assertDatabaseCount('real_estate_contact_sections', 1);
        $this->assertSame('Fale conosco', $contactSection->fresh()->title);
        $this->assertNotSame($oldImagePath, $contactSection->fresh()->image_path);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($contactSection->fresh()->image_path);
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

    public function test_it_saves_the_home_highlight_when_creating_and_editing_a_property(): void
    {
        $controller = new RealEstateController;
        $themeManager = \Mockery::mock(ThemeManager::class);

        $controller->store(Request::create('/painel/imoveis', 'POST', [
            'title' => 'Residencial Horizonte',
            'highlights' => '1',
        ]), $themeManager);

        $realEstate = RealEstate::firstOrFail();
        $this->assertTrue($realEstate->highlights);

        $controller->update(Request::create('/painel/imoveis/'.$realEstate->id, 'PUT', [
            'title' => 'Residencial Horizonte',
            'highlights' => '0',
        ]), $realEstate, $themeManager);

        $this->assertFalse($realEstate->fresh()->highlights);
    }

    public function test_it_persists_structured_features_as_an_array_of_objects(): void
    {
        $features = [
            ['name' => 'Quarto', 'quantity' => 2, 'icon' => 'mdi-bed'],
            ['name' => 'Garagem', 'quantity' => 1, 'icon' => 'mdi-car'],
        ];
        $controller = new RealEstateController;
        $themeManager = \Mockery::mock(ThemeManager::class);

        $controller->store(Request::create('/painel/imoveis', 'POST', [
            'title' => 'Residencial Horizonte',
            'features' => json_encode($features),
        ]), $themeManager);

        $this->assertSame($features, RealEstate::firstOrFail()->features);
    }

    public function test_it_generates_unique_slugs_for_properties(): void
    {
        $firstProperty = new RealEstate(['title' => 'Residencial Horizonte']);
        $firstProperty->tenant_id = 1;
        $firstProperty->save();

        $otherTenantProperty = new RealEstate(['title' => 'Residencial Horizonte']);
        $otherTenantProperty->tenant_id = 2;
        $otherTenantProperty->save();

        $secondProperty = new RealEstate(['title' => 'Residencial Horizonte']);
        $secondProperty->tenant_id = 1;
        $secondProperty->save();

        $this->assertSame('residencial-horizonte', $firstProperty->slug);
        $this->assertSame('residencial-horizonte', $otherTenantProperty->slug);
        $this->assertSame('residencial-horizonte-2', $secondProperty->slug);
    }

    public function test_the_public_detail_service_returns_only_active_properties(): void
    {
        $activeProperty = RealEstate::create([
            'title' => 'Residencial Horizonte',
            'active' => true,
        ]);
        RealEstate::create([
            'title' => 'Residencial Inativo',
            'active' => false,
        ]);
        $themeManager = \Mockery::mock(ThemeManager::class);
        $themeManager->shouldReceive('theme')->once()->andReturn(null);

        $service = new RealEstatePageService();
        $data = $service->getDetailData($activeProperty->slug, $themeManager);

        $this->assertSame($activeProperty->id, $data['realEstate']->id);
        $this->assertTrue($data['realEstate']->active);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $service->getDetailData('residencial-inativo', $themeManager);
    }

    public function test_the_public_property_detail_loads_its_active_gallery_images(): void
    {
        $realEstate = RealEstate::create([
            'title' => 'Residencial Horizonte',
            'active' => true,
        ]);
        $activeImage = ProductGallery::create([
            'real_estate_id' => $realEstate->id,
            'file' => 'real-estate-gallery/horizonte-1.jpg',
            'active' => true,
            'sorting' => 1,
        ]);
        ProductGallery::create([
            'real_estate_id' => $realEstate->id,
            'file' => 'real-estate-gallery/horizonte-inactive.jpg',
            'active' => false,
            'sorting' => 2,
        ]);
        $constructionImage = RealEstateConstructionMedia::create([
            'real_estate_id' => $realEstate->id,
            'type' => 'image',
            'file' => 'real-estate-construction/horizonte-obra.jpg',
        ]);
        $floorPlan = RealEstateFloorPlan::create([
            'real_estate_id' => $realEstate->id,
            'file' => 'real-estate-floor-plans/horizonte-planta.jpg',
        ]);
        $contactSection = RealEstateContactSection::create([
            'title' => 'Fale com nossa equipe',
            'description' => 'Enviaremos mais informações.',
        ]);
        $themeManager = \Mockery::mock(ThemeManager::class);
        $themeManager->shouldReceive('theme')->once()->andReturn(null);

        $data = (new RealEstatePageService())->getDetailData($realEstate->slug, $themeManager);

        $this->assertSame($contactSection->id, $data['contactSection']->id);
        $this->assertSame([$activeImage->file], $data['realEstate']->galleries->pluck('file')->all());
        $this->assertTrue($data['realEstate']->relationLoaded('constructionMedia'));
        $this->assertSame(
            [$constructionImage->file],
            $data['realEstate']->constructionMedia->pluck('file')->all()
        );
        $this->assertTrue($data['realEstate']->relationLoaded('floorPlans'));
        $this->assertSame([$floorPlan->file], $data['realEstate']->floorPlans->pluck('file')->all());
    }

    public function test_it_uploads_multiple_gallery_images_and_removes_them_from_the_property(): void
    {
        Storage::fake('public');
        $realEstate = RealEstate::create(['title' => 'Residencial Horizonte']);
        $themeManager = \Mockery::mock(ThemeManager::class);
        $themeManager->shouldReceive('current')->andReturn('corretora');
        $themeManager->shouldReceive('variation')->andReturn('tp-01');
        $controller = new RealEstateController();

        $controller->storeGallery(
            Request::create('/painel/imoveis/'.$realEstate->id.'/galeria', 'POST', [], [], [
                'file' => [
                    UploadedFile::fake()->image('fachada.jpg'),
                    UploadedFile::fake()->image('area-lazer.jpg'),
                ],
            ]),
            $realEstate,
            $themeManager
        );

        $galleryImages = $realEstate->galleries()->get();
        $this->assertCount(2, $galleryImages);
        $this->assertSame([1, 2], $galleryImages->pluck('sorting')->all());
        Storage::disk('public')->assertExists($galleryImages[0]->file);
        Storage::disk('public')->assertExists($galleryImages[1]->file);

        $controller->destroyGallery($realEstate, $galleryImages[0]);

        $this->assertDatabaseMissing('product_galleries', ['id' => $galleryImages[0]->id]);
        Storage::disk('public')->assertMissing($galleryImages[0]->file);
    }

    public function test_it_rejects_gallery_images_over_two_megabytes_and_returns_to_the_gallery_tab(): void
    {
        $realEstate = RealEstate::create(['title' => 'Residencial Horizonte']);
        $controller = new RealEstateController();

        $response = $controller->storeGallery(
            Request::create('/painel/imoveis/'.$realEstate->id.'/galeria', 'POST', [], [], [
                'file' => [UploadedFile::fake()->image('imagem-grande.jpg')->size(2049)],
            ]),
            $realEstate,
            \Mockery::mock(ThemeManager::class)
        );

        $this->assertStringContainsString('property_tab=gallery', $response->getTargetUrl());
        $this->assertDatabaseCount('product_galleries', 0);
    }

    public function test_it_uploads_construction_images_and_youtube_videos_for_the_property_tenant(): void
    {
        Storage::fake('public');
        $realEstate = RealEstate::create(['title' => 'Residencial Horizonte']);
        $realEstate->tenant_id = 42;
        $realEstate->save();
        $themeManager = \Mockery::mock(ThemeManager::class);
        $themeManager->shouldReceive('current')->andReturn('corretora');
        $themeManager->shouldReceive('variation')->andReturn('tp-01');
        $controller = new RealEstateController();

        $controller->storeConstructionImages(
            Request::create('/painel/imoveis/'.$realEstate->id.'/andamento/imagens', 'POST', [], [], [
                'images' => [
                    UploadedFile::fake()->image('fundacao.jpg'),
                    UploadedFile::fake()->image('estrutura.jpg'),
                ],
            ]),
            $realEstate,
            $themeManager
        );
        $controller->storeConstructionVideo(
            Request::create('/painel/imoveis/'.$realEstate->id.'/andamento/videos', 'POST', [
                'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
            ]),
            $realEstate
        );

        $media = $realEstate->constructionMedia()->get();
        $this->assertCount(3, $media);
        $this->assertSame([42, 42, 42], $media->pluck('tenant_id')->all());
        $this->assertSame(['image', 'image', 'video'], $media->pluck('type')->all());
        $this->assertStringContainsString('/tenants/42/', $media[0]->file);
        $this->assertSame(
            'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
            $media[2]->youtube_embed_url
        );
        Storage::disk('public')->assertExists($media[0]->file);
        Storage::disk('public')->assertExists($media[1]->file);

        $controller->destroyConstructionMedia($realEstate, $media[0]);

        $this->assertDatabaseMissing('real_estate_construction_media', ['id' => $media[0]->id]);
        Storage::disk('public')->assertMissing($media[0]->file);
    }

    public function test_it_rejects_construction_images_over_two_megabytes_and_non_youtube_video_links(): void
    {
        Storage::fake('public');
        $realEstate = RealEstate::create(['title' => 'Residencial Horizonte']);
        $controller = new RealEstateController();
        $themeManager = \Mockery::mock(ThemeManager::class);

        $imageResponse = $controller->storeConstructionImages(
            Request::create('/painel/imoveis/'.$realEstate->id.'/andamento/imagens', 'POST', [], [], [
                'images' => [UploadedFile::fake()->image('grande.jpg')->size(2049)],
            ]),
            $realEstate,
            $themeManager
        );
        $videoResponse = $controller->storeConstructionVideo(
            Request::create('/painel/imoveis/'.$realEstate->id.'/andamento/videos', 'POST', [
                'youtube_url' => 'https://example.com/watch?v=dQw4w9WgXcQ',
            ]),
            $realEstate
        );

        $this->assertStringContainsString('property_tab=construction', $imageResponse->getTargetUrl());
        $this->assertStringContainsString('property_tab=construction', $videoResponse->getTargetUrl());
        $this->assertDatabaseCount('real_estate_construction_media', 0);
    }

    public function test_it_uploads_and_removes_floor_plan_images_for_the_property_tenant(): void
    {
        Storage::fake('public');
        $realEstate = RealEstate::create(['title' => 'Residencial Horizonte']);
        $realEstate->tenant_id = 73;
        $realEstate->save();
        $themeManager = \Mockery::mock(ThemeManager::class);
        $themeManager->shouldReceive('current')->andReturn('corretora');
        $themeManager->shouldReceive('variation')->andReturn('tp-01');
        $controller = new RealEstateController();

        $controller->storeFloorPlans(
            Request::create('/painel/imoveis/'.$realEstate->id.'/plantas-baixas', 'POST', [], [], [
                'floor_plans' => [
                    UploadedFile::fake()->image('planta-tipo-a.jpg'),
                    UploadedFile::fake()->image('planta-tipo-b.png'),
                ],
            ]),
            $realEstate,
            $themeManager
        );

        $floorPlans = $realEstate->floorPlans()->get();
        $this->assertCount(2, $floorPlans);
        $this->assertSame([73, 73], $floorPlans->pluck('tenant_id')->all());
        $this->assertStringContainsString('/tenants/73/', $floorPlans[0]->file);
        Storage::disk('public')->assertExists($floorPlans[0]->file);
        Storage::disk('public')->assertExists($floorPlans[1]->file);

        $controller->destroyFloorPlan($realEstate, $floorPlans[0]);

        $this->assertDatabaseMissing('real_estate_floor_plans', ['id' => $floorPlans[0]->id]);
        Storage::disk('public')->assertMissing($floorPlans[0]->file);
    }

    public function test_it_rejects_floor_plan_images_over_two_megabytes_and_non_images(): void
    {
        Storage::fake('public');
        $realEstate = RealEstate::create(['title' => 'Residencial Horizonte']);
        $controller = new RealEstateController();
        $themeManager = \Mockery::mock(ThemeManager::class);

        $largeImageResponse = $controller->storeFloorPlans(
            Request::create('/painel/imoveis/'.$realEstate->id.'/plantas-baixas', 'POST', [], [], [
                'floor_plans' => [UploadedFile::fake()->image('grande.jpg')->size(2049)],
            ]),
            $realEstate,
            $themeManager
        );
        $nonImageResponse = $controller->storeFloorPlans(
            Request::create('/painel/imoveis/'.$realEstate->id.'/plantas-baixas', 'POST', [], [], [
                'floor_plans' => [UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf')],
            ]),
            $realEstate,
            $themeManager
        );

        $this->assertStringContainsString('property_tab=content', $largeImageResponse->getTargetUrl());
        $this->assertStringContainsString('property_tab=content', $nonImageResponse->getTargetUrl());
        $this->assertDatabaseCount('real_estate_floor_plans', 0);
    }

    public function test_the_property_card_renders_legacy_nested_feature_json(): void
    {
        $tagId = DB::table('tags')->insertGetId([
            'name' => 'Lançamento',
            'slug' => 'lancamento',
            'active' => true,
            'sorting' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $features = [
            ['name' => 'Quarto', 'quantity' => 2, 'icon' => 'mdi-bed'],
            ['name' => 'Garagem', 'quantity' => 1, 'icon' => 'mdi-car'],
        ];
        DB::table('real_estates')->insert([
            'tag_id' => $tagId,
            'title' => 'Residencial Horizonte',
            'slug' => 'residencial-horizonte',
            'description' => 'Descrição do imóvel',
            'features' => json_encode([json_encode($features)]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $realEstate = RealEstate::with('tag')->firstOrFail();

        $html = view('client.components.imovel-box.tp-01', [
            'realEstates' => collect([$realEstate]),
        ])->render();

        $this->assertStringContainsString('Quarto', $html);
        $this->assertStringContainsString('2', $html);
        $this->assertStringContainsString('mdi-bed', $html);
        $this->assertStringContainsString('Garagem', $html);
        $this->assertStringContainsString('/imovel/residencial-horizonte', $html);
    }

    public function test_public_property_search_filters_active_properties_by_keyword_tag_and_price(): void
    {
        $aboutBannerId = DB::table('banner_inners')->insertGetId([
            'title' => 'Sobre',
            'page' => 'sobre',
            'path_image' => 'about.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $propertyBannerId = DB::table('banner_inners')->insertGetId([
            'title' => 'Empreendimento',
            'page' => 'empreendimento',
            'path_image' => 'property.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tagId = DB::table('tags')->insertGetId([
            'name' => 'Lançamento',
            'slug' => 'lancamento',
            'active' => true,
            'sorting' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otherTagId = DB::table('tags')->insertGetId([
            'name' => 'Casa',
            'slug' => 'casa',
            'active' => true,
            'sorting' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $insertProperty = static function (string $title, int $propertyTagId, float $price, bool $active = true): void {
            DB::table('real_estates')->insert([
                'tag_id' => $propertyTagId,
                'title' => $title,
                'description' => 'Imóvel disponível',
                'feature_price' => $price,
                'active' => $active,
                'highlights' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        };

        $insertProperty('Residencial Horizonte', $tagId, 450000);
        $insertProperty('Residencial Alto', $tagId, 600000);
        $insertProperty('Residencial Jardim', $otherTagId, 450000);
        $insertProperty('Residencial Inativo', $tagId, 400000, false);
        $insertProperty('Residencial Gratuito', $tagId, 0);

        $themeManager = \Mockery::mock(ThemeManager::class);
        $themeManager->shouldReceive('theme')->times(3)->andReturn(null);
        $service = new RealEstatePageService();

        $data = $service->getPageData(
            Request::create('http://localhost/imoveis?q=Horizonte&tag_id='.$tagId.'&min_price=300000&max_price=500000'),
            $themeManager
        );

        $this->assertSame($propertyBannerId, $data['bannerInner']->id);
        $this->assertNotSame($aboutBannerId, $data['bannerInner']->id);
        $this->assertSame(1, $data['realEstates']->total());
        $this->assertSame('Residencial Horizonte', $data['realEstates']->first()->title);
        $this->assertSame('Lançamento', $data['realEstateTags']->first()->name);

        $freeProperties = $service->getPageData(
            Request::create('http://localhost/imoveis?max_price=0'),
            $themeManager
        );

        $this->assertSame(1, $freeProperties['realEstates']->total());
        $this->assertSame('Residencial Gratuito', $freeProperties['realEstates']->first()->title);

        $allProperties = $service->getPageData(
            Request::create('http://localhost/imoveis'),
            $themeManager
        );

        $this->assertSame(4, $allProperties['realEstates']->total());
        $this->assertNull($allProperties['filters']['tag_id']);
    }

    public function test_it_updates_active_and_highlights_fields_for_ajax_toggles(): void
    {
        $realEstateId = DB::table('real_estates')->insertGetId([
            'title' => 'Residencial Horizonte',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $realEstate = RealEstate::findOrFail($realEstateId);
        $controller = new RealEstateController;

        $activeResponse = $controller->toggleField(
            Request::create('/painel/imoveis/'.$realEstateId.'/toggle-field', 'PATCH', [
                'field' => 'active',
                'value' => true,
            ]),
            $realEstate
        );
        $highlightsResponse = $controller->toggleField(
            Request::create('/painel/imoveis/'.$realEstateId.'/toggle-field', 'PATCH', [
                'field' => 'highlights',
                'value' => true,
            ]),
            $realEstate
        );
        $inactiveResponse = $controller->toggleField(
            Request::create('/painel/imoveis/'.$realEstateId.'/toggle-field', 'PATCH', [
                'field' => 'active',
                'value' => false,
            ]),
            $realEstate
        );

        $this->assertTrue($activeResponse->getData()->value);
        $this->assertTrue($highlightsResponse->getData()->value);
        $this->assertFalse($inactiveResponse->getData()->value);
        $this->assertDatabaseHas('real_estates', [
            'id' => $realEstateId,
            'active' => false,
            'highlights' => true,
        ]);
    }
}
