{{-- resources/views/livewire/user/verification-request.blade.php --}}
<div>
    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-3xl font-bold text-gray-900 mb-3">Account Verification</h1>
                <p class="text-lg text-gray-600">Complete your verification to unlock all features</p>
            </div>

            <!-- Progress Steps -->
            <div class="mb-10">
                <div class="flex items-center justify-center">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center">
                            <span class="text-white font-semibold">1</span>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-gray-900">Submit Documents</h3>
                        </div>
                    </div>
                    <div class="hidden sm:block mx-6 w-16 border-t-2 border-gray-300"></div>
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-600 font-semibold">2</span>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-gray-500">Under Review</h3>
                        </div>
                    </div>
                    <div class="hidden sm:block mx-6 w-16 border-t-2 border-gray-300"></div>
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-600 font-semibold">3</span>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-gray-500">Verified</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Verification Form -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <!-- Form Header -->
                <div class="px-6 py-4 bg-blue-50 border-b border-blue-100">
                    <h2 class="text-xl font-semibold text-blue-900">Submit Verification Documents</h2>
                    <p class="text-blue-700 mt-1">Please upload clear images of your documents</p>
                </div>

                <!-- Flash Messages -->
                @if (session()->has('error'))
                    <div class="m-6 rounded-md bg-red-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Form Content -->
                <form wire:submit.prevent="submitVerification" class="px-6 py-8">
                    <!-- ID Type Selection -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Government Issued ID Type
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="relative border rounded-lg p-4 cursor-pointer hover:bg-gray-50 has-[:checked]:border-blue-500 has-[:checked]:ring-2 has-[:checked]:ring-blue-500">
                                <input type="radio" wire:model="government_id_type" value="national_id" class="sr-only">
                                <div class="text-center">
                                    <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-blue-100 mb-2">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                        </svg>
                                    </div>
                                    <span class="block text-sm font-medium text-gray-900">National ID</span>
                                    <span class="block text-xs text-gray-500 mt-1">Philippines National ID</span>
                                </div>
                            </label>
                            
                            <label class="relative border rounded-lg p-4 cursor-pointer hover:bg-gray-50 has-[:checked]:border-blue-500 has-[:checked]:ring-2 has-[:checked]:ring-blue-500">
                                <input type="radio" wire:model="government_id_type" value="passport" class="sr-only">
                                <div class="text-center">
                                    <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-blue-100 mb-2">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                    </div>
                                    <span class="block text-sm font-medium text-gray-900">Passport</span>
                                    <span class="block text-xs text-gray-500 mt-1">International Passport</span>
                                </div>
                            </label>
                            
                            <label class="relative border rounded-lg p-4 cursor-pointer hover:bg-gray-50 has-[:checked]:border-blue-500 has-[:checked]:ring-2 has-[:checked]:ring-blue-500">
                                <input type="radio" wire:model="government_id_type" value="driver_license" class="sr-only">
                                <div class="text-center">
                                    <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-blue-100 mb-2">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <span class="block text-sm font-medium text-gray-900">Driver's License</span>
                                    <span class="block text-xs text-gray-500 mt-1">Philippines Driver's License</span>
                                </div>
                            </label>
                        </div>
                        @error('government_id_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ID Number -->
                    <div class="mb-8">
                        <label for="government_id_number" class="block text-sm font-medium text-gray-700 mb-2">
                            Government ID Number
                        </label>
                        <input type="text" 
                               wire:model="government_id_number" 
                               id="government_id_number"
                               class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md p-3"
                               placeholder="Enter your ID number">
                        @error('government_id_number')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Verification Type -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Verification Type
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="relative border rounded-lg p-4 cursor-pointer hover:bg-gray-50 has-[:checked]:border-blue-500 has-[:checked]:ring-2 has-[:checked]:ring-blue-500">
                                <input type="radio" wire:model="verification_type" value="basic" class="sr-only">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-blue-600 mb-1">Basic</div>
                                    <span class="block text-sm text-gray-500">ID Verification Only</span>
                                    <span class="block text-xs text-gray-400 mt-2">Free</span>
                                </div>
                            </label>
                            
                            <label class="relative border rounded-lg p-4 cursor-pointer hover:bg-gray-50 has-[:checked]:border-blue-500 has-[:checked]:ring-2 has-[:checked]:ring-blue-500">
                                <input type="radio" wire:model="verification_type" value="advanced" class="sr-only">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-blue-600 mb-1">Advanced</div>
                                    <span class="block text-sm text-gray-500">ID + Address</span>
                                    <span class="block text-xs text-gray-400 mt-2">₱99/month</span>
                                </div>
                            </label>
                            
                            <label class="relative border rounded-lg p-4 cursor-pointer hover:bg-gray-50 has-[:checked]:border-blue-500 has-[:checked]:ring-2 has-[:checked]:ring-blue-500">
                                <input type="radio" wire:model="verification_type" value="premium" class="sr-only">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-blue-600 mb-1">Premium</div>
                                    <span class="block text-sm text-gray-500">ID + Address + Video</span>
                                    <span class="block text-xs text-gray-400 mt-2">₱199/month</span>
                                </div>
                            </label>
                        </div>
                        @error('verification_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Document Upload Section -->
                    <div class="space-y-8">
                        <!-- ID Front -->
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <label class="block text-sm font-medium text-gray-700">
                                    Government ID Front Photo
                                </label>
                                <span class="text-xs text-gray-500">Max 2MB, JPG/PNG</span>
                            </div>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-blue-400 transition-colors">
                                <div class="space-y-1 text-center">
                                    @if($government_id_front)
                                        <div class="relative">
                                            <img src="{{ $government_id_front->temporaryUrl() }}" 
                                                 alt="ID Front Preview" 
                                                 class="mx-auto h-32 object-contain">
                                            <button type="button" 
                                                    wire:click="$set('government_id_front', null)"
                                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-500">{{ $government_id_front->getClientOriginalName() }}</p>
                                    @else
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="government_id_front" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                <span>Upload a file</span>
                                                <input id="government_id_front" 
                                                       type="file" 
                                                       wire:model="government_id_front" 
                                                       class="sr-only"
                                                       accept="image/*">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                                    @endif
                                </div>
                            </div>
                            @error('government_id_front')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500">Clear photo of the front side of your ID</p>
                        </div>

                        <!-- ID Back -->
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <label class="block text-sm font-medium text-gray-700">
                                    Government ID Back Photo (Optional)
                                </label>
                                <span class="text-xs text-gray-500">Max 2MB, JPG/PNG</span>
                            </div>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-blue-400 transition-colors">
                                <div class="space-y-1 text-center">
                                    @if($government_id_back)
                                        <div class="relative">
                                            <img src="{{ $government_id_back->temporaryUrl() }}" 
                                                 alt="ID Back Preview" 
                                                 class="mx-auto h-32 object-contain">
                                            <button type="button" 
                                                    wire:click="$set('government_id_back', null)"
                                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-500">{{ $government_id_back->getClientOriginalName() }}</p>
                                    @else
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="government_id_back" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                <span>Upload a file</span>
                                                <input id="government_id_back" 
                                                       type="file" 
                                                       wire:model="government_id_back" 
                                                       class="sr-only"
                                                       accept="image/*">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                                    @endif
                                </div>
                            </div>
                            @error('government_id_back')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500">Photo of the back side of your ID (if applicable)</p>
                        </div>

                        <!-- Selfie with ID -->
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <label class="block text-sm font-medium text-gray-700">
                                    Selfie with ID
                                </label>
                                <span class="text-xs text-gray-500">Max 2MB, JPG/PNG</span>
                            </div>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-blue-400 transition-colors">
                                <div class="space-y-1 text-center">
                                    @if($selfie_with_id)
                                        <div class="relative">
                                            <img src="{{ $selfie_with_id->temporaryUrl() }}" 
                                                 alt="Selfie Preview" 
                                                 class="mx-auto h-32 object-contain">
                                            <button type="button" 
                                                    wire:click="$set('selfie_with_id', null)"
                                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-500">{{ $selfie_with_id->getClientOriginalName() }}</p>
                                    @else
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="selfie_with_id" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                <span>Upload a file</span>
                                                <input id="selfie_with_id" 
                                                       type="file" 
                                                       wire:model="selfie_with_id" 
                                                       class="sr-only"
                                                       accept="image/*">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                                    @endif
                                </div>
                            </div>
                            @error('selfie_with_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500">Take a selfie holding your ID next to your face</p>
                        </div>
                    </div>

                    <!-- Requirements Checklist -->
                    <div class="mt-10 bg-blue-50 rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-medium text-blue-900 mb-4">📋 Requirements Checklist</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-sm text-blue-800">All documents must be clear and readable</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-sm text-blue-800">ID must not be expired</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-sm text-blue-800">Selfie must clearly show your face and the ID</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-sm text-blue-800">All information must match your account details</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Privacy Notice -->
                    <div class="mb-8 bg-gray-50 rounded-lg p-6">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">🔒 Privacy & Security</h3>
                        <div class="text-sm text-gray-600 space-y-2">
                            <p>• Your documents are encrypted and stored securely</p>
                            <p>• We only use your information for verification purposes</p>
                            <p>• Your data is never shared with third parties without consent</p>
                            <p>• Verification typically takes 24-48 hours</p>
                        </div>
                        <div class="mt-4 flex items-start">
                            <input id="privacy-agreement" 
                                   type="checkbox" 
                                   required
                                   class="h-4 w-4 text-blue-600 border-gray-300 rounded mt-0.5">
                            <label for="privacy-agreement" class="ml-2 text-sm text-gray-700">
                                I agree to the <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>. I confirm that all information provided is accurate and belongs to me.
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end space-x-4">
                        <a href="{{ url()->previous() }}" 
                           class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" 
                                wire:loading.attr="disabled"
                                class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove wire:target="submitVerification">
                                Submit Verification Request
                            </span>
                            <span wire:loading wire:target="submitVerification">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Processing...
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sample Images -->
            <div class="mt-12 bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">📸 Sample Images (For Reference)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="border rounded-lg p-3 mb-2">
                            <div class="bg-gray-100 h-32 flex items-center justify-center rounded">
                                <svg class="h-12 w-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-900">ID Front</p>
                        <p class="text-xs text-gray-500">Clear, well-lit photo</p>
                    </div>
                    <div class="text-center">
                        <div class="border rounded-lg p-3 mb-2">
                            <div class="bg-gray-100 h-32 flex items-center justify-center rounded">
                                <svg class="h-12 w-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-900">ID Back</p>
                        <p class="text-xs text-gray-500">If applicable</p>
                    </div>
                    <div class="text-center">
                        <div class="border rounded-lg p-3 mb-2">
                            <div class="bg-gray-100 h-32 flex items-center justify-center rounded">
                                <svg class="h-12 w-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Selfie with ID</p>
                        <p class="text-xs text-gray-500">Face + ID clearly visible</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @script
    <script>
        // Auto-crop file name if too long
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                const fileName = this.files[0]?.name;
                if (fileName && fileName.length > 20) {
                    // The Livewire file preview will show the full name
                    // This is just for visual enhancement
                    console.log('File uploaded:', fileName);
                }
            });
        });

        // Add drag and drop functionality
        document.addEventListener('DOMContentLoaded', function() {
            const dropZones = document.querySelectorAll('[wire\\:model^="government_id_"], [wire\\:model="selfie_with_id"]');
            
            dropZones.forEach(zone => {
                const parent = zone.closest('.border-dashed');
                if (!parent) return;
                
                parent.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    parent.classList.add('border-blue-400', 'bg-blue-50');
                });
                
                parent.addEventListener('dragleave', (e) => {
                    e.preventDefault();
                    parent.classList.remove('border-blue-400', 'bg-blue-50');
                });
                
                parent.addEventListener('drop', (e) => {
                    e.preventDefault();
                    parent.classList.remove('border-blue-400', 'bg-blue-50');
                    
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        // Livewire will handle the file upload via the input
                        const input = zone;
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(files[0]);
                        input.files = dataTransfer.files;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
            });
        });
    </script>
    @endscript
</div>