<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class HRDashboard extends Component
{
    public $activeTab = 'analytics';

    public function mount($tab = 'analytics')
    {
        if (!Auth::user()->isHR()) {
            abort(403, 'Access denied. HR role required.');
        }
        
        $this->activeTab = $tab;
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.h-r-dashboard');
    }
}