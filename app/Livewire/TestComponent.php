<?php

namespace App\Livewire;

use Livewire\Component;

class TestComponent extends Component
{
    public function testMethod()
    {
        \Log::info('TestComponent testMethod called');
        session()->flash('message', 'Test component works!');
        return 'test response';
    }

    public function render()
    {
        return view('livewire.test-component');
    }
}