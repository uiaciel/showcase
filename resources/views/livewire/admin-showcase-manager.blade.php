<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Manage Showcase</h2>
        <button
            wire:click="openCreate"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors flex items-center gap-2"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Showcase
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Site Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Theme</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($sites as $site)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div>
                                <div class="font-semibold">{{ $site->sitename }}</div>
                                <div class="text-xs text-gray-500">/demo/{{ \Illuminate\Support\Str::slug($site->sitename) }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                {{ theme_display_name($site->active_theme) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm flex gap-2">
                            <button
                                wire:click="openEdit({{ $site->id }})"
                                class="px-3 py-1 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 rounded transition-colors text-xs font-semibold"
                            >
                                Edit
                            </button>
                            <button
                                wire:click="delete({{ $site->id }})"
                                wire:confirm="Are you sure?"
                                class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-800 rounded transition-colors text-xs font-semibold"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                            Belum ada showcase websites
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ $editingId ? 'Edit Showcase' : 'Create Showcase' }}
                    </h3>
                </div>

                <form class="p-6 space-y-4" wire:submit="save">
                    <!-- Site Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Site Name</label>
                        <input
                            type="text"
                            wire:model="sitename"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                            placeholder="Enter site name"
                        >
                        @error('sitename') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Theme -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Theme</label>
                        <select
                            wire:model="active_theme"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                        >
                            <option value="">Select theme...</option>
                            @foreach($themes as $key => $name)
                                <option value="{{ $key }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('active_theme') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                        <textarea
                            wire:model="description"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                            placeholder="Enter description (optional)"
                            rows="3"
                        ></textarea>
                        @error('description') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-2 justify-end pt-4">
                        <button
                            type="button"
                            wire:click="$set('showModal', false)"
                            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 rounded transition-colors"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors"
                        >
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
