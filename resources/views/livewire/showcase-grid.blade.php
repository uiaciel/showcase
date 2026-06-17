<div class="py-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($sites as $site)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <!-- Preview Image -->
                <div class="relative h-48 bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center">
                    @php
                        $previewImage = $themeService->getThemePreviewImage($site->active_theme);
                    @endphp

                    @if($previewImage)
                        <img src="{{ asset($previewImage) }}" alt="{{ $site->sitename }}" class="w-full h-full object-cover">
                    @else
                        <div class="text-center">
                            <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                            </svg>
                            <p class="text-gray-400 mt-2">No Preview</p>
                        </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $site->sitename }}</h3>

                    @if($site->description)
                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $site->description }}</p>
                    @endif

                    <!-- Theme Badge -->
                    @if(config('showcase.grid.show_theme', true))
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                {{ theme_display_name($site->active_theme) }}
                            </span>
                        </div>
                    @endif

                    <!-- Preview Button -->
                    <a
                        href="{{ showcase_route($site) }}"
                        class="w-full block text-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded transition-colors"
                    >
                        Preview →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-gray-600 text-lg">Belum ada showcase websites</p>
            </div>
        @endforelse
    </div>

</div>
