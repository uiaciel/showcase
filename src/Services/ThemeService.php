<?php

namespace Uiaciel\Showcase\Services;

use Illuminate\Support\Facades\File;
use Uiaciel\Showcase\Services\ShowcaseService;

/**
 * Service untuk mengelola theme showcase
 */
class ThemeService
{
    /**
     * Get current theme dengan priority:
     * 1. Query parameter (?theme=xxx)
     * 2. Setting active_theme
     * 3. Config default_theme
     * 4. 'default'
     */
    public function getCurrentTheme(): string
    {
        // 1. Cek Override (untuk testing)
    if (config('showcase.enable_theme_override') && request()->has('theme')) {
        return request()->query('theme');
    }

    // 2. Ambil dari setting yang baru saja di-set di Controller
    $setting = app()->bound('current.setting')
    ? app('current.setting')
    : null;

    if ($setting && !empty($setting->active_theme)) {
        if ($this->themeExists($setting->active_theme)) {
            return $setting->active_theme;
        }
    }

    return config('showcase.default_theme', 'default');
    }

    /**
     * Get theme slug (same as theme name)
     */
    public function getThemeSlug(): string
    {
        return $this->getCurrentTheme();
    }

    /**
     * Check if theme exists di folder
     */
public function themeExists(string $theme): bool
{
    // Jika config 'showcase.themes_path' bernilai 'frontend'
    // maka path-nya: resources/views/frontend/{nama_theme}
    $path = resource_path('views/' . config('showcase.themes_path') . '/' . $theme);
    return File::isDirectory($path);
}

    /**
     * Get all available themes dari folder
     */
    public function getAvailableThemes(): array
    {
        $themesPath = resource_path('views/' . config('showcase.themes_path', 'frontend'));

        if (!File::isDirectory($themesPath)) {
            return [];
        }

        $folders = array_filter(glob("{$themesPath}/*"), 'is_dir');
        $themes = [];

        foreach ($folders as $folder) {
            $theme = basename($folder);
            $themes[$theme] = $this->getThemeDisplayName($theme);
        }

        ksort($themes);

        return $themes;
    }

    /**
     * Get theme display name
     */
    public function getThemeDisplayName(string $theme): string
    {
        return ucfirst(str_replace(['-', '_'], ' ', $theme));
    }

    /**
     * Get theme preview image
     */
    public function getThemePreviewImage(string $theme): ?string
    {
        $themePath = resource_path(config('showcase.themes_path') . '/' . $theme);

        // Cari file preview di theme folder
        $possibleFiles = [
            'preview.png',
            'preview.jpg',
            'screenshot.png',
            'screenshot.jpg',
            'theme-preview.png',
            'theme-preview.jpg',
        ];

        foreach ($possibleFiles as $file) {
            $filePath = "{$themePath}/{$file}";
            if (file_exists($filePath)) {
                return "/frontend/{$theme}/{$file}";
            }
        }

        return null;
    }

    /**
     * Get theme config (jika ada theme.php)
     */
    public function getThemeConfig(string $theme): ?array
    {
        $configPath = resource_path(config('showcase.themes_path') . '/' . $theme . '/theme.php');

        if (file_exists($configPath)) {
            return include $configPath;
        }

        return null;
    }
}
