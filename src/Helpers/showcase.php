<?php

use Uiaciel\Showcase\Services\ShowcaseService;
use Uiaciel\Showcase\Services\ThemeService;

/**
 * Get current showcase setting
 *
 * @return \Uiaciel\SuryaCms\Models\Setting|null
 */
function showcase_setting()
{
    return app('showcase.setting');
}

/**
 * Get current showcase theme
 *
 * @return string
 */
function showcase_theme()
{
    return app(ThemeService::class)->getCurrentTheme();
}

/**
 * Get showcase theme slug
 *
 * @return string
 */
function showcase_theme_slug()
{
    return app(ThemeService::class)->getThemeSlug();
}

/**
 * Get view path untuk theme
 *
 * @param string $view
 * @return string
 *
 * @example theme_view('home') => 'frontend.default.home'
 */
function theme_view_showcase($view)
{
    $theme = showcase_theme();
    return "frontend.{$theme}.{$view}";
}

/**
 * Get view path untuk theme
 *
 * @param string $path
 * @return string
 *
 */
function theme_asset_showcase($path) {
    $theme = showcase_theme();
    return asset("frontend/{$theme}/{$path}");
}

/**
 * Get all showcase sites
 *
 * @return \Illuminate\Database\Eloquent\Collection
 */
function showcase_sites()
{
    return app(ShowcaseService::class)->getAllSites();
}

/**
 * Get showcase site by slug
 *
 * @param string $slug
 * @return \Uiaciel\SuryaCms\Models\Setting|null
 */
function showcase_site_by_slug($slug)
{
    return app(ShowcaseService::class)->getSiteBySlug($slug);
}

/**
 * Get showcase site slug
 *
 * @param \Uiaciel\SuryaCms\Models\Setting $setting
 * @return string
 */
function showcase_site_slug($setting)
{
    return app(ShowcaseService::class)->getSiteSlug($setting);
}

/**
 * Get showcase route URL
 *
 * @param \Uiaciel\SuryaCms\Models\Setting $setting
 * @param string|null $theme
 * @return string
 */
function showcase_route($setting, $theme = null)
{
    $slug = showcase_site_slug($setting);
    $prefix = config('showcase.route_prefix', 'demo');
    $url = url("/{$prefix}/{$slug}");

    if ($theme && config('showcase.enable_theme_override', true)) {
        $url .= "?theme={$theme}";
    }

    return $url;
}

/**
 * Check if current route is showcase
 *
 * @return bool
 */
function is_showcase()
{
    return app('showcase.is_showcase', false);
}

/**
 * Get available themes list
 *
 * @return array
 */
function available_themes()
{
    return app(ThemeService::class)->getAvailableThemes();
}

/**
 * Get theme display name
 *
 * @param string $theme
 * @return string
 */
function theme_display_name($theme)
{
    return ucfirst(str_replace(['-', '_'], ' ', $theme));
}
