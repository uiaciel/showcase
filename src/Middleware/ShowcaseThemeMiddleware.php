<?php

namespace Uiaciel\Showcase\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Uiaciel\Showcase\Services\ThemeService;

class ShowcaseThemeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $slug = $request->route('slug');

        if (!empty($slug)) {

            $theme = app(ThemeService::class)->getCurrentTheme();

            $path = resource_path(
                'views/' .
                config('showcase.themes_path', 'frontend') .
                '/' .
                $theme
            );

            View::prependNamespace('frontend', $path);
        }

        return $next($request);
    }
}
