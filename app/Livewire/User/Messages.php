<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\User;
use App\Models\Message;
use App\Models\Conversation;
use App\Events\NewMessage;
use Illuminate\Support\Facades\Auth;

class Messages extends Component
{
    public $selectedUserId = null;
    public $selectedUser = null;
    public $message = '';
    public $users = [];
    public $conversations = [];
    public $messages = []; // Keep original name
    public $search = '';

    // ADD THIS METHOD to prevent conflict with validation
    public function messages()
    {
        return [
            'selectedUserId.required' => 'Please select a user to message.',
            'selectedUserId.exists' => 'The selected user does not exist.',
            'message.required' => 'Message is required.',
            'message.string' => 'Message must be text.',
            'message.max' => 'Message must not exceed 1000 characters.',
        ];
    }

    public function mount()
    {
        $this->loadConversations();
    }

    public function loadConversations()
    {
        $this->users = User::where('id', '!=', Auth::id())
            ->orderBy('name')
            ->get();

        $this->conversations = Conversation::where(function($query) {
                $query->where('user1_id', Auth::id())
                      ->orWhere('user2_id', Auth::id());
            })
            ->with(['user1', 'user2', 'messages' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            }])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function selectUser($userId)
    {
        $this->selectedUserId = $userId;
        $this->selectedUser = User::find($userId);
        $this->loadMessages();
        $this->resetValidation();
    }

    public function loadMessages()
    {
        if ($this->selectedUserId) {
            $this->messages = Message::where(function($query) {
                    $query->where('sender_id', Auth::id())
                          ->where('receiver_id', $this->selectedUserId);
                })
                ->orWhere(function($query) {
                    $query->where('sender_id', $this->selectedUserId)
                          ->where('receiver_id', Auth::id());
                })
                ->with('sender')
                ->orderBy('created_at', 'asc')
                ->get();
        }
    }

    public function sendMessage()
    {
        $this->validate([
            'selectedUserId' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
        ]);

        // Find or create conversation
        $conversation = Conversation::where(function($query) {
                $query->where('user1_id', Auth::id())
                      ->where('user2_id', $this->selectedUserId);
            })
            ->orWhere(function($query) {
                $query->where('user1_id', $this->selectedUserId)
                      ->where('user2_id', Auth::id());
            })
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user1_id' => Auth::id(),
                'user2_id' => $this->selectedUserId,
            ]);
        }

        // Create message
        $newMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $this->selectedUserId,
            'message' => $this->message,
        ]);

        // Update conversation timestamp
        $conversation->touch();

        // Broadcast event for real-time
        broadcast(new NewMessage($newMessage))->toOthers();

        // Clear input and reload messages
        $this->message = '';
        $this->loadMessages();
        $this->loadConversations();
    }

    public function render()
    {
        return view('livewire.user.messages')->layout('layouts.app');
    }
}