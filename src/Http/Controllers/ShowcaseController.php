<?php

namespace Uiaciel\Showcase\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Uiaciel\Showcase\Services\ShowcaseService;
use Uiaciel\Showcase\Services\ThemeService;
use Illuminate\Support\Facades\Log;
use Uiaciel\Suryacms\Models\Setting;

/**
 * Controller untuk showcase frontend
 */
class ShowcaseController extends BaseController
{
    public function __construct(
        protected ShowcaseService $showcaseService
    ) {}

    /**
     * Display showcase grid - list semua demo sites
     */
    public function index()
    {
        $sites = $this->showcaseService->getAllSites();

        return view('showcase::showcase.grid', [
            'sites' => $sites,
        ]);
    }

    /**
     * Display showcase detail - website tertentu
     */
    public function show($slug)
    {
        // Debug: log akses showcase
        Log::info('Showcase: Accessing showcase', [
            'slug' => $slug,
            'url' => request()->url(),
            'timestamp' => now(),
        ]);

        // 1. Cari setting berdasarkan slug
        $setting = $this->showcaseService->getSiteBySlug($slug);

        if (!$setting) {
            Log::warning('Showcase: Setting not found', [
                'slug' => $slug,
                'available_sites' => $this->showcaseService->getAllSites()
                    ->map(fn($s) => $this->showcaseService->getSiteSlug($s))
                    ->toArray(),
            ]);
            abort(404, "Website dengan slug '{$slug}' tidak ditemukan.");
        }

        Log::info('Showcase: Setting found', [
            'slug' => $slug,
            'setting_id' => $setting->id,
            'sitename' => $setting->sitename,
            'active_theme' => $setting->active_theme,

        ]);

        // 2. PENTING: Daftarkan ke container + update cache cms_settings
        // Ini memastikan ThemeService dan SuryaCMS menggunakan setting showcase
        // $this->showcaseService->setCurrentSetting($setting);

        // 3. Ambil theme yang sesuai dengan setting
        // $theme = app(ThemeService::class)->getCurrentTheme();

        Log::info('Showcase: Theme loaded', [
            'slug' => $slug,
            // 'theme' => $theme,
            'setting_id' => $setting->id,
        ]);

        // 4. Render view dari theme dengan layout yang sesuai
        // theme_view() akan menghasilkan: frontend.{theme}.index
        // View ini akan menggunakan layout dari theme yang sama
        $view = theme_view_showcase('index');

        Log::info('Showcase: View rendering', [
            'slug' => $slug,
            'view' => $view,
            // 'theme' => $theme,
            'setting_data' => [
                'id' => $setting->id,
                'sitename' => $setting->sitename,
                'active_theme' => $setting->active_theme,
            ],
        ]);

        return view($view, [
            'setting' => $setting,
            // 'theme' => $theme,
        ]);
    }
}
