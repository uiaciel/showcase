<?php

namespace Uiaciel\Showcase\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

/**
 * Artisan command untuk install showcase package
 *
 * Fungsi:
 * - Publish config
 * - Run migrations
 * - Seed demo data (optional)
 */
class ShowcaseInstallCommand extends Command
{
    protected $signature = 'showcase:install {--seed : Seed demo showcase data}';
    protected $description = 'Install showcase package';

    public function handle()
    {
        $this->info('Installing Showcase Package...');

        // 1. Publish config
        $this->info('Publishing config...');
        Artisan::call('vendor:publish', [
            '--provider' => \Uiaciel\Showcase\ShowcaseServiceProvider::class,
            '--tag' => 'showcase-config',
            '--force' => true,
        ]);

        // 2. Run migrations
        $this->info('Running migrations...');
        Artisan::call('migrate', ['--force' => true]);

        // 3. Optional: seed demo data
        if ($this->option('seed')) {
            $this->info('Seeding showcase demo data...');
            if (class_exists(\Uiaciel\Showcase\Database\Seeders\ShowcaseSeeder::class)) {
                Artisan::call('db:seed', [
                    '--class' => \Uiaciel\Showcase\Database\Seeders\ShowcaseSeeder::class,
                ]);
            }
        }

        $this->info('✅ Showcase package installed successfully!');
        $this->info('');
        $this->info('Usage:');
        $this->info('  Frontend: /demo');
        $this->info('  Admin: /admin/showcase');
        $this->info('');
        $this->info('Helper functions available:');
        $this->info('  showcase_setting() - Get current showcase setting');
        $this->info('  showcase_theme() - Get current showcase theme');
        $this->info('  theme_view($view) - Get theme view path');
        $this->info('  showcase_route($setting, $theme) - Get showcase URL');
    }
}
