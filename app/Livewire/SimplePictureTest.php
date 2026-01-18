<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class SimplePictureTest extends Component
{
    use WithFileUploads;
    
    public $photo;
    public $message = '';

    public function mount()
    {
        $this->message = 'Component loaded. User: ' . Auth::user()->name;
    }

    public function updatedPhoto()
    {
        $this->validate([
            'photo' => 'required|image|max:2048',
        ]);
        
        $this->message = 'Photo selected: ' . $this->photo->getClientOriginalName();
    }

    public function render()
    {
        return view('livewire.simple-picture-test');
    }
}