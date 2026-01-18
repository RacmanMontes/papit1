<div>
    <!-- Success Message -->
    @if (session()->has('profile-picture-success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">
                        {{ session('profile-picture-success') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Error Message -->
    @if(isset($uploadError) && !empty($uploadError))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">
                        {{ $uploadError }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-6">
        <!-- Profile Picture Display -->
        <div class="relative" id="profile-picture-container">
            @if($profilePictureUrl)
                <img src="{{ $profilePictureUrl }}" 
                     alt="Profile Picture" 
                     class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg"
                     id="profile-picture-img"
                     onerror="showImageError(this)">
                
                <!-- Hidden fallback -->
                <div id="profile-picture-fallback" 
                     class="w-32 h-32 rounded-full bg-gray-200 flex items-center justify-center border-4 border-white shadow-lg"
                     style="display: none;">
                    <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            @else
                <div class="w-32 h-32 rounded-full bg-gray-200 flex items-center justify-center border-4 border-white shadow-lg">
                    <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            @endif
            
            <!-- Loading Overlay -->
            @if(isset($isUploading) && $isUploading)
                <div class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center">
                    <svg class="animate-spin h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
            @endif
        </div>

        <!-- Upload Controls -->
        <div class="flex-1 space-y-4">
            @if(!$photo)
                <div class="space-y-2">
                    <label for="photo-upload" class="cursor-pointer inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                        {{ auth()->user()->hasCustomProfilePicture() ? 'Change Photo' : 'Upload Photo' }}
                    </label>
                    <input 
                        id="photo-upload" 
                        type="file" 
                        class="hidden"
                        wire:model="photo"
                        accept="image/*"
                    >
                    
                    @if(auth()->user()->hasCustomProfilePicture())
                        <button 
                            type="button"
                            wire:click="removeProfilePicture"
                            wire:loading.attr="disabled"
                            class="ml-2 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:border-red-900 focus:ring focus:ring-red-300 disabled:opacity-25 transition"
                        >
                            Remove Photo
                        </button>
                    @endif
                </div>
            @endif

            @if($photo)
                <div class="space-y-4">
                    <!-- Preview -->
                    <div>
                        <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                        <div class="flex items-center space-x-4">
                            <img src="{{ $tempPreview }}" 
                                 alt="Preview" 
                                 class="w-24 h-24 rounded-full object-cover border-2 border-gray-300">
                            <div class="text-sm text-gray-600">
                                <p>File: {{ $photo->getClientOriginalName() }}</p>
                                <p>Size: {{ round($photo->getSize() / 1024, 1) }} KB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Validation Error -->
                    @error('photo')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <!-- Action Buttons -->
                    <div class="flex space-x-2">
                        <button 
                            type="button"
                            wire:click="save"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:border-green-900 focus:ring focus:ring-green-300 disabled:opacity-25 transition"
                        >
                            <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ $isUploading ? 'Uploading...' : 'Save Photo' }}
                        </button>
                        
                        <button 
                            type="button"
                            wire:click="cancelUpload"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-800 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            @endif

            <!-- Instructions -->
            <div class="text-xs text-gray-500 space-y-1">
                <p>• Supported formats: JPG, PNG, GIF</p>
                <p>• Maximum file size: 5MB</p>
                <p>• Images are stored as-is (no resizing)</p>
                @if(auth()->user()->hasCustomProfilePicture())
                    <p class="text-blue-600">• Your custom photo is currently active</p>
                @else
                    <p class="text-gray-600">• Currently using default avatar</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function showImageError(imgElement) {
    // Show fallback
    const fallback = document.getElementById('profile-picture-fallback');
    if (fallback) {
        imgElement.style.display = 'none';
        fallback.style.display = 'flex';
    }
}
</script>