<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class AvailabilityScheduler extends Component
{
    public $availability = [];

    public $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    public function mount()
    {
        $user = Auth::user();
        $this->availability = $user->availability ? json_decode($user->availability, true) : [];
    }

    public function toggleAvailability($day, $slot)
    {
        if (!isset($this->availability[$day])) {
            $this->availability[$day] = [];
        }

        if (in_array($slot, $this->availability[$day])) {
            $this->availability[$day] = array_diff($this->availability[$day], [$slot]);
        } else {
            $this->availability[$day][] = $slot;
        }
    }

    public function save()
    {
        $user = Auth::user();
        $user->availability = json_encode($this->availability);
        $user->save();

        session()->flash('message', 'Availability updated successfully!');
    }

    public function render()
    {
        $slots = ['Morning', 'Afternoon', 'Evening'];
        return view('livewire.user.availability-scheduler', compact('slots'))->layout('layouts.app');
    }
}
