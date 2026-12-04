<?php

namespace App\Http\Controllers;

use App\Models\RealEstate;
use App\Models\RealEstateConstructionMedia;
use App\Models\RealEstateContactSection;
use App\Models\RealEstateFloorPlan;
use App\Models\RealEstateLead;
use App\Models\RealEstateSection;
use App\Models\ProductGallery;
use App\Models\PropertyConstruction;
use App\Models\Tag;
use App\Repositories\SettingThemeRepository;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Multitenancy\Models\Tenant;
use Throwable;

class RealEstateController extends Controller
{
    public function index(ThemeManager $themeManager)
    {
        $settingTheme = (new SettingThemeRepository)->settingTheme();
        $check = checkPermission('realEstates', 'imoveis.visualizar', $settingTheme);

        if ($check !== true) {
            return $check;
        }

        $realEstates = RealEstate::with([
            'tag',
            'construction.steps',
            'galleries',
            'constructionMedia',
            'floorPlans',
        ])
            ->latest()
            ->get();
        $leads = RealEstateLead::with('realEstate')->latest()->get();
        $unreadLeadsCount = RealEstateLead::where('is_read', false)->count();
        $tags = Tag::orderBy('sorting')->orderBy('name')->get();
        $realEstateSection = RealEstateSection::first();
        $contactSection = RealEstateContactSection::first();
        $theme = $themeManager;

        return view('admin.blades.realEstate.index', compact(
            'realEstates',
            'leads',
            'unreadLeadsCount',
            'tags',
            'realEstateSection',
            'contactSection',
            'theme',
            'settingTheme'
        ));
    }

    public function saveSection(Request $request)
    {
        $realEstateSection = RealEstateSection::first();
        $this->authorizeAction($realEstateSection ? 'editar' : 'criar');

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ]);
        $data['active'] = $request->boolean('active');

        if ($realEstateSection) {
            $realEstateSection->update($data);
            $message = __('dashboard.response_item_update');
        } else {
            RealEstateSection::create($data);
            $message = __('dashboard.response_item_create');
        }

        return redirect()
            ->route('admin.dashboard.realEstate.index', ['tab' => 'session'])
            ->with('success', $message);
    }

    public function saveContactSection(Request $request, ThemeManager $themeManager)
    {
        $contactSection = RealEstateContactSection::first();
        $this->authorizeAction($contactSection ? 'editar' : 'criar');

        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'button_text' => ['nullable', 'string', 'max:255'],
            'privacy_text' => ['nullable', 'string', 'max:500'],
            'image_eyebrow' => ['nullable', 'string', 'max:255'],
            'image_title' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);
        unset($data['image']);

        $newImagePath = null;
        $oldImagePath = null;
        $isUpdate = (bool) $contactSection;

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $this->storeContactSectionImage(
                    $request->file('image'),
                    $themeManager,
                    $contactSection?->tenant_id ?? Tenant::current()?->id
                );
                $data['image_path'] = $newImagePath;
                $oldImagePath = $contactSection?->image_path;
            }

            DB::transaction(function () use (&$contactSection, $data): void {
                if ($contactSection) {
                    $contactSection->update($data);
                } else {
                    $contactSection = RealEstateContactSection::create($data);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredImages([$newImagePath]);
            throw $exception;
        }

        $this->deleteStoredImages([$oldImagePath]);
        $message = $isUpdate
            ? 'Informações da sessão de contato atualizadas.'
            : 'Informações da sessão de contato cadastradas.';

        return redirect()
            ->route('admin.dashboard.realEstate.index', ['tab' => 'leads'])
            ->with('success', $message);
    }

    public function storeLead(Request $request, string $slug)
    {
        $realEstate = RealEstate::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'interest' => [
                'required',
                'string',
                Rule::in([
                    'Conhecer o empreendimento',
                    'Consultar valores e condições',
                    'Agendar uma visita',
                    'Outras informações',
                ]),
            ],
        ]);

        $lead = $realEstate->leads()->make($validated);
        $lead->tenant_id = $realEstate->tenant_id;
        $lead->save();

        $message = 'Seu interesse foi enviado. Em breve nossa equipe entrará em contato.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ], 201);
        }

        return redirect()
            ->to(route('imovel.detail', ['slug' => $realEstate->slug]).'#interest-form')
            ->with('real_estate_lead_success', $message);
    }

    public function markLeadRead(RealEstateLead $lead)
    {
        $this->authorizeAction('visualizar');
        $lead->update(['is_read' => true]);

        return redirect()->route('admin.dashboard.realEstate.index', [
            'tab' => 'leads',
            'view_lead' => $lead->id,
        ]);
    }

    public function updateLeadResponse(Request $request, RealEstateLead $lead)
    {
        $this->authorizeAction('editar');

        $validated = $request->validate([
            'is_responded' => ['required', 'boolean'],
        ]);
        $lead->update(['is_responded' => $request->boolean('is_responded')]);

        return redirect()
            ->route('admin.dashboard.realEstate.index', [
                'tab' => 'leads',
                'view_lead' => $lead->id,
            ])
            ->with('success', $lead->is_responded
                ? 'Lead marcado como respondido.'
                : 'Lead marcado como não respondido.');
    }

    public function store(Request $request, ThemeManager $themeManager)
    {
        $this->authorizeAction('criar');
        $validated = $this->validateRealEstate($request);
        $data = $this->prepareRealEstateData($validated);
        $newImages = [];
        if (! empty($data['feature_price'])) {
            $data['feature_price'] = str_replace(
                ',',
                '.',
                str_replace('.', '', $data['feature_price'])
            );
        }

        try {
            DB::transaction(function () use ($request, $themeManager, $data, $validated, &$newImages) {
                foreach (['about_path_image', 'reason_path_image'] as $field) {
                    if ($request->hasFile($field)) {
                        $data[$field] = $this->storeImage(
                            $request->file($field),
                            $themeManager
                        );
                        $newImages[] = $data[$field];
                    }
                }

                $realEstate = RealEstate::create($data);
                $this->saveConstruction($realEstate, $validated);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredImages($newImages);
            throw $exception;
        }

        return redirect()
            ->route('admin.dashboard.realEstate.index')
            ->with('success', __('dashboard.response_item_create'));
    }

    public function update(Request $request, RealEstate $realEstate, ThemeManager $themeManager)
    {
        $this->authorizeAction('editar');
        $validated = $this->validateRealEstate($request);
        $data = $this->prepareRealEstateData($validated);
        $newImages = [];
        $oldImages = [];
        if (! empty($data['feature_price'])) {
            $data['feature_price'] = str_replace(
                ',',
                '.',
                str_replace('.', '', $data['feature_price'])
            );
        }

        try {
            DB::transaction(function () use (
                $request,
                $realEstate,
                $themeManager,
                $data,
                $validated,
                &$newImages,
                &$oldImages
            ) {
                foreach (['about_path_image', 'reason_path_image'] as $field) {
                    if ($request->hasFile($field)) {
                        $newPath = $this->storeImage(
                            $request->file($field),
                            $themeManager
                        );
                        $newImages[] = $newPath;

                        if ($realEstate->{$field}) {
                            $oldImages[] = $realEstate->{$field};
                        }

                        $data[$field] = $newPath;
                    } elseif ($request->boolean('remove_'.$field)) {
                        if ($realEstate->{$field}) {
                            $oldImages[] = $realEstate->{$field};
                        }

                        $data[$field] = null;
                    }
                }

                $realEstate->update($data);
                $this->saveConstruction($realEstate, $validated);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredImages($newImages);
            throw $exception;
        }

        $this->deleteStoredImages($oldImages);

        return redirect()
            ->route('admin.dashboard.realEstate.index')
            ->with('success', __('dashboard.response_item_update'));
    }

    public function toggleField(Request $request, RealEstate $realEstate)
    {
        $this->authorizeAction('editar');

        $validated = $request->validate([
            'field' => ['required', 'in:active,highlights'],
            'value' => ['required', 'boolean'],
        ]);
        $value = $request->boolean('value');

        $realEstate->update([$validated['field'] => $value]);

        return response()->json([
            'success' => true,
            'field' => $validated['field'],
            'value' => $realEstate->{$validated['field']},
        ]);
    }

    public function storeGallery(Request $request, RealEstate $realEstate, ThemeManager $themeManager)
    {
        $this->authorizeAction('editar');
        $validator = Validator::make($request->all(), [
            'file' => ['required', 'array', 'min:1'],
            'file.*' => ['required', 'image', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.dashboard.realEstate.index', [
                    'tab' => 'imoveis',
                    'modal' => 'realestate-edit-'.$realEstate->id,
                    'property_tab' => 'gallery',
                ])
                ->withErrors($validator)
                ->withInput();
        }

        $files = $request->file('file', []);
        $newImages = [];
        $sorting = (int) $realEstate->galleries()->max('sorting');

        try {
            DB::transaction(function () use ($files, $realEstate, $themeManager, &$newImages, &$sorting) {
                foreach ($files as $file) {
                    $path = $this->storeGalleryImage($file, $themeManager);
                    $newImages[] = $path;

                    $realEstate->galleries()->create([
                        'file' => $path,
                        'sorting' => ++$sorting,
                        'active' => true,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredImages($newImages);
            throw $exception;
        }

        return redirect()
            ->route('admin.dashboard.realEstate.index', [
                'tab' => 'imoveis',
                'modal' => 'realestate-edit-'.$realEstate->id,
                'property_tab' => 'gallery',
            ])
            ->with('success', 'Imagens adicionadas à galeria do imóvel.');
    }

    public function destroyGallery(RealEstate $realEstate, ProductGallery $productGallery)
    {
        $this->authorizeAction('editar');
        abort_unless((int) $productGallery->real_estate_id === (int) $realEstate->id, 404);

        $image = $productGallery->file;
        DB::transaction(fn () => $productGallery->delete());
        $this->deleteStoredImages([$image]);

        return redirect()
            ->route('admin.dashboard.realEstate.index', [
                'tab' => 'imoveis',
                'modal' => 'realestate-edit-'.$realEstate->id,
                'property_tab' => 'gallery',
            ])
            ->with('success', 'Imagem removida da galeria do imóvel.');
    }

    public function storeConstructionImages(Request $request, RealEstate $realEstate, ThemeManager $themeManager)
    {
        $this->authorizeAction('editar');
        $validator = Validator::make($request->all(), [
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return $this->constructionMediaRedirect($realEstate)
                ->withErrors($validator)
                ->withInput();
        }

        $newImages = [];

        try {
            DB::transaction(function () use ($request, $realEstate, $themeManager, &$newImages) {
                foreach ($request->file('images', []) as $file) {
                    $path = $this->storeConstructionImage($file, $realEstate, $themeManager);
                    $newImages[] = $path;

                    $media = $realEstate->constructionMedia()->make([
                        'type' => 'image',
                        'file' => $path,
                    ]);
                    $media->tenant_id = $realEstate->tenant_id;
                    $media->save();
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredImages($newImages);
            throw $exception;
        }

        return $this->constructionMediaRedirect($realEstate)
            ->with('success', 'Imagens adicionadas ao andamento da obra.');
    }

    public function storeConstructionVideo(Request $request, RealEstate $realEstate)
    {
        $this->authorizeAction('editar');
        $validator = Validator::make($request->all(), [
            'youtube_url' => [
                'required',
                'url',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! RealEstateConstructionMedia::youtubeEmbedUrlFrom($value)) {
                        $fail('Informe um link válido de vídeo do YouTube.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return $this->constructionMediaRedirect($realEstate)
                ->withErrors($validator)
                ->withInput();
        }

        $media = $realEstate->constructionMedia()->make([
            'type' => 'video',
            'youtube_url' => $request->input('youtube_url'),
        ]);
        $media->tenant_id = $realEstate->tenant_id;
        $media->save();

        return $this->constructionMediaRedirect($realEstate)
            ->with('success', 'Vídeo adicionado ao andamento da obra.');
    }

    public function destroyConstructionMedia(
        RealEstate $realEstate,
        RealEstateConstructionMedia $constructionMedia
    ) {
        $this->authorizeAction('editar');
        abort_unless(
            (int) $constructionMedia->real_estate_id === (int) $realEstate->id
                && (int) $constructionMedia->tenant_id === (int) $realEstate->tenant_id,
            404
        );

        $file = $constructionMedia->file;
        DB::transaction(fn () => $constructionMedia->delete());
        $this->deleteStoredImages([$file]);

        return $this->constructionMediaRedirect($realEstate)
            ->with('success', 'Arquivo removido do andamento da obra.');
    }

    public function storeFloorPlans(Request $request, RealEstate $realEstate, ThemeManager $themeManager)
    {
        $this->authorizeAction('editar');
        $validator = Validator::make($request->all(), [
            'floor_plans' => ['required', 'array', 'min:1'],
            'floor_plans.*' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return $this->floorPlanRedirect($realEstate)
                ->withErrors($validator)
                ->withInput();
        }

        $newImages = [];

        try {
            DB::transaction(function () use ($request, $realEstate, $themeManager, &$newImages) {
                foreach ($request->file('floor_plans', []) as $file) {
                    $path = $this->storeFloorPlanImage($file, $realEstate, $themeManager);
                    $newImages[] = $path;

                    $floorPlan = $realEstate->floorPlans()->make(['file' => $path]);
                    $floorPlan->tenant_id = $realEstate->tenant_id;
                    $floorPlan->save();
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredImages($newImages);
            throw $exception;
        }

        return $this->floorPlanRedirect($realEstate)
            ->with('success', 'Plantas baixas adicionadas ao imóvel.');
    }

    public function destroyFloorPlan(RealEstate $realEstate, RealEstateFloorPlan $floorPlan)
    {
        $this->authorizeAction('editar');
        abort_unless(
            (int) $floorPlan->real_estate_id === (int) $realEstate->id
                && (int) $floorPlan->tenant_id === (int) $realEstate->tenant_id,
            404
        );

        $file = $floorPlan->file;
        DB::transaction(fn () => $floorPlan->delete());
        $this->deleteStoredImages([$file]);

        return $this->floorPlanRedirect($realEstate)
            ->with('success', 'Planta baixa removida do imóvel.');
    }

    public function destroy(RealEstate $realEstate)
    {
        $this->authorizeAction('remover');
        $images = array_merge(array_filter([
            $realEstate->about_path_image,
            $realEstate->reason_path_image,
        ]), $realEstate->galleries()->pluck('file')->all(), $realEstate->constructionMedia()->pluck('file')->all(), $realEstate->floorPlans()->pluck('file')->all());

        DB::transaction(fn () => $realEstate->delete());
        $this->deleteStoredImages($images);

        return redirect()
            ->route('admin.dashboard.realEstate.index')
            ->with('success', __('dashboard.response_item_delete'));
    }

    private function validateRealEstate(Request $request): array
    {
        $validated = $request->validate([
            'tag_id' => ['nullable', 'integer', 'exists:tags,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],
            'feature_price_title' => ['nullable', 'string', 'max:255'],
            'feature_price' => ['nullable', 'string'],
            'highlights' => ['nullable', 'boolean'],
            'maps' => ['nullable', 'string'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_subtitle' => ['nullable', 'string', 'max:255'],
            'about_text' => ['nullable', 'string'],
            'about_path_image' => ['nullable', 'image', 'max:5120'],
            'remove_about_path_image' => ['nullable', 'boolean'],
            'reason_title' => ['nullable', 'string', 'max:255'],
            'reason_subtitle' => ['nullable', 'string', 'max:255'],
            'reason_text' => ['nullable', 'string'],
            'reason_path_image' => ['nullable', 'image', 'max:5120'],
            'remove_reason_path_image' => ['nullable', 'boolean'],
            'construction' => ['nullable', 'array'],
            'construction.title' => ['nullable', 'string', 'max:255'],
            'construction.reference_month' => ['nullable', 'string', 'max:50'],
            'steps' => ['nullable', 'array'],
            'steps.*.name' => ['nullable', 'string', 'max:255'],
            'steps.*.progress' => ['nullable', 'integer', 'between:0,100'],
            'steps.*.order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['highlights'] = $request->boolean('highlights');

        return $validated;
    }

    private function prepareRealEstateData(array $validated): array
    {
        unset(
            $validated['construction'],
            $validated['steps'],
            $validated['about_path_image'],
            $validated['reason_path_image'],
            $validated['remove_about_path_image'],
            $validated['remove_reason_path_image']
        );

        $features = $validated['features'] ?? '';
        $decodedFeatures = json_decode($features, true);

        if (is_array($decodedFeatures)) {
            $validated['features'] = array_values(array_filter($decodedFeatures, 'is_array'));
        } else {
            $features = preg_split('/\R/u', $features) ?: [];
            $validated['features'] = array_values(array_filter(
                array_map('trim', $features),
                static fn (string $feature) => $feature !== ''
            ));
        }

        return $validated;
    }

    private function saveConstruction(RealEstate $realEstate, array $validated): void
    {
        $constructionData = $validated['construction'] ?? [];
        $steps = collect($validated['steps'] ?? [])
            ->filter(static fn (array $step) => filled(trim($step['name'] ?? '')))
            ->values()
            ->map(static fn (array $step, int $index) => [
                'name' => trim($step['name']),
                'progress' => $step['progress'] ?? 0,
                'order' => $step['order'] ?? $index,
            ]);

        $construction = $realEstate->construction()->firstOrNew();
        $construction->fill([
            'title' => filled($constructionData['title'] ?? null)
                ? $constructionData['title']
                : 'Andamento da Obra',
            'reference_month' => $constructionData['reference_month'] ?? null,
            'overall_progress' => PropertyConstruction::calculateOverallProgress($steps),
        ]);
        $realEstate->construction()->save($construction);

        $construction->steps()->delete();
        $construction->steps()->createMany($steps->all());
    }

    private function storeImage(UploadedFile $file, ThemeManager $themeManager): string
    {
        $path = sprintf(
            'admin/uploads/images/templates/%s/%s/real-estate',
            $themeManager->current() ?? 'default',
            $themeManager->variation() ?? 'default'
        );
        $filename = Str::uuid().'.'.$file->extension();
        $storedPath = Storage::disk('public')->putFileAs($path, $file, $filename);

        if ($storedPath === false) {
            throw new \RuntimeException('Não foi possível salvar a imagem do imóvel.');
        }

        return $storedPath;
    }

    private function storeContactSectionImage(
        UploadedFile $file,
        ThemeManager $themeManager,
        ?int $tenantId
    ): string {
        $path = sprintf(
            'admin/uploads/images/tenants/%s/templates/%s/%s/real-estate-contact',
            $tenantId ?? 'default',
            $themeManager->current() ?? 'default',
            $themeManager->variation() ?? 'default'
        );
        $filename = Str::uuid().'.'.$file->extension();
        $storedPath = Storage::disk('public')->putFileAs($path, $file, $filename);

        if ($storedPath === false) {
            throw new \RuntimeException('Não foi possível salvar a imagem da sessão de contato.');
        }

        return $storedPath;
    }

    private function storeGalleryImage(UploadedFile $file, ThemeManager $themeManager): string
    {
        $path = sprintf(
            'admin/uploads/images/templates/%s/%s/real-estate-gallery',
            $themeManager->current() ?? 'default',
            $themeManager->variation() ?? 'default'
        );
        $filename = Str::uuid().'.'.$file->extension();
        $storedPath = Storage::disk('public')->putFileAs($path, $file, $filename);

        if ($storedPath === false) {
            throw new \RuntimeException('Não foi possível salvar a imagem da galeria do imóvel.');
        }

        return $storedPath;
    }

    private function storeConstructionImage(
        UploadedFile $file,
        RealEstate $realEstate,
        ThemeManager $themeManager
    ): string {
        $path = sprintf(
            'admin/uploads/images/tenants/%s/templates/%s/%s/real-estate-construction',
            $realEstate->tenant_id,
            $themeManager->current() ?? 'default',
            $themeManager->variation() ?? 'default'
        );
        $filename = Str::uuid().'.'.$file->extension();
        $storedPath = Storage::disk('public')->putFileAs($path, $file, $filename);

        if ($storedPath === false) {
            throw new \RuntimeException('Não foi possível salvar a imagem do andamento da obra.');
        }

        return $storedPath;
    }

    private function constructionMediaRedirect(RealEstate $realEstate)
    {
        return redirect()->route('admin.dashboard.realEstate.index', [
            'tab' => 'imoveis',
            'modal' => 'realestate-edit-'.$realEstate->id,
            'property_tab' => 'construction',
        ]);
    }

    private function storeFloorPlanImage(
        UploadedFile $file,
        RealEstate $realEstate,
        ThemeManager $themeManager
    ): string {
        $path = sprintf(
            'admin/uploads/images/tenants/%s/templates/%s/%s/real-estate-floor-plans',
            $realEstate->tenant_id,
            $themeManager->current() ?? 'default',
            $themeManager->variation() ?? 'default'
        );
        $filename = Str::uuid().'.'.$file->extension();
        $storedPath = Storage::disk('public')->putFileAs($path, $file, $filename);

        if ($storedPath === false) {
            throw new \RuntimeException('Não foi possível salvar a planta baixa do imóvel.');
        }

        return $storedPath;
    }

    private function floorPlanRedirect(RealEstate $realEstate)
    {
        return redirect()->route('admin.dashboard.realEstate.index', [
            'tab' => 'imoveis',
            'modal' => 'realestate-edit-'.$realEstate->id,
            'property_tab' => 'content',
        ]);
    }

    private function deleteStoredImages(array $paths): void
    {
        foreach (array_filter($paths) as $path) {
            if (! Storage::disk('public')->delete($path)) {
                Log::warning('Não foi possível remover uma imagem de imóvel.', [
                    'path' => $path,
                ]);
            }
        }
    }

    private function authorizeAction(string $action): void
    {
        $settingTheme = (new SettingThemeRepository)->settingTheme();

        abort_unless(
            checkPermission('realEstates', 'imoveis.'.$action, $settingTheme) === true,
            403
        );
    }
}
