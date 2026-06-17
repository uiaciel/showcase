<?php

namespace Uiaciel\Showcase\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Uiaciel\Showcase\Services\ShowcaseService;
use Uiaciel\Showcase\Services\ThemeService;

/**
 * Livewire component untuk menampilkan showcase grid
 */
class ShowcaseGrid extends Component
{
    use WithPagination;

    protected $showcaseService;
    protected $themeService;

    public function __construct()
    {
        $this->showcaseService = app(ShowcaseService::class);
        $this->themeService = app(ThemeService::class);
    }

    public function render()
    {
        // $perPage = config('showcase.grid.per_page', 6);
        $sites = $this->showcaseService->getAllSites();

        return view('showcase::livewire.showcase-grid', [
            'sites' => $sites,
            'themeService' => $this->themeService,
        ])->layout('showcase::layouts.app');
    }
}
