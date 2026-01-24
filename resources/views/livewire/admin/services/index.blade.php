<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Manajemen Servis</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola layanan servis yang ditampilkan di website</p>
        </div>
        <flux:button :href="route('admin.services.create')" wire:navigate icon="plus" variant="primary">
            Tambah Servis
        </flux:button>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
            <p class="text-sm text-green-800 dark:text-green-200">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <flux:input 
                wire:model.live="search" 
                placeholder="Cari servis..." 
                icon="magnifying-glass"
                class="max-w-md"
            />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Preview
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Nama Servis
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Deskripsi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Urutan
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($services as $service)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4">
                                <div class="w-14 h-14 rounded-full {{ $service->icon_bg_color }} {{ $service->icon_text_color }} flex items-center justify-center">
                                    <span class="material-symbols-outlined text-3xl">{{ $service->icon }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $service->name }}</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Icon: {{ $service->icon }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $service->description }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <button 
                                    wire:click="toggleActive({{ $service->id }})"
                                    class="inline-flex items-center">
                                    @if($service->is_active)
                                        <flux:badge variant="solid" color="green">Aktif</flux:badge>
                                    @else
                                        <flux:badge variant="outline" color="gray">Nonaktif</flux:badge>
                                    @endif
                                </button>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                {{ $service->order }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <flux:button 
                                        size="sm" 
                                        variant="ghost" 
                                        :href="route('admin.services.edit', $service)" 
                                        wire:navigate
                                        icon="pencil"
                                    >
                                        Edit
                                    </flux:button>
                                    <flux:button 
                                        size="sm" 
                                        variant="danger" 
                                        wire:click="deleteService({{ $service->id }})"
                                        wire:confirm="Apakah Anda yakin ingin menghapus servis ini?"
                                        icon="trash"
                                    >
                                        Hapus
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="material-symbols-outlined text-gray-400 mb-4" style="font-size: 48px;">build</span>
                                    <p class="text-gray-500 dark:text-gray-400 text-lg font-medium">Belum ada servis</p>
                                    <p class="text-gray-400 dark:text-gray-500 text-sm">Tambahkan servis pertama Anda</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $services->links() }}
            </div>
        @endif
    </div>
</div>
