<?php

namespace App\Livewire\Admin\Permissions;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class Edit extends Component
{
    public Permission $permission;
    public $name = '';
    public $display_name = '';
    public $description = '';
    public $group = '';
    public $guard_name = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'display_name' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'group' => 'nullable|string|max:255',
        'guard_name' => 'required|string|max:255',
    ];

    public function mount(Permission $permission)
    {
        $this->permission = $permission;
        $this->name = $permission->name;
        $this->display_name = $permission->display_name;
        $this->description = $permission->description;
        $this->group = $permission->group;
        $this->guard_name = $permission->guard_name;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $this->permission->id,
            'display_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'group' => 'nullable|string|max:255',
            'guard_name' => 'required|string|max:255',
        ]);

        $this->permission->update([
            'name' => $this->name,
            'display_name' => $this->display_name,
            'description' => $this->description,
            'group' => $this->group,
            'guard_name' => $this->guard_name,
        ]);

        session()->flash('success', 'Permission berhasil diupdate.');
        
        return $this->redirect(route('admin.permissions.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.permissions.edit')
            ->layout('components.layouts.app', ['title' => 'Edit Permission']);
    }
}