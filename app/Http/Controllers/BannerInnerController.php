<?php

namespace App\Http\Controllers;

use App\Models\BannerInner;
use App\Repositories\SettingThemeRepository;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class BannerInnerController extends Controller
{
    public function index(ThemeManager $themeManager)
    {
        $this->authorizeAction('visualizar');
        $bannerInners = BannerInner::latest()->get();
        $theme = $themeManager;
        $themeData = $themeManager->theme();
        $bannerInnerLimit = $themeManager->getLimit('banner_inner', 0);
        $bannerInnerPages = $this->availablePages($themeManager);

        return view('admin.blades.bannerInner.index', compact(
            'bannerInners',
            'themeData',
            'theme',
            'bannerInnerLimit',
            'bannerInnerPages',
        ));
    }

    public function store(Request $request, ThemeManager $themeManager)
    {
        $this->authorizeAction('criar');
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'page' => ['required', 'string', Rule::in(array_keys($this->availablePages($themeManager)))],
            'description' => ['nullable', 'string'],
            'path_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
        ]);
        $file = $validated['path_image'];
        unset($validated['path_image']);

        $storedImage = $this->storeImage($file, $themeManager);

        try {
            BannerInner::create([
                ...$validated,
                'path_image' => $storedImage,
            ]);
        } catch (Throwable $exception) {
            $this->deleteStoredImages([$storedImage]);
            throw $exception;
        }

        return redirect()
            ->route('admin.dashboard.bannerInner.index')
            ->with('success', __('dashboard.response_item_create'));
    }

    public function update(Request $request, BannerInner $bannerInner, ThemeManager $themeManager)
    {
        $this->authorizeAction('editar');
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'page' => ['required', 'string', Rule::in(array_keys($this->availablePages($themeManager)))],
            'description' => ['nullable', 'string'],
            'path_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
        ]);

        $oldImage = $bannerInner->path_image;
        $newImage = null;

        if ($request->hasFile('path_image')) {
            $newImage = $this->storeImage($request->file('path_image'), $themeManager);
            $validated['path_image'] = $newImage;
        }

        try {
            $bannerInner->update($validated);
        } catch (Throwable $exception) {
            $this->deleteStoredImages([$newImage]);
            throw $exception;
        }

        if ($newImage !== null) {
            $this->deleteStoredImages([$oldImage]);
        }

        return redirect()
            ->route('admin.dashboard.bannerInner.index')
            ->with('success', __('dashboard.response_item_update'));
    }

    public function destroy(BannerInner $bannerInner)
    {
        $this->authorizeAction('remover');
        $image = $bannerInner->path_image;
        $bannerInner->delete();
        $this->deleteStoredImages([$image]);

        return redirect()
            ->route('admin.dashboard.bannerInner.index')
            ->with('success', __('dashboard.response_item_delete'));
    }

    private function storeImage(UploadedFile $file, ThemeManager $themeManager): string
    {
        $path = sprintf(
            'admin/uploads/images/templates/%s/%s/banner-inner',
            $themeManager->current(),
            $themeManager->variation() ?? 'default'
        );
        $filename = Str::uuid().'.'.$file->extension();
        $storedPath = Storage::disk('public')->putFileAs($path, $file, $filename);

        if ($storedPath === false) {
            throw new \RuntimeException('Não foi possível salvar a imagem do banner interno.');
        }

        return $storedPath;
    }

    private function deleteStoredImages(array $paths): void
    {
        foreach (array_filter($paths) as $path) {
            if (! Storage::disk('public')->delete($path)) {
                Log::warning('Não foi possível remover uma imagem de banner interno.', [
                    'path' => $path,
                ]);
            }
        }
    }

    private function authorizeAction(string $action): void
    {
        $settingTheme = (new SettingThemeRepository)->settingTheme();

        abort_unless(
            checkPermission('banner_inner', 'banner interno.'.$action, $settingTheme) === true,
            403
        );
    }

    private function availablePages(ThemeManager $themeManager): array
    {
        $pageMap = [
            'about' => 'sobre',
            'services' => 'servicos',
            'products' => 'produtos',
            'contact' => 'contato',
            'imoveis' => 'empreendimento',
        ];
        $layout = $themeManager->layoutConfig();

        return collect($pageMap)
            ->filter(function (string $pageValue, string $pageKey) use ($layout, $themeManager) {
                return in_array('banner_inner', $layout[$pageKey] ?? [], true)
                    && app('view')->exists($themeManager->view($pageKey));
            })
            ->mapWithKeys(fn (string $pageValue) => [
                $pageValue => BannerInner::PAGE_LABELS[$pageValue],
            ])
            ->all();
    }
}
