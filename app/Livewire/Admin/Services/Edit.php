<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Component;

class Edit extends Component
{
    public Service $service;
    public $name = '';
    public $icon = '';
    public $description = '';
    public $icon_color = 'blue';
    public $is_active = true;
    public $order = 0;

    protected $rules = [
        'name' => 'required|string|max:255',
        'icon' => 'required|string|max:255',
        'description' => 'required|string',
        'icon_color' => 'required|string|in:blue,green,purple,orange,red,yellow',
        'is_active' => 'boolean',
        'order' => 'integer|min:0',
    ];

    public function mount(Service $service)
    {
        $this->service = $service;
        $this->name = $service->name;
        $this->icon = $service->icon;
        $this->description = $service->description;
        $this->icon_color = $service->icon_color;
        $this->is_active = $service->is_active;
        $this->order = $service->order;
    }

    public function save()
    {
        $this->validate();

        $this->service->update([
            'name' => $this->name,
            'icon' => $this->icon,
            'description' => $this->description,
            'icon_color' => $this->icon_color,
            'is_active' => $this->is_active,
            'order' => $this->order,
        ]);

        session()->flash('success', 'Servis berhasil diupdate.');
        
        return $this->redirect(route('admin.services.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.services.edit')
            ->layout('components.layouts.app', ['title' => 'Edit Servis']);
    }
}
