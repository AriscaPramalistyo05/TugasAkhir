<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class Create extends Component
{
    public $name = '';
    public $selectedPermissions = [];

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['exists:permissions,name'],
        ];
    }

    public function save()
    {
        $this->validate();

        $role = Role::create([
            'name' => $this->name,
            'guard_name' => 'web',
        ]);

        if (!empty($this->selectedPermissions)) {
            $role->givePermissionTo($this->selectedPermissions);
        }

        session()->flash('success', 'Role created successfully.');
        
        return redirect()->route('admin.roles.index');
    }

    public function render()
    {
        $permissions = Permission::all();

        return view('livewire.admin.roles.create', [
            'permissions' => $permissions,
        ])->layout('components.layouts.app', ['title' => 'Create Role']);
    }
}