<?php

namespace Uiaciel\Showcase\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Uiaciel\Showcase\Models\ShowcaseSetting;
use Uiaciel\SuryaCms\Models\Setting;
use Uiaciel\Showcase\Services\ShowcaseService;
use Uiaciel\Showcase\Services\ThemeService;
use Illuminate\Support\Str;
/**
 * Controller untuk admin management showcase
 */
class AdminShowcaseController extends BaseController
{
    public function __construct(
        protected ShowcaseService $showcaseService,
        protected ThemeService $themeService
    ) {}

    /**
     * Display showcase list
     */
    public function index()
    {
        $sites = $this->showcaseService->getAllSites();

        return view('showcase::admin.showcase.index', [
            'sites' => $sites,
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        $themes = $this->themeService->getAvailableThemes();

        return view('showcase::admin.showcase.create', [
            'themes' => $themes,
        ]);
    }

    /**
     * Store new showcase
     */
    public function store(Request $request)
    {
        $this->validate([
            'sitename' => 'required|string|max:255',
            'active_theme' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        ShowcaseSetting::create([
            'sitename' => $request->sitename,
            'slug' => Str::slug($request->sitename),
            'active_theme' => $request->active_theme,
            'description' => $request->description,
        ]);

        $this->showcaseService->clearCache();

        return redirect()->route('admin.showcase.index')
            ->with('success', 'Showcase berhasil dibuat');
    }

    /**
     * Show edit form
     */
    public function edit(Setting $setting)
    {
        $themes = $this->themeService->getAvailableThemes();

        return view('showcase::admin.showcase.edit', [
            'setting' => $setting,
            'themes' => $themes,
        ]);
    }

    /**
     * Update showcase
     */
    public function update(Request $request, Setting $setting)
    {
        $validated = $request->validate([
            'sitename' => 'required|string|max:255',
            'active_theme' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $setting->update($validated);
        $this->showcaseService->clearCache();

        return redirect()->route('admin.showcase.index')
            ->with('success', 'Showcase berhasil diperbarui');
    }

    /**
     * Delete showcase
     */
    public function destroy(Setting $setting)
    {
        $setting->delete();
        $this->showcaseService->clearCache();

        return redirect()->route('admin.showcase.index')
            ->with('success', 'Showcase berhasil dihapus');
    }
}
