<div class="p-6">
    <div class="flex items-center mb-6">
        <flux:button 
            :href="route('admin.users.index')" 
            wire:navigate 
            variant="ghost" 
            icon="arrow-left"
            class="mr-4"
        >
            Back
        </flux:button>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create User</h1>
    </div>

    <div class="max-w-2xl">
        <form wire:submit="save" class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">User Information</h2>
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <flux:field>
                            <flux:label>Name</flux:label>
                            <flux:input wire:model="name" placeholder="Enter user name" />
                            <flux:error name="name" />
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Email</flux:label>
                            <flux:input type="email" wire:model="email" placeholder="Enter email address" />
                            <flux:error name="email" />
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Password</flux:label>
                            <flux:input type="password" wire:model="password" placeholder="Enter password" />
                            <flux:error name="password" />
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Confirm Password</flux:label>
                            <flux:input type="password" wire:model="password_confirmation" placeholder="Confirm password" />
                            <flux:error name="password_confirmation" />
                        </flux:field>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Roles</h2>
                
                <div class="space-y-3">
                    @foreach($roles as $role)
                        <flux:checkbox 
                            wire:model="selectedRoles" 
                            value="{{ $role->name }}"
                            :label="ucfirst($role->name)"
                        />
                    @endforeach
                </div>
                <flux:error name="selectedRoles" />
                
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    If no roles are selected, the user will be assigned the default 'user' role.
                </p>
            </div>

            <div class="flex justify-end gap-3">
                <flux:button 
                    :href="route('admin.users.index')" 
                    wire:navigate 
                    variant="ghost"
                >
                    Cancel
                </flux:button>
                <flux:button type="submit" variant="primary">
                    Create User
                </flux:button>
            </div>
        </form>
    </div>
</div>