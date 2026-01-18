{{-- resources/views/livewire/admin/verification-requests.blade.php --}}
<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:items-center md:justify-between mb-6">
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        Verification Requests
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Review and manage user verification requests
                    </p>
                </div>
                
                <div class="mt-4 flex md:mt-0 md:ml-4">
                    <!-- Status filter -->
                    <select wire:model.live="filterStatus" 
                            class="ml-3 inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <option value="pending">Pending</option>
                        <option value="verified">Verified</option>
                        <option value="rejected">Rejected</option>
                        <option value="">All</option>
                    </select>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                    <div class="w-full md:w-1/3">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input wire:model.live.debounce.300ms="search" 
                                   type="search" 
                                   class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                                   placeholder="Search by name, email, or ID number">
                        </div>
                    </div>
                    
                    <div class="text-sm text-gray-500">
                        Total: {{ $requests->total() }} request(s)
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session()->has('success'))
                <div class="mb-6 rounded-md bg-green-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session()->has('info'))
                <div class="mb-6 rounded-md bg-blue-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-blue-800">{{ session('info') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Requests Table -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                @if($requests->count())
                    <ul class="divide-y divide-gray-200">
                        @foreach($requests as $user)
                            <li class="px-6 py-4 hover:bg-gray-50" data-user-id="{{ $user->id }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <!-- User Avatar -->
                                        <div class="flex-shrink-0">
                                            @if($user->profile_photo_path)
                                                <img class="h-10 w-10 rounded-full" src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                    <span class="text-gray-500 font-medium">
                                                        {{ substr($user->name, 0, 1) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- User Info -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2 mb-1">
                                                <p class="text-sm font-medium text-gray-900 truncate">
                                                    {{ $user->name }}
                                                </p>
                                                <!-- Status Badge -->
                                                <span @class([
                                                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                                    'bg-yellow-100 text-yellow-800' => $user->verification_status === 'pending',
                                                    'bg-green-100 text-green-800' => $user->verification_status === 'verified',
                                                    'bg-red-100 text-red-800' => $user->verification_status === 'rejected',
                                                ])>
                                                    {{ ucfirst($user->verification_status) }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-500 truncate">
                                                {{ $user->email }}
                                            </p>
                                            @if($user->government_id_number)
                                                <p class="text-xs text-gray-400 mt-1">
                                                    ID: {{ $user->government_id_type }} - {{ $user->government_id_number }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Actions -->
                                    <div class="flex items-center space-x-3">
                                        @if($user->verification_status === 'pending')
                                            <!-- View Documents Button -->
                                            <button wire:click="$dispatch('open-view-modal', {userId: {{ $user->id }}})"
                                                    class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                <svg class="-ml-1 mr-2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                View Documents
                                            </button>
                                            
                                            <!-- Approve Button -->
                                            <button wire:click="approve({{ $user->id }})"
                                                    onclick="return confirm('Are you sure you want to approve this verification?')"
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Approve
                                            </button>
                                            
                                            <!-- Reject Button -->
                                            <button wire:click="reject({{ $user->id }})"
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Reject
                                            </button>
                                        @endif
                                        
                                        @if($user->verification_status === 'rejected')
                                            <p class="text-sm text-red-600">
                                                Reason: {{ $user->verification_rejection_reason }}
                                            </p>
                                        @endif
                                        
                                        @if($user->verified_at)
                                            <p class="text-sm text-gray-500">
                                                Verified: {{ $user->verified_at->format('M d, Y') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    
                    <!-- Pagination -->
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        {{ $requests->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No verification requests</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            @if($filterStatus)
                                No {{ $filterStatus }} verification requests found.
                            @else
                                No verification requests found.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- View Documents Modal -->
    <div x-data="{ show: false, userId: null, documents: {} }" 
         x-on:open-view-modal.window="show = true; userId = $event.detail.userId; fetchDocuments($event.detail.userId)"
         x-show="show"
         class="fixed z-10 inset-0 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="show" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 aria-hidden="true"></div>

            <!-- Modal panel -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full sm:p-6">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Verification Documents
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Review submitted documents
                            </p>
                        </div>
                        <button @click="show = false" type="button" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Documents Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- ID Front -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 mb-2">Government ID Front</h4>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 h-64 flex items-center justify-center">
                                <img x-bind:src="documents.id_front ? '/storage/' + documents.id_front : ''" 
                                     x-bind:alt="documents.id_front ? 'ID Front' : 'No image'"
                                     class="max-h-full max-w-full object-contain">
                            </div>
                            <p class="mt-2 text-sm text-gray-500" x-text="documents.id_type ? 'Type: ' + documents.id_type : ''"></p>
                        </div>
                        
                        <!-- ID Back -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 mb-2">Government ID Back</h4>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 h-64 flex items-center justify-center">
                                <img x-bind:src="documents.id_back ? '/storage/' + documents.id_back : ''" 
                                     x-bind:alt="documents.id_back ? 'ID Back' : 'No image'"
                                     class="max-h-full max-w-full object-contain">
                                <span x-show="!documents.id_back" class="text-gray-400">Not provided</span>
                            </div>
                        </div>
                        
                        <!-- Selfie with ID -->
                        <div class="md:col-span-2">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">Selfie with ID</h4>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 h-64 flex items-center justify-center">
                                <img x-bind:src="documents.selfie ? '/storage/' + documents.selfie : ''" 
                                     x-bind:alt="documents.selfie ? 'Selfie with ID' : 'No image'"
                                     class="max-h-full max-w-full object-contain">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="mt-8 flex justify-end space-x-3">
                        <button @click="show = false" type="button" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Close
                        </button>
                        <button x-show="userId" 
                                @click="approveVerification(userId)"
                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Approve Verification
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div x-data="{ show: false, userId: null, reason: '' }" 
         x-on:open-reject-modal.window="show = true; userId = $event.detail.userId"
         x-show="show"
         class="fixed z-10 inset-0 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="show" 
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div x-show="show"
                 class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                        Reject Verification
                    </h3>
                    
                    <div class="mb-6">
                        <label for="reject-reason" class="block text-sm font-medium text-gray-700 mb-2">
                            Reason for rejection
                        </label>
                        <textarea x-model="reason" 
                                  id="reject-reason" 
                                  rows="3" 
                                  class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                                  placeholder="Provide a reason for rejecting this verification..."></textarea>
                        <p class="mt-2 text-sm text-gray-500">
                            This reason will be shown to the user.
                        </p>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button @click="show = false" type="button" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </button>
                        <button @click="confirmRejection(userId, reason)" 
                                :disabled="!reason.trim()"
                                :class="!reason.trim() ? 'bg-gray-400 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700'"
                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Confirm Rejection
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js Functions -->
    @script
    <script>
        function fetchDocuments(userId) {
            // You might want to fetch documents via Livewire or AJAX
            // For now, we'll assume the data is already loaded
            console.log('Fetching documents for user:', userId);
        }
        
        function approveVerification(userId) {
            if (confirm('Are you sure you want to approve this verification?')) {
                $wire.approve(userId);
                document.querySelector('[x-data]').__x.$data.show = false;
            }
        }
        
        function confirmRejection(userId, reason) {
            if (!reason.trim()) return;
            
            if (confirm('Are you sure you want to reject this verification?')) {
                $wire.confirmReject(userId, reason);
                document.querySelectorAll('[x-data]')[1].__x.$data.show = false;
            }
        }
    </script>
    @endscript
</div>