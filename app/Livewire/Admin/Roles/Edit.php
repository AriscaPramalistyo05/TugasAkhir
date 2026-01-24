<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class Edit extends Component
{
    public Role $role;
    public $name = '';
    public $selectedPermissions = [];

    public function mount(Role $role)
    {
        $this->role = $role;
        $this->name = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
    }

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $this->role->id],
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['exists:permissions,name'],
        ];
    }

    public function save()
    {
        $this->validate();

        $this->role->update([
            'name' => $this->name,
        ]);

        // Sync permissions
        $this->role->syncPermissions($this->selectedPermissions);

        session()->flash('success', 'Role updated successfully.');
        
        return redirect()->route('admin.roles.index');
    }

    public function render()
    {
        $permissions = Permission::all();

        return view('livewire.admin.roles.edit', [
            'permissions' => $permissions,
        ])->layout('components.layouts.app', ['title' => 'Edit Role']);
    }
}