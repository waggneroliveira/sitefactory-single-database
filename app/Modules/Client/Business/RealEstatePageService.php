<?php

namespace App\Modules\Client\Business;

use App\Models\BannerInner;
use App\Models\Contact;
use App\Models\RealEstate;
use App\Models\RealEstateContactSection;
use App\Models\RealEstateSection;
use App\Models\Tag;
use App\Models\Tenant;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RealEstatePageService
{
    public function getPageData(Request $request, ThemeManager $themeManager): array
    {
        $theme = $themeManager;
        $themeData = $themeManager->theme();
        $tenantTheme = Tenant::current();
        $tagExists = Rule::exists('tags', 'id')->where(function ($query) use ($tenantTheme) {
            $query->where('active', true);

            if ($tenantTheme) {
                $query->where('tenant_id', $tenantTheme->id);
            }
        });
        $maxPriceRules = ['nullable', 'numeric', 'min:0'];

        if ($request->filled('min_price')) {
            $maxPriceRules[] = 'gte:min_price';
        }

        $filters = array_merge([
            'q' => '',
            'tag_id' => null,
            'min_price' => null,
            'max_price' => null,
            'sort' => 'recent',
        ], $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tag_id' => ['nullable', 'integer', $tagExists],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => $maxPriceRules,
            'sort' => ['nullable', 'in:recent,price_asc,price_desc'],
        ]));
        $filters['q'] = trim($filters['q'] ?? '');
        $filters['sort'] = $filters['sort'] ?? 'recent';

        $query = RealEstate::with('tag')
            ->active()
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $search = '%'.$filters['q'].'%';

                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', $search)
                        ->orWhere('description', 'like', $search);
                });
            })
            ->when($filters['tag_id'] ?? null, fn ($query, $tagId) => $query->where('tag_id', $tagId))
            ->when(isset($filters['min_price']), fn ($query) => $query->where('feature_price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn ($query) => $query->where('feature_price', '<=', $filters['max_price']));

        if ($filters['sort'] === 'price_asc') {
            $query->orderByRaw('feature_price IS NULL ASC')->orderBy('feature_price');
        } elseif ($filters['sort'] === 'price_desc') {
            $query->orderByRaw('feature_price IS NULL ASC')->orderByDesc('feature_price');
        } else {
            $query->orderByDesc('highlights')->latest();
        }

        return [
            'realEstates' => $query->paginate(12)->withQueryString(),
            'realEstateTags' => $this->getSearchTags(),
            'realEstateSection' => RealEstateSection::active()->first(),
            'bannerInner' => BannerInner::where('page', 'empreendimento')->first(),
            'contact' => Contact::first(),
            'theme' => $theme,
            'themeData' => $themeData,
            'tenantTheme' => $tenantTheme,
            'filters' => $filters,
        ];
    }

    public function getDetailData(string $slug, ThemeManager $themeManager): array
    {
        return [
            'realEstate' => RealEstate::with([
                'tag',
                'construction.steps',
                'constructionMedia',
                'floorPlans',
                'galleries' => fn ($query) => $query->active()->sorting(),
            ])
                ->active()
                ->where('slug', $slug)
                ->firstOrFail(),
            'theme' => $themeManager,
            'themeData' => $themeManager->theme(),
            'tenantTheme' => Tenant::current(),
            'contactSection' => RealEstateContactSection::first(),
        ];
    }

    public function getSearchTags()
    {
        return Tag::query()
            ->where('active', true)
            ->whereHas('realEstates', fn ($query) => $query->active())
            ->orderBy('sorting')
            ->orderBy('name')
            ->get();
    }
}