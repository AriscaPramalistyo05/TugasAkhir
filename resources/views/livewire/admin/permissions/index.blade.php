<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Manajemen Permission</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola hak akses sistem</p>
        </div>
        <flux:button :href="route('admin.permissions.create')" wire:navigate icon="plus" variant="primary">
            Tambah Permission
        </flux:button>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
            <p class="text-sm text-green-800 dark:text-green-200">{{ session('success') }}</p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200">{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <flux:input 
                wire:model.live="search" 
                placeholder="Cari permission..." 
                icon="magnifying-glass"
                class="max-w-md"
            />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Nama Permission
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Deskripsi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Kategori
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Digunakan Oleh
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($permissions as $permission)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-medium text-gray-900 dark:text-white">
                                        {{ $permission->display_name ?? ucwords(str_replace(['.', '-', '_'], ' ', $permission->name)) }}
                                    </span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">
                                        {{ $permission->name }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                {{ $permission->description ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($permission->group)
                                    <flux:badge variant="outline">
                                        {{ $permission->group }}
                                    </flux:badge>
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                {{ $permission->roles_count }} {{ Str::plural('role', $permission->roles_count) }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <flux:button 
                                        size="sm" 
                                        variant="ghost" 
                                        :href="route('admin.permissions.edit', $permission)" 
                                        wire:navigate
                                        icon="pencil"
                                    >
                                        Edit
                                    </flux:button>
                                    <flux:button 
                                        size="sm" 
                                        variant="danger" 
                                        wire:click="deletePermission({{ $permission->id }})"
                                        wire:confirm="Apakah Anda yakin ingin menghapus permission ini?"
                                        icon="trash"
                                    >
                                        Hapus
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <flux:icon.key class="w-12 h-12 text-gray-400 mb-4" />
                                    <p class="text-gray-500 dark:text-gray-400 text-lg font-medium">Tidak ada permission</p>
                                    <p class="text-gray-400 dark:text-gray-500 text-sm">Buat permission pertama Anda untuk memulai</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permissions->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $permissions->links() }}
            </div>
        @endif
    </div>
</div>