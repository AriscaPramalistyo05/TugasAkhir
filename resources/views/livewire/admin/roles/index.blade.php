<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Role Management</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage user roles and their permissions</p>
        </div>
        <flux:button :href="route('admin.roles.create')" wire:navigate icon="plus" variant="primary">
            Add Role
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
                placeholder="Search roles..." 
                icon="magnifying-glass"
                class="max-w-md"
            />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Role Name
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($roles as $role)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <flux:badge variant="{{ $role->name === 'admin' ? 'solid' : 'outline' }}" class="text-sm">
                                        {{ ucfirst($role->name) }}
                                    </flux:badge>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $role->users_count }} {{ Str::plural('user', $role->users_count) }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <flux:button 
                                        size="sm" 
                                        variant="ghost" 
                                        :href="route('admin.roles.edit', $role)" 
                                        wire:navigate
                                        icon="pencil"
                                    >
                                        Edit
                                    </flux:button>
                                    @if(!in_array($role->name, ['admin', 'user']))
                                        <flux:button 
                                            size="sm" 
                                            variant="danger" 
                                            wire:click="deleteRole({{ $role->id }})"
                                            wire:confirm="Are you sure you want to delete this role?"
                                            icon="trash"
                                        >
                                            Delete
                                        </flux:button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <flux:icon.shield-check class="w-12 h-12 text-gray-400 mb-4" />
                                    <p class="text-gray-500 dark:text-gray-400 text-lg font-medium">No roles found</p>
                                    <p class="text-gray-400 dark:text-gray-500 text-sm">Create your first role to get started</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($roles->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $roles->links() }}
            </div>
        @endif
    </div>
</div>