<?php

namespace Uiaciel\Showcase\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Uiaciel\Showcase\Models\ShowcaseSetting;
use Uiaciel\Showcase\Services\ShowcaseService;
use Uiaciel\Showcase\Services\ThemeService;
use Illuminate\Support\Str;

/**
 * Livewire component untuk admin manage showcase
 */
class AdminShowcaseManager extends Component
{
    use WithPagination;

    public $showModal = false;
    public $editingId = null;
    public $sitename = '';
    public $active_theme = '';
    public $description = '';

    protected $showcaseService;
    protected $themeService;

    public function __construct()
    {
        $this->showcaseService = app(ShowcaseService::class);
        $this->themeService = app(ThemeService::class);
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $setting = ShowcaseSetting::find($id);
        if (!$setting) return;

        $this->editingId = $id;
        $this->sitename = $setting->sitename;
        $this->active_theme = $setting->active_theme;
        $this->description = $setting->description ?? '';
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'sitename' => 'required|string|max:255',
            'active_theme' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        if ($this->editingId) {
            $setting = ShowcaseSetting::find($this->editingId);
            $setting->update([
                'sitename' => $this->sitename,
                'slug' => Str::slug($this->sitename),
                'active_theme' => $this->active_theme,
                'description' => $this->description,
            ]);
            $this->dispatch('notify', message: 'Showcase berhasil diperbarui');
        } else {
            ShowcaseSetting::create([
                'sitename' => $this->sitename,
                'slug' => Str::slug($this->sitename),
                'active_theme' => $this->active_theme,
                'description' => $this->description,
            ]);
            $this->dispatch('notify', message: 'Showcase berhasil dibuat');
        }

        $this->showcaseService->clearCache();
        $this->resetForm();
        $this->showModal = false;
    }

    public function delete($id)
    {
        ShowcaseSetting::find($id)?->delete();
        $this->showcaseService->clearCache();
        $this->dispatch('notify', message: 'Showcase berhasil dihapus');
    }

    public function resetForm()
    {
        $this->sitename = '';
        $this->active_theme = '';
        $this->description = '';
        $this->editingId = null;
    }

    public function render()
    {

        $sites = ShowcaseSetting::all();
        $themes = $this->themeService->getAvailableThemes();

        return view('showcase::livewire.admin-showcase-manager', [
            'sites' => $sites,
            'themes' => $themes,
        ])->layout('suryacms::layouts.app');
    }
}
