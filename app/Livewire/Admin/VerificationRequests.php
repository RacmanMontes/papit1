<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;

class VerificationRequests extends Component
{
    use WithPagination;
    
    public $search = '';
    public $filterStatus = 'pending';
    
    public function approve($userId)
    {
        $user = User::findOrFail($userId);
        $user->markAsVerified();
        
        // Send notification to user
        // $user->notify(new VerificationApproved());
        
        session()->flash('success', 'User verification approved!');
    }
    
    public function reject($userId)
    {
        $this->dispatch('open-reject-modal', userId: $userId);
    }
    
    public function confirmReject($userId, $reason)
    {
        $user = User::findOrFail($userId);
        $user->markAsRejected($reason);
        
        // Send notification to user
        // $user->notify(new VerificationRejected($reason));
        
        session()->flash('info', 'User verification rejected.');
    }
    
    public function render()
    {
        $requests = User::when($this->filterStatus, function($query) {
                return $query->where('verification_status', $this->filterStatus);
            })
            ->when($this->search, function($query) {
                return $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('government_id_number', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('livewire.admin.verification-requests', [
            'requests' => $requests,
        ])->layout('layouts.app');
    }
}