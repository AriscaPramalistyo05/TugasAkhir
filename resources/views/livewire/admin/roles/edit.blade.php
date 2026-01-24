<div class="p-6">
    <div class="mb-6">
        <div class="flex items-center gap-2 mb-2">
            <flux:button 
                :href="route('admin.roles.index')" 
                wire:navigate 
                variant="ghost" 
                size="sm"
                icon="arrow-left"
            >
                Back to Roles
            </flux:button>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Role</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update role details and permissions</p>
    </div>

    <div class="max-w-2xl">
        <form wire:submit="save" class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Role Information</h2>
                
                <div>
                    <flux:field>
                        <flux:label>Role Name</flux:label>
                        <flux:input 
                            wire:model="name" 
                            placeholder="e.g., manager, editor, moderator" 
                            :disabled="in_array($role->name, ['admin', 'user'])"
                            required
                        />
                        <flux:error name="name" />
                        @if(in_array($role->name, ['admin', 'user']))
                            <flux:description>
                                This is a system role and cannot be renamed.
                            </flux:description>
                        @else
                            <flux:description>
                                Use lowercase letters and hyphens. Be descriptive and specific.
                            </flux:description>
                        @endif
                    </flux:field>
                </div>
            </div>

            @if($permissions->count() > 0)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Assign Permissions</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($permissions as $permission)
                            <flux:checkbox 
                                wire:model="selectedPermissions" 
                                value="{{ $permission->name }}"
                                :label="ucfirst(str_replace('-', ' ', $permission->name))"
                            />
                        @endforeach
                    </div>
                    <flux:error name="selectedPermissions" />
                    
                    <flux:description class="mt-4">
                        Select the permissions that users with this role should have.
                    </flux:description>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <div class="text-center py-8">
                        <flux:icon.key class="w-12 h-12 text-gray-400 mx-auto mb-4" />
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">No Permissions Available</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">
                            Create permissions first before assigning them to roles.
                        </p>
                        <flux:button 
                            :href="route('admin.permissions.create')" 
                            wire:navigate 
                            variant="outline"
                            size="sm"
                        >
                            Create Permission
                        </flux:button>
                    </div>
                </div>
            @endif

            <div class="flex justify-end gap-3">
                <flux:button 
                    :href="route('admin.roles.index')" 
                    wire:navigate 
                    variant="ghost"
                >
                    Cancel
                </flux:button>
                <flux:button type="submit" variant="primary" icon="check">
                    Update Role
                </flux:button>
            </div>
        </form>
    </div>
</div>