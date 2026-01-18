<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class VerificationRequest extends Component
{
    use WithFileUploads;
    
    public $government_id_type = '';
    public $government_id_number = '';
    public $government_id_front;
    public $government_id_back;
    public $selfie_with_id;
    
    public $verification_type = 'basic'; // basic, advanced, premium
    
    protected $rules = [
        'government_id_type' => 'required|in:passport,driver_license,national_id',
        'government_id_number' => 'required|string|max:50',
        'government_id_front' => 'required|image|max:2048',
        'government_id_back' => 'nullable|image|max:2048',
        'selfie_with_id' => 'required|image|max:2048',
        'verification_type' => 'required|in:basic,advanced,premium',
    ];
    
    public function mount()
    {
        $this->government_id_type = 'national_id';
    }
    
    public function submitVerification()
    {
        $this->validate();
        
        $user = Auth::user();
        
        // Store uploaded files
        $idFrontPath = $this->government_id_front->store('verification/ids', 'public');
        $idBackPath = $this->government_id_back ? $this->government_id_back->store('verification/ids', 'public') : null;
        $selfiePath = $this->selfie_with_id->store('verification/selfies', 'public');
        
        // Update user with verification data
        $user->update([
            'verification_status' => 'pending',
            'verification_type' => $this->verification_type,
            'government_id_type' => $this->government_id_type,
            'government_id_number' => $this->government_id_number,
            'government_id_front' => $idFrontPath,
            'government_id_back' => $idBackPath,
            'selfie_with_id' => $selfiePath,
            'verification_documents' => [
                'id_front' => $idFrontPath,
                'id_back' => $idBackPath,
                'selfie' => $selfiePath,
            ],
        ]);
        
        // You might want to send notification to admin here
        // Notification::send($admins, new NewVerificationRequest($user));
        
        session()->flash('success', 'Verification request submitted successfully! We will review your documents within 24-48 hours.');
        
        return redirect()->route('verification.status');
    }
    
    public function render()
    {
        return view('livewire.user.verification-request')->layout('layouts.app');
    }
}