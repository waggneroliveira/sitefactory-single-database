<?php

namespace App\Modules\Client\Presentation\Controllers;

use App\Models\Tenant;
use App\Modules\Client\Business\RealEstatePageService;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\View\View;

class RealEstateController
{
    public function __construct(protected RealEstatePageService $service)
    {
    }

    public function index(Request $request, ThemeManager $theme): View
    {
        $tenantTheme = Tenant::current();
        $data = $this->service->getPageData($request, $theme);
        $viewName = $theme->view('imoveis');

        if (ViewFacade::exists($viewName)) {
            return view($viewName, $data)
                ->with('theme', $theme)
                ->with('tenantTheme', $tenantTheme);
        }

        return view($theme->error('404'))
            ->with('theme', $theme)
            ->with('tenantTheme', $tenantTheme);
    }

    public function show(string $slug, ThemeManager $theme): View
    {
        $tenantTheme = Tenant::current();
        $data = $this->service->getDetailData($slug, $theme);
        $viewName = $theme->view('imovel');

        if (ViewFacade::exists($viewName)) {
            return view($viewName, $data)
                ->with('theme', $theme)
                ->with('tenantTheme', $tenantTheme);
        }

        return view($theme->error('404'))
            ->with('theme', $theme)
            ->with('tenantTheme', $tenantTheme);
    }
}
