<?php

namespace App\Livewire\Admin\Permissions;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deletePermission($permissionId)
    {
        $permission = Permission::findOrFail($permissionId);
        
        // Check if permission is assigned to any roles
        if ($permission->roles()->count() > 0) {
            session()->flash('error', 'Cannot delete permission that is assigned to roles.');
            return;
        }

        $permission->delete();
        session()->flash('success', 'Permission deleted successfully.');
    }

    public function render()
    {
        $permissions = Permission::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->withCount('roles')
            ->paginate(10);

        return view('livewire.admin.permissions.index', [
            'permissions' => $permissions,
        ])->layout('components.layouts.app', ['title' => 'Permission Management']);
    }
}