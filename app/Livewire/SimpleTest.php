<?php

namespace App\Http\Livewire;

use Livewire\Component;

class SimpleTest extends Component
{
    public $message = 'Hello from SimpleTest';
    public $count = 0;
    
    public function increment()
    {
        $this->count++;
    }
    
    public function render()
    {
        return view('livewire.simple-test');
    }
}