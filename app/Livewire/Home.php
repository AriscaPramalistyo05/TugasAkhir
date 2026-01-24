<?php

namespace App\Livewire;

use App\Models\Service;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        $services = Service::active()->ordered()->get();
        
        return view('home', [
            'services' => $services
        ]);
    }
}
