<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deleteService($serviceId)
    {
        $service = Service::findOrFail($serviceId);
        $service->delete();
        
        session()->flash('success', 'Servis berhasil dihapus.');
    }

    public function toggleActive($serviceId)
    {
        $service = Service::findOrFail($serviceId);
        $service->is_active = !$service->is_active;
        $service->save();
        
        session()->flash('success', 'Status servis berhasil diubah.');
    }

    public function render()
    {
        $services = Service::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->ordered()
            ->paginate(10);

        return view('livewire.admin.services.index', [
            'services' => $services,
        ])->layout('components.layouts.app', ['title' => 'Manajemen Servis']);
    }
}
