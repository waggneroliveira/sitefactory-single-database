<?php

namespace App\Modules\Client\Business;

use App\Models\BannerInner;
use App\Models\Contact;
use App\Models\Tenant;
use App\Services\ThemeManager;

class ContactPageService
{
    public function getPageData(ThemeManager $themeManager): array
    {
        $tenantTheme = Tenant::current();
        $theme = $themeManager;
        $themeData = $themeManager->theme();
        
        return [
            'contact' => Contact::first(),
            'bannerInner' => BannerInner::where('page', 'contato')->first(),
            'theme' => $theme,
            'themeData' => $themeData,
            'tenantTheme' => $tenantTheme,
        ];
    }
}
