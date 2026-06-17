<div class="min-h-screen bg-gray-100">
    <!-- Header Bar -->
    <div class="sticky top-0 z-50 bg-white shadow-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <!-- Left: Back Button & Site Info -->
                <div class="flex items-center gap-4">
                    <a href="" class="flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Kembali
                    </a>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">{{ $setting->sitename ?? 'Demo' }}</h1>
                        <p class="text-sm text-gray-600">Theme: <span class="font-semibold">{{ ucfirst($currentTheme) }}</span></p>
                    </div>
                </div>

                <!-- Center: Device Selector -->
                <div class="flex items-center gap-2 bg-gray-100 rounded-lg p-2">
                    @foreach(['mobile' => '📱 Mobile', 'tablet' => '📱 Tablet', 'desktop' => '🖥️ Desktop'] as $device => $label)
                        <button
                            type="button"
                            wire:click="selectDevice('{{ $device }}')"
                            :class="{
                                'bg-blue-600 text-white': $wire.selectedDevice === '{{ $device }}',
                                'bg-white text-gray-700 hover:bg-gray-50': $wire.selectedDevice !== '{{ $device }}'
                            }"
                            class="px-4 py-2 rounded transition-all text-sm font-medium"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <!-- Right: Theme Selector & Refresh -->
                <div class="flex items-center gap-3">
                    <select
                        wire:model.live="currentTheme"
                        class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600"
                    >
                        @foreach($availableThemes as $themeKey => $themeName)
                            <option value="{{ $themeKey }}">{{ $themeName }}</option>
                        @endforeach
                    </select>

                    <button
                        wire:click="$refresh"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Refresh
                    </button>
                </div>
            </div>

            <!-- Theme Info Bar -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center gap-4 text-sm flex-wrap">
                    <div>
                        <span class="text-gray-600">Setting ID:</span>
                        <span class="font-semibold text-gray-900">{{ $demoSiteId }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Site:</span>
                        <span class="font-semibold text-gray-900">{{ ucfirst($demoSlug) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Active Theme:</span>
                        <span class="font-semibold text-gray-900">{{ $setting->active_theme ?? 'default' }}</span>
                    </div>
                    @if($currentTheme !== ($setting->active_theme ?? 'default'))
                        <div class="ml-auto px-3 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">
                            ⚠️ Preview Mode: {{ ucfirst($currentTheme) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Area -->
    <div class="p-6">
        <!-- Mobile Preview -->
        @if($selectedDevice === 'mobile')
            <div class="mx-auto max-w-sm" style="aspect-ratio: 9 / 19.5;">
                <div class="h-full border-8 border-black rounded-3xl shadow-2xl overflow-hidden bg-white">
                    <div class="h-full flex flex-col">
                        <!-- Phone Status Bar -->
                        <div class="bg-black text-white text-xs px-4 py-2 flex justify-between items-center">
                            <span class="font-semibold">9:41</span>
                            <span class="flex-1 text-center">📶 📡 🔋</span>
                        </div>
                        <!-- Preview Content -->
                        <iframe
                            src="{{ $previewUrl }}"
                            class="flex-1 w-full border-none"
                            loading="lazy"
                            title="Mobile Preview"
                        ></iframe>
                    </div>
                </div>
            </div>
        @endif

        <!-- Tablet Preview -->
        @if($selectedDevice === 'tablet')
            <div class="mx-auto max-w-2xl">
                <div class="border-8 border-gray-800 rounded-2xl shadow-2xl overflow-hidden bg-white">
                    <div class="aspect-video flex flex-col">
                        <!-- Tablet Status Bar -->
                        <div class="bg-gray-900 text-white text-xs px-6 py-3 flex justify-between items-center">
                            <span class="font-semibold">9:41</span>
                            <span class="font-semibold">iPad</span>
                            <span class="flex gap-1">📶 📡 🔋</span>
                        </div>
                        <!-- Preview Content -->
                        <iframe
                            src="{{ $previewUrl }}"
                            class="flex-1 w-full border-none"
                            loading="lazy"
                            title="Tablet Preview"
                        ></iframe>
                    </div>
                </div>
            </div>
        @endif

        <!-- Desktop Preview -->
        @if($selectedDevice === 'desktop')
            <div class="mx-auto max-w-full">
                <div class="border-8 border-gray-800 rounded-xl shadow-2xl overflow-hidden bg-white">
                    <div class="aspect-video w-full flex flex-col">
                        <!-- Browser Chrome -->
                        <div class="bg-gray-200 px-6 py-3 flex items-center gap-4 border-b border-gray-300">
                            <div class="flex gap-2">
                                <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            </div>
                            <div class="flex-1 bg-white rounded px-3 py-1 text-xs text-gray-600 truncate">
                                {{ $previewUrl }}
                            </div>
                        </div>
                        <!-- Preview Content -->
                        <iframe
                            src="{{ $previewUrl }}"
                            class="flex-1 w-full border-none"
                            loading="lazy"
                            title="Desktop Preview"
                        ></iframe>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
