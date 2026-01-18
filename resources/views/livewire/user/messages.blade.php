<div class="py-15">
    <div class="w-full">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Messages</h2>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Sidebar: Users/Conversations List -->
                    <div class="lg:col-span-1 border-r border-gray-200 pr-6">
                        <div class="mb-4">
                            <input 
                                type="text" 
                                placeholder="Search users..." 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                wire:model.live.debounce.300ms="search"
                            />
                        </div>
                        
                        <div class="space-y-2" id="users-list">
                            @foreach($users as $user)
                                @php
                                    // Get user's initials for fallback
                                    $initials = strtoupper(substr($user->name, 0, 1));
                                    if (str_contains($user->name, ' ')) {
                                        $initials .= strtoupper(substr(strstr($user->name, ' '), 1, 1));
                                    }
                                    
                                    // Get profile picture
                                    $profilePicture = null;
                                    
                                    // Check direct attribute first
                                    if (!empty($user->profile_picture)) {
                                        $profilePicture = $user->profile_picture;
                                    }
                                    
                                    // Check profile_picture_url
                                    if (!$profilePicture && !empty($user->profile_picture_url)) {
                                        $profilePicture = $user->profile_picture_url;
                                    }
                                    
                                    // Convert to full URL if it's a relative path
                                    if ($profilePicture) {
                                        if (str_starts_with($profilePicture, 'http://localhost:8000/storage/')) {
                                            // Already a full URL
                                        } elseif (!str_starts_with($profilePicture, 'http') && !str_starts_with($profilePicture, '/')) {
                                            $profilePicture = asset('storage/' . $profilePicture);
                                        } elseif (str_starts_with($profilePicture, '/storage/')) {
                                            $profilePicture = url($profilePicture);
                                        }
                                    }
                                @endphp
                                
                                <div 
                                    wire:click="selectUser({{ $user->id }})"
                                    class="flex items-center p-3 rounded-lg cursor-pointer hover:bg-gray-50 {{ $selectedUserId == $user->id ? 'bg-green-50 border-l-4 border-green-500' : '' }}"
                                >
                                    <!-- User Profile Picture -->
                                    <div class="relative flex-shrink-0">
                                        @if($profilePicture)
                                            <img 
                                                src="{{ $profilePicture }}" 
                                                alt="{{ $user->name }}"
                                                class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm user-profile-img"
                                                onerror="handleImageError(this);"
                                            >
                                        @endif
                                        
                                        <!-- Fallback Avatar -->
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center shadow-sm user-avatar-fallback"
                                             style="{{ $profilePicture ? 'display: none;' : 'display: flex;' }}">
                                            <span class="text-white font-semibold text-sm">
                                                {{ $initials }}
                                            </span>
                                        </div>
                                        
                                        <!-- Online Status Indicator -->
                                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                                    </div>
                                    
                                    <div class="flex-1 ml-3">
                                        <h4 class="font-semibold text-gray-800">{{ $user->name }}</h4>
                                        
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Right Side: Chat Area -->
                    <div class="lg:col-span-2">
                        @if($selectedUser)
                            <!-- Chat Header -->
                            @php
                                // Get selected user's initials
                                $selectedInitials = strtoupper(substr($selectedUser->name, 0, 1));
                                if (str_contains($selectedUser->name, ' ')) {
                                    $selectedInitials .= strtoupper(substr(strstr($selectedUser->name, ' '), 1, 1));
                                }
                                
                                // Try to get profile picture from the selected user
                                $selectedProfilePicture = null;
                                
                                if (!empty($selectedUser->profile_picture)) {
                                    $selectedProfilePicture = $selectedUser->profile_picture;
                                }
                                
                                if (!$selectedProfilePicture && !empty($selectedUser->profile_picture_url)) {
                                    $selectedProfilePicture = $selectedUser->profile_picture_url;
                                }
                                
                                if ($selectedProfilePicture) {
                                    if (str_starts_with($selectedProfilePicture, 'http://localhost:8000/storage/')) {
                                        // Already a full URL
                                    } elseif (!str_starts_with($selectedProfilePicture, 'http') && !str_starts_with($selectedProfilePicture, '/')) {
                                        $selectedProfilePicture = asset('storage/' . $selectedProfilePicture);
                                    } elseif (str_starts_with($selectedProfilePicture, '/storage/')) {
                                        $selectedProfilePicture = url($selectedProfilePicture);
                                    }
                                }
                            @endphp
                            
                            <div class="border-b border-gray-200 pb-4 mb-4">
                                <div class="flex items-center">
                                    <!-- Selected User Profile Picture -->
                                    <div class="relative flex-shrink-0">
                                        @if($selectedProfilePicture)
                                            <img 
                                                src="{{ $selectedProfilePicture }}" 
                                                alt="{{ $selectedUser->name }}"
                                                class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-md selected-user-profile-img"
                                                onerror="handleImageError(this);"
                                            >
                                        @endif
                                        
                                        <!-- Fallback Avatar -->
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center shadow-md"
                                             style="{{ $selectedProfilePicture ? 'display: none;' : 'display: flex;' }}">
                                            <span class="text-white font-bold text-lg">
                                                {{ $selectedInitials }}
                                            </span>
                                        </div>
                                        
                                        <!-- Online Status Indicator -->
                                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                                    </div>
                                    
                                    <div class="ml-4">
                                        <h3 class="text-xl font-bold text-gray-800">{{ $selectedUser->name }}</h3>
                                       
                                    </div>
                                </div>
                            </div>

                            <!-- Messages Container -->
                            <div class="h-[400px] overflow-y-auto mb-4 space-y-4 p-2" id="messages-container">
                                @foreach($messages as $message)
                                    <div class="{{ $message->sender_id == auth()->id() ? 'text-right' : 'text-left' }}">
                                        <div class="flex items-end {{ $message->sender_id == auth()->id() ? 'flex-row-reverse' : '' }}">
                                            <!-- Message Sender Avatar -->
                                            @if($message->sender_id != auth()->id())
                                                @php
                                                    $sender = $message->sender;
                                                    $senderInitials = strtoupper(substr($sender->name, 0, 1));
                                                    if (str_contains($sender->name, ' ')) {
                                                        $senderInitials .= strtoupper(substr(strstr($sender->name, ' '), 1, 1));
                                                    }
                                                    
                                                    // Try to get sender's profile picture
                                                    $senderPicture = null;
                                                    if (!empty($sender->profile_picture)) {
                                                        $senderPicture = $sender->profile_picture;
                                                    } elseif (!empty($sender->profile_picture_url)) {
                                                        $senderPicture = $sender->profile_picture_url;
                                                    }
                                                    
                                                    if ($senderPicture) {
                                                        if (!str_starts_with($senderPicture, 'http') && !str_starts_with($senderPicture, '/')) {
                                                            $senderPicture = asset('storage/' . $senderPicture);
                                                        } elseif (str_starts_with($senderPicture, '/storage/')) {
                                                            $senderPicture = url($senderPicture);
                                                        }
                                                    }
                                                @endphp
                                                
                                                <div class="flex-shrink-0 mr-2 mb-1">
                                                    @if($senderPicture)
                                                        <img 
                                                            src="{{ $senderPicture }}" 
                                                            alt="{{ $sender->name }}"
                                                            class="w-8 h-8 rounded-full object-cover border border-white"
                                                            onerror="handleImageError(this)"
                                                        >
                                                    @endif
                                                    
                                                    <!-- Fallback Avatar -->
                                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center"
                                                         style="{{ $senderPicture ? 'display: none;' : 'display: flex;' }}">
                                                        <span class="text-white font-bold text-xs">
                                                            {{ $senderInitials }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <!-- Message Bubble -->
                                            <div class="inline-block max-w-[70%]">
                                                <div class="{{ $message->sender_id == auth()->id() ? 'bg-green-100 text-gray-800' : 'bg-gray-100 text-gray-800' }} rounded-lg p-3">
                                                    <p>{{ $message->message }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ $message->created_at->format('h:i A') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Message Input -->
                            <div class="border-t border-gray-200 pt-4">
                                <form wire:submit.prevent="sendMessage" class="flex space-x-2">
                                    <input 
                                        type="text" 
                                        wire:model="message"
                                        placeholder="Type your message..." 
                                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                        autocomplete="off"
                                    />
                                    <button 
                                        type="submit"
                                        class="px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors"
                                    >
                                        Send
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- Empty State -->
                            <div class="h-full flex flex-col items-center justify-center text-center p-8">
                                <div class="w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center mb-6">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">Select a user to start chatting</h3>
                                <p class="text-gray-500">Choose someone from the list to begin your conversation</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    // Image error handler
    function handleImageError(imgElement) {
        imgElement.style.display = 'none';
        
        // Find and show fallback
        const parent = imgElement.parentElement;
        if (parent) {
            const fallback = parent.querySelector('.user-avatar-fallback, div:not(img)');
            if (fallback) {
                fallback.style.display = 'flex';
            }
        }
    }
</script>
@endscript