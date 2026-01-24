<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;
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

    public function deleteRole($roleId)
    {
        $role = Role::findOrFail($roleId);
        
        // Prevent deleting admin role if current user is admin
        if ($role->name === 'admin' && auth()->user()->hasRole('admin')) {
            session()->flash('error', 'Cannot delete admin role.');
            return;
        }

        // Check if role has users
        if ($role->users()->count() > 0) {
            session()->flash('error', 'Cannot delete role that has assigned users.');
            return;
        }

        $role->delete();
        session()->flash('success', 'Role deleted successfully.');
    }

    public function render()
    {
        $roles = Role::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->withCount('users')
            ->paginate(10);

        return view('livewire.admin.roles.index', [
            'roles' => $roles,
        ])->layout('components.layouts.app', ['title' => 'Role Management']);
    }
}