<?php

namespace Uiaciel\MultisiteDemo\Helpers;

use Uiaciel\SuryaCms\Models\Setting;

/**
 * Demo Resolver untuk menangani multisite dengan setting id
 * Menggantikan get_cms_setting() menjadi setting-aware
 */
class DemoResolver
{
    protected static ?int $demoSiteId = null;

    /**
     * Set ID situs demo saat ini
     */
    public static function setDemoSiteId(?int $id): void
    {
        self::$demoSiteId = $id;
    }

    /**
     * Dapatkan ID situs demo saat ini
     */
    public static function getDemoSiteId(): ?int
    {
        return self::$demoSiteId;
    }

    /**
     * Dapatkan setting dengan awareness terhadap demo site id
     */
    public static function getSetting(int $id = null): ?Setting
    {
        $id = $id ?? self::$demoSiteId;

        if (! $id) {
            return cache()->remember('cms_settings', 3600, function () {
                try {
                    return Setting::first();
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Error fetching CMS settings: ' . $e->getMessage());
                }
                return null;
            });
        }

        return cache()->remember("cms_settings_demo_{$id}", 3600, function () use ($id) {
            try {
                return Setting::find($id);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Error fetching demo site settings ID {$id}: " . $e->getMessage());
            }
            return null;
        });
    }

    /**
     * Clear cache untuk demo site tertentu
     */
    public static function clearCache(int $id = null): void
    {
        if ($id) {
            cache()->forget("cms_settings_demo_{$id}");
        } else {
            cache()->forget('cms_settings');
        }
    }

    /**
     * Get demo sites mapping
     */
    public static function getDemoSites(): array
    {
        return cache()->remember('demo_sites_list', 3600, function () {
            return Setting::all()->mapWithKeys(function ($item) {
                return [
                    $item->id => [
                        'slug' => \Illuminate\Support\Str::slug($item->sitename),
                        'name' => $item->sitename,
                        'theme' => $item->active_theme ?? 'default'
                    ]
                ];
            })->toArray();
        });
    }

    /**
     * Get demo site ID dari slug
     */
    public static function getIdFromSlug(string $slug): ?int
    {
        return cache()->remember("demo_site_id_slug_{$slug}", 3600, function () use ($slug) {
            return Setting::all()->filter(function ($item) use ($slug) {
                return \Illuminate\Support\Str::slug($item->sitename) === $slug;
            })->first()?->id;
        });
    }
}

if (! function_exists('setting')) {
    /**
     * Helper function untuk get_cms_setting() dengan awareness demo site
     */
    function setting(int $id = null)
    {
        return \Uiaciel\MultisiteDemo\Helpers\DemoResolver::getSetting($id);
    }
}

if (! function_exists('demo_site_id')) {
    /**
     * Helper function untuk mendapatkan demo site id saat ini
     */
    function demo_site_id()
    {
        return \Uiaciel\MultisiteDemo\Helpers\DemoResolver::getDemoSiteId();
    }
}

if (! function_exists('demo_sites')) {
    /**
     * Helper function untuk mendapatkan semua demo sites
     */
    function demo_sites()
    {
        return \Uiaciel\MultisiteDemo\Helpers\DemoResolver::getDemoSites();
    }
}
