<?php

namespace Uiaciel\Showcase\Services;

use Illuminate\Support\Str;
use Uiaciel\Showcase\Models\ShowcaseSetting;

/**
 * Service untuk mengelola showcase sites
 */
class ShowcaseService
{
    /**
     * Get semua showcase sites
     */
    public function getAllSites()
    {
        return ShowcaseSetting::all();
    }

    /**
     * Get site by slug (dari site_name)
     */
    public function getSiteBySlug(string $slug): ?ShowcaseSetting
    {

    $setting = ShowcaseSetting::where('slug', $slug)->first();

    return $setting;

    //     $cacheKey = 'showcase_site_' . $slug;

    //     return cache()->remember(
    //         $cacheKey,
    //         config('showcase.cache.ttl'),
    //         function () use ($slug) {

    //             $setting = ShowcaseSetting::where('slug', $slug)->first();

    //             // app()->instance('current.setting', $setting);

    //             return $setting;

    //         }
    //     );

    }

    /**
     * Generate slug dari site_name
     */
    public function getSiteSlug(ShowcaseSetting $setting): string
    {
        return Str::slug($setting->sitename ?? '');
    }

    /**
     * Get current showcase setting
     */
    public function getCurrentSetting(): ?ShowcaseSetting
    {
        return app('current.setting');
    }

    /**
     * Set current showcase setting
     */
    public function setCurrentSetting(ShowcaseSetting $setting)
    {
        app()->instance('current.setting', $setting);
    }

    /**
     * Clear showcase cache
     */
    public function clearCache(): void
    {
        $prefix = config('showcase.cache.prefix');
        cache()->forget($prefix . 'all_sites');
    }

    /**
     * Get showcase route prefix
     */
    public function getRoutePrefix(): string
    {
        return config('showcase.route_prefix', 'demo');
    }

    /**
     * Check if showcase is enabled
     */
    public function isEnabled(): bool
    {
        return config('showcase.enabled', true);
    }
}
