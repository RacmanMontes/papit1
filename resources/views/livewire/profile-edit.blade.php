<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-6">Personal Information</h3>
    
    <form wire:submit.prevent="save">
        <div class="space-y-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                <input type="text" 
                       id="name"
                       wire:model.defer="name"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-500 @enderror">
                @error('name') <span class="text-sm text-red-600 mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Email (Read-only) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" 
                       value="{{ $user->email }}" 
                       disabled
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-500">
                <p class="mt-1 text-sm text-gray-500">Contact support to change your email</p>
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                <input type="tel" 
                       id="phone"
                       wire:model.defer="phone"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
            </div>

            <!-- Location -->
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                <input type="text" 
                       id="location"
                       wire:model.defer="location"
                       placeholder="City, Country"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                <textarea id="bio"
                          wire:model.defer="bio"
                          rows="4"
                          placeholder="Tell us about yourself..."
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"></textarea>
            </div>

            <!-- Skills -->
            <div>
                <label for="skills" class="block text-sm font-medium text-gray-700 mb-2">Skills</label>
                <textarea id="skills"
                          wire:model.defer="skills"
                          rows="3"
                          placeholder="Enter skills separated by commas (e.g., PHP, Laravel, JavaScript)"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"></textarea>
                <p class="mt-1 text-sm text-gray-500">Separate skills with commas</p>
            </div>

            <!-- Experience -->
            <div>
                <label for="experience" class="block text-sm font-medium text-gray-700 mb-2">Experience</label>
                <textarea id="experience"
                          wire:model.defer="experience"
                          rows="4"
                          placeholder="Describe your work experience..."
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"></textarea>
            </div>

            <!-- Messages -->
            @if(session()->has('message'))
                <div class="p-3 bg-green-100 text-green-800 rounded-lg">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('message') }}
                </div>
            @endif

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
                <a href="{{ route('profile') }}" 
                   class="ml-4 px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>