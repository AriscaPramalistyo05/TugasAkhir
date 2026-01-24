<?php

namespace App\Livewire\Admin\Permissions;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class Create extends Component
{
    public $name = '';
    public $display_name = '';
    public $description = '';
    public $group = '';
    public $guard_name = 'web';

    protected $rules = [
        'name' => 'required|string|max:255|unique:permissions,name',
        'display_name' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'group' => 'nullable|string|max:255',
        'guard_name' => 'required|string|max:255',
    ];

    public function save()
    {
        $this->validate();

        Permission::create([
            'name' => $this->name,
            'display_name' => $this->display_name,
            'description' => $this->description,
            'group' => $this->group,
            'guard_name' => $this->guard_name,
        ]);

        session()->flash('success', 'Permission berhasil dibuat.');
        
        return $this->redirect(route('admin.permissions.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.permissions.create')
            ->layout('components.layouts.app', ['title' => 'Tambah Permission']);
    }
}