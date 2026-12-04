<?php

namespace App\Modules\Client\Business;

use App\Models\BannerInner;
use App\Models\Contact;
use App\Models\RealEstate;
use App\Models\RealEstateSection;
use App\Models\Tenant;
use App\Services\ThemeManager;

class RealEstatePageService
{
    public function getPageData(ThemeManager $themeManager): array
    {
        $theme = $themeManager;
        $themeData = $themeManager->theme();
        $tenantTheme = Tenant::current();

        return [
            'realEstates' => RealEstate::with('tag')
                ->active()
                ->orderByDesc('highlights')
                ->latest()
                ->get(),
            'realEstateSection' => RealEstateSection::active()->first(),
            'bannerInner' => BannerInner::first(),
            'contact' => Contact::first(),
            'theme' => $theme,
            'themeData' => $themeData,
            'tenantTheme' => $tenantTheme,
        ];
    }
}