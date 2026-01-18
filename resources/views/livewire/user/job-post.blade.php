<div class="w-full" style="margin-top:-10px;">
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center gap-3 animate-slide-down">
            <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-green-800">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Form Container -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
        <!-- Form Header -->
        <div class="relative bg-gradient-to-r from-emerald-600 via-teal-500 to-cyan-500 p-8 text-white">
            <div class="absolute top-0 left-0 w-full h-full opacity-10">
                <div class="absolute top-4 left-4 w-24 h-24 rounded-full bg-white"></div>
                <div class="absolute bottom-4 right-4 w-32 h-32 rounded-full bg-white"></div>
            </div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-3xl font-bold tracking-tight">Post a New Job</h2>
                        <p class="text-emerald-100 mt-2 opacity-90">Create opportunities and connect with skilled professionals</p>
                    </div>
                    <div class="bg-white/20 p-3 rounded-2xl backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Progress Indicator -->
                <div class="flex items-center mb-2">
                    <div class="flex-1 h-2 bg-white/30 rounded-full overflow-hidden">
                        <div class="h-full bg-white rounded-full progress-indicator" style="width: 0%"></div>
                    </div>
                    <span class="ml-3 text-sm font-medium bg-white/20 px-3 py-1 rounded-full">Step <span id="current-step">1</span>/2</span>
                </div>
                <div class="text-sm text-emerald-100">
                    <span id="step-label">Job Details</span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form wire:submit.prevent="postJob" id="job-form" class="p-8">
            <!-- Step 1: Job Details -->
            <div class="form-step active" data-step="1">
                <div class="space-y-8">
                    <!-- Job Details Card -->
                    <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-emerald-100 rounded-lg">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">Job Information</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Title -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-emerald-500 text-white rounded-full">1</span>
                                    Job Title *
                                </label>
                                <div class="relative group">
                                    <input type="text" wire:model="title" 
                                           class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-3 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 group-hover:border-emerald-400"
                                           placeholder="e.g., Senior Plumber, Electrician"
                                           required>
                                    <div class="absolute right-3 top-3.5 text-gray-400 group-hover:text-emerald-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Be specific to attract the right candidates
                                </div>
                            </div>

                            <!-- Job Type -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-emerald-500 text-white rounded-full">2</span>
                                    Job Type *
                                </label>
                                <div class="relative group">
                                    <select wire:model="job_type" 
                                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-3 focus:ring-emerald-500/20 focus:border-emerald-500 appearance-none bg-white transition-all duration-200 group-hover:border-emerald-400"
                                            required>
                                        <option value="" class="text-gray-400">Select employment type</option>
                                        <option value="full-time" class="py-2">📋 Full-time</option>
                                        <option value="part-time" class="py-2">⏱️ Part-time</option>
                                        <option value="contract" class="py-2">📄 Contract</option>
                                        <option value="temporary" class="py-2">⏳ Temporary</option>
                                        <option value="freelance" class="py-2">💼 Freelance</option>
                                    </select>
                                    <div class="absolute right-3 top-3.5 pointer-events-none text-gray-400 group-hover:text-emerald-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Start Date -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-emerald-500 text-white rounded-full">3</span>
                                    Start Date *
                                </label>
                                <div class="relative group">
                                    <input type="date" wire:model="start_date" 
                                           class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-3 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 group-hover:border-emerald-400"
                                           min="{{ date('Y-m-d') }}"
                                           required>
                                    <div class="absolute right-3 top-3.5 text-gray-400 group-hover:text-emerald-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Wage -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-emerald-500 text-white rounded-full">4</span>
                                    Wage/Salary *
                                </label>
                                <div class="relative group">
                                    <div class="absolute left-4 top-3.5 text-gray-500 group-hover:text-emerald-600 transition-colors">₱</div>
                                    <input type="number" step="0.01" wire:model="wage" 
                                           class="w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-3 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 group-hover:border-emerald-400"
                                           placeholder="0.00"
                                           required>
                                    <div class="absolute right-4 top-3.5 text-gray-400 text-sm">
                                        per hour
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">Competitive rates attract better candidates</div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="space-y-2 mt-8">
                            <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                                <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-emerald-500 text-white rounded-full">5</span>
                                Job Description *
                            </label>
                            <div class="relative group">
                                <textarea wire:model="description" rows="5"
                                          class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-3 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 group-hover:border-emerald-400 resize-none"
                                          placeholder="Describe the job responsibilities, requirements, and benefits..."
                                          required></textarea>
                                <div class="absolute right-3 top-3.5 text-gray-400 group-hover:text-emerald-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-500 mt-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Include skills required and work schedule
                                </span>
                                <span id="char-count">0/2000 characters</span>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-end">
                        <button type="button" onclick="nextStep()"
                                class="px-8 py-3.5 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-xl hover:from-emerald-600 hover:to-teal-600 transition-all duration-200 font-semibold flex items-center gap-3 shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40">
                            Continue to Location
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Step 2: Location -->
            <div class="form-step" data-step="2">
                <div class="space-y-8">
                    <!-- Location Card -->
                    <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl p-6 border border-blue-100 shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">Job Location</h3>
                        </div>

                        <!-- Search Section -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3 flex items-center gap-2">
                                <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-blue-500 text-white rounded-full">1</span>
                                Find Job Location
                            </label>
                            <div class="relative group">
                                <input id="address-input" type="text"
                                       placeholder="Search for barangay, city, or exact address..."
                                       class="w-full px-4 py-3.5 pl-14 border border-gray-300 rounded-xl focus:ring-3 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 group-hover:border-blue-400">
                                <div class="absolute left-4 top-3.5 text-gray-400 group-hover:text-blue-500 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <button type="button" onclick="getCurrentLocation()" 
                                        class="absolute right-3 top-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-lg hover:from-blue-600 hover:to-cyan-600 transition-all duration-200 flex items-center gap-2 shadow-lg shadow-blue-500/25">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    My Location
                                </button>
                            </div>
                            <div id="search-results" class="mt-2 hidden"></div>
                        </div>

                        <!-- Alternative: Manual Address Input -->
                        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5">
                                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-amber-800">Can't find your address?</p>
                                    <p class="text-sm text-amber-600 mt-1">Enter it manually below:</p>
                                    <div class="mt-3 space-y-3">
                                        <input type="text" id="manual-address" 
                                               placeholder="Enter complete address manually..."
                                               class="w-full px-4 py-2.5 border border-amber-300 rounded-lg focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                        <button type="button" onclick="useManualAddress()"
                                                class="px-4 py-2.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors text-sm font-medium">
                                            Use This Address
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Selected Location Preview -->
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-3">
                                <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-blue-500 text-white rounded-full">2</span>
                                    Selected Location
                                </label>
                                @if($location)
                                <button type="button" onclick="clearLocation()" 
                                        class="text-sm text-red-500 hover:text-red-700 flex items-center gap-1 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Clear
                                </button>
                                @endif
                            </div>
                            
                            <div id="location-preview" class="location-preview @if($location) has-location @endif">
                                @if($location)
                                <div class="flex items-start gap-4">
                                    <div class="p-3 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800 text-lg">{{ $location }}</p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 text-xs rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                </svg>
                                                Lat: {{ number_format($latitude, 6) }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-cyan-50 text-cyan-700 text-xs rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                </svg>
                                                Lng: {{ number_format($longitude, 6) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="text-center py-10">
                                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-gray-100 to-gray-50 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 font-medium">No location selected</p>
                                    <p class="text-gray-400 text-sm mt-1">Search for an address, click on the map, or enter manually</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Interactive Map -->
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-3 flex items-center gap-2">
                                <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-blue-500 text-white rounded-full">3</span>
                                Select on Map
                                <span class="text-xs font-normal text-gray-500 ml-2">(Click anywhere on the map)</span>
                            </label>
                            
                            <!-- Map Container -->
                            <div class="border-2 border-gray-200 rounded-2xl overflow-hidden shadow-inner relative">
                                <div id="map" class="h-[400px]"></div>
                                
                                <!-- Map Fallback (if API fails) -->
                                <div id="map-fallback" class="absolute inset-0 bg-gray-100 hidden items-center justify-center">
                                    <div class="text-center p-8">
                                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <p class="text-gray-600 font-medium">Map could not load</p>
                                        <p class="text-gray-500 text-sm mt-1">Please use the address search or manual input above</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Map Controls -->
                            <div class="absolute bottom-4 right-4 z-10 flex flex-col gap-2">
                                <button type="button" onclick="getCurrentLocation()" 
                                        class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-50 transition-all duration-200 group"
                                        title="Find my location">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </button>
                                <button type="button" onclick="centerOnMarker()" 
                                        class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-50 transition-all duration-200 group"
                                        title="Center on marker">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </button>
                            </div>
                            
                            <!-- Quick Location Buttons -->
                            <div class="mt-4 flex flex-wrap gap-2">
                                <button type="button" onclick="useSampleLocation('manila')" 
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    Sample: Manila
                                </button>
                                <button type="button" onclick="useSampleLocation('cebu')" 
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    Sample: Cebu
                                </button>
                                <button type="button" onclick="useSampleLocation('davao')" 
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    Sample: Davao
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Inputs for Livewire -->
                    <input type="hidden" wire:model="latitude">
                    <input type="hidden" wire:model="longitude">

                    <!-- Navigation -->
                    <div class="flex justify-between">
                        <button type="button" onclick="prevStep()"
                                class="px-8 py-3.5 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200 font-semibold flex items-center gap-3 hover:border-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Details
                        </button>
                        <div class="flex gap-4">
                            <button type="button" onclick="saveAsDraft()"
                                    class="px-8 py-3.5 border-2 border-emerald-500 text-emerald-600 rounded-xl hover:bg-emerald-50 transition-all duration-200 font-semibold">
                                Save as Draft
                            </button>
                            <button type="submit"
                                    class="px-10 py-3.5 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-xl hover:from-emerald-600 hover:to-teal-600 transition-all duration-200 font-semibold flex items-center gap-3 shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40 disabled:opacity-50 disabled:cursor-not-allowed"
                                    id="submit-btn"
                                    @if(!$location) disabled @endif>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Post Job Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
@keyframes slideDown {
    from {
        transform: translateY(-10px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

.animate-slide-down {
    animation: slideDown 0.3s ease;
}

.form-step {
    display: none;
    animation: fadeIn 0.4s ease;
}

.form-step.active {
    display: block;
}

.progress-indicator {
    transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.location-preview {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    padding: 24px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.location-preview.has-location {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    border: 2px solid #38bdf8;
    animation: pulse 2s infinite;
}

/* Google Maps fixes */
.pac-container {
    z-index: 9999 !important;
    border-radius: 12px !important;
    margin-top: 5px !important;
    border: none !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
}

.pac-item {
    padding: 10px 15px !important;
    cursor: pointer !important;
    border-bottom: 1px solid #f1f5f9 !important;
}

.pac-item:hover {
    background-color: #f8fafc !important;
}

.pac-item-selected {
    background-color: #eff6ff !important;
}

.pac-icon {
    margin-right: 10px !important;
}
</style>
@endpush

@push('scripts')
<!-- Load Google Maps API with error handling -->
<script>
let mapInitialized = false;

function loadGoogleMaps() {
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&libraries=places&callback=initMap`;
    script.async = true;
    script.defer = true;
    
    script.onerror = function() {
        console.error('Failed to load Google Maps API');
        showNotification('Map service temporarily unavailable. Please use manual address input.', 'warning');
        document.getElementById('map-fallback')?.classList.remove('hidden');
    };
    
    document.head.appendChild(script);
}

// Load Google Maps on page load
document.addEventListener('DOMContentLoaded', loadGoogleMaps);
</script>

<script>
// ============================================================================
// GLOBAL VARIABLES
// ============================================================================
let map;
let marker;
let geocoder;
let autocomplete;
let currentStep = 1;
const totalSteps = 2;

// Sample locations in the Philippines
const SAMPLE_LOCATIONS = {
    manila: {
        lat: 14.5995,
        lng: 120.9842,
        address: 'Manila, Metro Manila, Philippines'
    },
    cebu: {
        lat: 10.3157,
        lng: 123.8854,
        address: 'Cebu City, Cebu, Philippines'
    },
    davao: {
        lat: 7.1907,
        lng: 125.4553,
        address: 'Davao City, Davao del Sur, Philippines'
    }
};

// ============================================================================
// INITIALIZATION
// ============================================================================
function initMap() {
    console.log('🗺️ Initializing Google Maps...');
    
    // Default center (Philippines)
    const defaultCenter = { lat: 14.5995, lng: 120.9842 };
    
    try {
        // Initialize map
        map = new google.maps.Map(document.getElementById('map'), {
            center: defaultCenter,
            zoom: 12,
            streetViewControl: true,
            mapTypeControl: false,
            fullscreenControl: false,
            zoomControl: true,
            zoomControlOptions: {
                position: google.maps.ControlPosition.RIGHT_BOTTOM
            },
            styles: [
                {
                    featureType: "poi",
                    elementType: "labels",
                    stylers: [{ visibility: "off" }]
                }
            ]
        });
        
        // Initialize geocoder
        geocoder = new google.maps.Geocoder();
        
        // Initialize autocomplete
        initAutocomplete();
        
        // Add click listener
        map.addListener('click', handleMapClick);
        
        // Load existing location if any
        loadExistingLocation();
        
        mapInitialized = true;
        console.log('✅ Google Maps initialized successfully');
        
    } catch (error) {
        console.error('❌ Failed to initialize Google Maps:', error);
        showNotification('Map failed to load. Please use address search or manual input.', 'error');
        document.getElementById('map-fallback')?.classList.remove('hidden');
    }
}

function initAutocomplete() {
    const input = document.getElementById('address-input');
    if (!input) return;
    
    autocomplete = new google.maps.places.Autocomplete(input, {
        types: ['address'],
        componentRestrictions: { country: 'ph' },
        fields: ['geometry', 'formatted_address', 'name']
    });
    
    // When place is selected
    autocomplete.addListener('place_changed', () => {
        const place = autocomplete.getPlace();
        if (!place.geometry) {
            showNotification('No location details found for that address', 'warning');
            return;
        }
        
        setMarker(place.geometry.location, place.formatted_address);
        updateLivewireLocation(
            place.geometry.location.lat(),
            place.geometry.location.lng(),
            place.formatted_address
        );
        
        showNotification('Location set successfully!', 'success');
    });
}

// ============================================================================
// MAP INTERACTIONS (FIXED VERSION)
// ============================================================================
async function handleMapClick(event) {
    console.log('📍 Map clicked at:', event.latLng.lat(), event.latLng.lng());
    
    // Show loading state
    showNotification('Getting address details...', 'info');
    
    try {
        // Try Google Geocoding first
        const address = await getAddressFromCoordinates(event.latLng);
        
        if (address) {
            setMarker(event.latLng, address);
            updateLivewireLocation(
                event.latLng.lat(),
                event.latLng.lng(),
                address
            );
            
            // Update search input
            document.getElementById('address-input').value = address;
            
            showNotification('Location selected!', 'success');
        } else {
            // Fallback: Use coordinates as address
            const fallbackAddress = `Lat: ${event.latLng.lat().toFixed(6)}, Lng: ${event.latLng.lng().toFixed(6)}`;
            setMarker(event.latLng, fallbackAddress);
            updateLivewireLocation(
                event.latLng.lat(),
                event.latLng.lng(),
                fallbackAddress
            );
            
            // Prompt for manual address
            showNotification('Address not found. Please enter address manually above.', 'warning');
            
            // Focus on manual address input
            const manualInput = document.getElementById('manual-address');
            if (manualInput) {
                manualInput.focus();
                manualInput.value = '';
                manualInput.placeholder = 'Enter address for these coordinates...';
            }
        }
    } catch (error) {
        console.error('Geocoding error:', error);
        
        // Fallback to basic location
        const coordinatesAddress = `Location at ${event.latLng.lat().toFixed(6)}, ${event.latLng.lng().toFixed(6)}`;
        setMarker(event.latLng, coordinatesAddress);
        updateLivewireLocation(
            event.latLng.lat(),
            event.latLng.lng(),
            coordinatesAddress
        );
        
        showNotification('Using coordinates. Please enter address manually.', 'warning');
    }
}

async function getAddressFromCoordinates(latLng) {
    return new Promise((resolve, reject) => {
        geocoder.geocode({ location: latLng }, (results, status) => {
            if (status === 'OK' && results[0]) {
                // Try to get a formatted address
                let address = results[0].formatted_address;
                
                // If no formatted address, try to construct one from components
                if (!address || address.trim() === '') {
                    address = constructAddressFromComponents(results[0].address_components);
                }
                
                resolve(address || null);
            } else {
                // Try alternative geocoding service as fallback
                tryAlternativeGeocoding(latLng.lat(), latLng.lng())
                    .then(resolve)
                    .catch(reject);
            }
        });
    });
}

function constructAddressFromComponents(components) {
    if (!components || components.length === 0) return null;
    
    const addressParts = [];
    
    // Look for specific address components
    components.forEach(component => {
        if (component.types.includes('street_number') || 
            component.types.includes('route')) {
            addressParts.push(component.long_name);
        } else if (component.types.includes('locality')) {
            addressParts.push(component.long_name);
        } else if (component.types.includes('administrative_area_level_2')) {
            addressParts.push(component.long_name);
        } else if (component.types.includes('country')) {
            addressParts.push(component.long_name);
        }
    });
    
    return addressParts.length > 0 ? addressParts.join(', ') : null;
}

async function tryAlternativeGeocoding(lat, lng) {
    // Fallback to OpenStreetMap Nominatim (free, no API key required)
    try {
        const response = await fetch(
            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`
        );
        
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        
        const data = await response.json();
        
        if (data.display_name) {
            return data.display_name;
        }
    } catch (error) {
        console.log('OpenStreetMap geocoding failed:', error);
    }
    
    return null;
}

function setMarker(position, address) {
    console.log('📍 Setting marker:', position.lat(), position.lng());
    
    // Remove existing marker
    if (marker) {
        marker.setMap(null);
    }
    
    // Create custom marker icon
    const markerIcon = {
        path: google.maps.SymbolPath.CIRCLE,
        fillColor: '#3b82f6',
        fillOpacity: 1,
        strokeColor: '#ffffff',
        strokeWeight: 2,
        scale: 10
    };
    
    // Create marker
    marker = new google.maps.Marker({
        position: position,
        map: map,
        icon: markerIcon,
        draggable: true,
        animation: google.maps.Animation.DROP
    });
    
    // Add info window
    const infoWindow = new google.maps.InfoWindow({
        content: `
            <div class="p-3 max-w-xs">
                <div class="font-semibold text-gray-800 mb-1">📍 Selected Location</div>
                <div class="text-sm text-gray-600">${address}</div>
                <div class="mt-2 text-xs text-gray-500">
                    Lat: ${position.lat().toFixed(6)}, Lng: ${position.lng().toFixed(6)}
                </div>
            </div>
        `
    });
    
    marker.addListener('click', () => {
        infoWindow.open(map, marker);
    });
    
    infoWindow.open(map, marker);
    
    // Center map on marker
    map.setCenter(position);
    map.setZoom(16);
    
    // Update marker on drag
    marker.addListener('dragend', async (event) => {
        showNotification('Updating address...', 'info');
        
        try {
            const newAddress = await getAddressFromCoordinates(event.latLng);
            
            if (newAddress) {
                updateLivewireLocation(
                    event.latLng.lat(),
                    event.latLng.lng(),
                    newAddress
                );
                document.getElementById('address-input').value = newAddress;
                
                infoWindow.setContent(`
                    <div class="p-3 max-w-xs">
                        <div class="font-semibold text-gray-800 mb-1">📍 Updated Location</div>
                        <div class="text-sm text-gray-600">${newAddress}</div>
                        <div class="mt-2 text-xs text-gray-500">
                            Lat: ${event.latLng.lat().toFixed(6)}, Lng: ${event.latLng.lng().toFixed(6)}
                        </div>
                    </div>
                `);
                
                showNotification('Location updated!', 'success');
            }
        } catch (error) {
            console.error('Error updating dragged marker:', error);
            showNotification('Could not update address. Please enter manually.', 'warning');
        }
    });
    
    // Update submit button state
    updateSubmitButton();
}

// ============================================================================
// LOCATION UTILITIES
// ============================================================================
function getCurrentLocation() {
    console.log('📍 Getting current location...');
    
    if (!navigator.geolocation) {
        showNotification('Geolocation is not supported by your browser', 'error');
        return;
    }
    
    showNotification('Getting your location...', 'info');
    
    // Show loading indicator
    const locationBtn = event?.target?.closest('button');
    if (locationBtn) {
        const originalHtml = locationBtn.innerHTML;
        locationBtn.innerHTML = '<span class="animate-spin">⟳</span> Loading...';
        locationBtn.disabled = true;
        
        setTimeout(() => {
            locationBtn.innerHTML = originalHtml;
            locationBtn.disabled = false;
        }, 3000);
    }
    
    navigator.geolocation.getCurrentPosition(
        async (position) => {
            const pos = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };
            
            try {
                const address = await getAddressFromCoordinates(pos);
                
                if (address) {
                    setMarker(pos, address);
                    updateLivewireLocation(
                        pos.lat,
                        pos.lng,
                        address
                    );
                    document.getElementById('address-input').value = address;
                    showNotification('Your location has been set!', 'success');
                } else {
                    // Use coordinates if no address found
                    const coordinatesAddress = `Your location at ${pos.lat.toFixed(6)}, ${pos.lng.toFixed(6)}`;
                    setMarker(pos, coordinatesAddress);
                    updateLivewireLocation(
                        pos.lat,
                        pos.lng,
                        coordinatesAddress
                    );
                    showNotification('Location set with coordinates. Please enter address manually.', 'info');
                }
            } catch (error) {
                console.error('Error getting address:', error);
                showNotification('Could not get address details. Please enter manually.', 'warning');
            }
        },
        (error) => {
            console.error('Geolocation error:', error);
            let message = 'Could not get your location';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message = 'Location access was denied. Please enable location services in your browser settings.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    message = 'Location information is unavailable.';
                    break;
                case error.TIMEOUT:
                    message = 'Location request timed out.';
                    break;
            }
            showNotification(message, 'error');
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
}

function useSampleLocation(city) {
    const location = SAMPLE_LOCATIONS[city];
    if (!location) return;
    
    if (mapInitialized && map) {
        const position = new google.maps.LatLng(location.lat, location.lng);
        setMarker(position, location.address);
        updateLivewireLocation(
            location.lat,
            location.lng,
            location.address
        );
        document.getElementById('address-input').value = location.address;
    } else {
        // Update Livewire directly if map not available
        updateLivewireLocation(
            location.lat,
            location.lng,
            location.address
        );
        document.getElementById('address-input').value = location.address;
    }
    
    showNotification(`Using ${city} sample location`, 'success');
}

function useManualAddress() {
    const manualInput = document.getElementById('manual-address');
    if (!manualInput || !manualInput.value.trim()) {
        showNotification('Please enter an address', 'warning');
        return;
    }
    
    const address = manualInput.value.trim();
    
    // Try to geocode the manual address
    if (mapInitialized && geocoder) {
        geocoder.geocode({ address: address }, (results, status) => {
            if (status === 'OK' && results[0]) {
                const location = results[0].geometry.location;
                setMarker(location, address);
                updateLivewireLocation(
                    location.lat(),
                    location.lng(),
                    address
                );
                document.getElementById('address-input').value = address;
                showNotification('Address set successfully!', 'success');
            } else {
                // Use approximate Philippines center if geocoding fails
                const defaultLocation = { lat: 14.5995, lng: 120.9842 };
                updateLivewireLocation(
                    defaultLocation.lat,
                    defaultLocation.lng,
                    address
                );
                showNotification('Address saved. Map location is approximate.', 'info');
            }
        });
    } else {
        // Map not available, just save the address
        updateLivewireLocation(null, null, address);
        showNotification('Address saved successfully!', 'success');
    }
}

function centerOnMarker() {
    if (marker && map) {
        map.setCenter(marker.getPosition());
        map.setZoom(17);
        showNotification('Centered on selected location', 'info');
    } else {
        showNotification('No location selected', 'warning');
    }
}

// ============================================================================
// FORM MANAGEMENT
// ============================================================================
function nextStep() {
    if (!validateStep(currentStep)) {
        return;
    }
    
    const currentStepEl = document.querySelector(`.form-step[data-step="${currentStep}"]`);
    const nextStepEl = document.querySelector(`.form-step[data-step="${currentStep + 1}"]`);
    
    if (currentStepEl && nextStepEl) {
        currentStepEl.classList.remove('active');
        nextStepEl.classList.add('active');
        currentStep++;
        updateProgress();
        scrollToTop();
    }
}

function prevStep() {
    const currentStepEl = document.querySelector(`.form-step[data-step="${currentStep}"]`);
    const prevStepEl = document.querySelector(`.form-step[data-step="${currentStep - 1}"]`);
    
    if (currentStepEl && prevStepEl) {
        currentStepEl.classList.remove('active');
        prevStepEl.classList.add('active');
        currentStep--;
        updateProgress();
        scrollToTop();
    }
}

function validateStep(step) {
    console.log(`🔍 Validating step ${step}...`);
    
    if (step === 1) {
        const requiredFields = ['title', 'job_type', 'start_date', 'wage'];
        let isValid = true;
        
        requiredFields.forEach(field => {
            const value = @this.get(field);
            if (!value || value === '') {
                showNotification(`Please fill in the ${field.replace('_', ' ')}`, 'warning');
                isValid = false;
            }
        });
        
        if (!@this.get('description')) {
            showNotification('Please provide a job description', 'warning');
            isValid = false;
        }
        
        return isValid;
    }
    
    return true;
}

function updateProgress() {
    const progress = (currentStep / totalSteps) * 100;
    const progressBar = document.querySelector('.progress-indicator');
    const stepLabel = document.getElementById('step-label');
    const currentStepSpan = document.getElementById('current-step');
    
    if (progressBar) {
        progressBar.style.width = `${progress}%`;
    }
    
    if (currentStepSpan) {
        currentStepSpan.textContent = currentStep;
    }
    
    if (stepLabel) {
        stepLabel.textContent = currentStep === 1 ? 'Job Details' : 'Location Selection';
    }
}

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ============================================================================
// LOCATION MANAGEMENT
// ============================================================================
function updateLivewireLocation(lat, lng, address) {
    console.log('📡 Updating Livewire location:', { lat, lng, address });
    
    @this.set('latitude', lat);
    @this.set('longitude', lng);
    @this.set('location', address);
    
    // Update preview immediately
    updateLocationPreview();
    updateSubmitButton();
}

function loadExistingLocation() {
    const lat = @this.get('latitude');
    const lng = @this.get('longitude');
    const address = @this.get('location');
    
    if (lat && lng && mapInitialized) {
        const position = new google.maps.LatLng(lat, lng);
        setMarker(position, address || 'Selected Location');
        updateSubmitButton();
    }
}

function clearLocation() {
    console.log('🗑️ Clearing location...');
    
    if (marker && mapInitialized) {
        marker.setMap(null);
        marker = null;
    }
    
    @this.set('latitude', null);
    @this.set('longitude', null);
    @this.set('location', '');
    
    document.getElementById('address-input').value = '';
    document.getElementById('manual-address').value = '';
    updateLocationPreview();
    updateSubmitButton();
    
    showNotification('Location cleared', 'info');
}

function updateLocationPreview() {
    const preview = document.getElementById('location-preview');
    if (!preview) return;
    
    const hasLocation = @this.get('location');
    if (hasLocation) {
        preview.classList.add('has-location');
    } else {
        preview.classList.remove('has-location');
    }
}

function updateSubmitButton() {
    const submitBtn = document.getElementById('submit-btn');
    if (!submitBtn) return;
    
    const hasLocation = @this.get('location');
    if (hasLocation) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('disabled:opacity-50', 'disabled:cursor-not-allowed');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.add('disabled:opacity-50', 'disabled:cursor-not-allowed');
    }
}

// ============================================================================
// NOTIFICATION SYSTEM
// ============================================================================
function showNotification(message, type = 'info') {
    // Remove existing notifications
    document.querySelectorAll('.floating-notification').forEach(n => n.remove());
    
    const colors = {
        success: 'bg-gradient-to-r from-emerald-500 to-teal-500',
        error: 'bg-gradient-to-r from-red-500 to-pink-500',
        warning: 'bg-gradient-to-r from-amber-500 to-orange-500',
        info: 'bg-gradient-to-r from-blue-500 to-cyan-500'
    };
    
    const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ℹ'
    };
    
    const notification = document.createElement('div');
    notification.className = `floating-notification fixed top-6 right-6 z-50 text-white rounded-xl shadow-2xl overflow-hidden animate-slide-down`;
    notification.innerHTML = `
        <div class="${colors[type]} p-4">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center font-bold">
                    ${icons[type]}
                </div>
                <div class="flex-1">
                    <p class="font-semibold">${message}</p>
                </div>
                <button onclick="this.parentElement.parentElement.parentElement.remove()" 
                        class="text-white/80 hover:text-white">
                    ✕
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideDown 0.3s ease reverse';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// ============================================================================
// UTILITY FUNCTIONS
// ============================================================================
function saveAsDraft() {
    showNotification('Job saved as draft successfully!', 'success');
    // Add your draft saving logic here
}

// Character counter for description
document.addEventListener('DOMContentLoaded', function() {
    const descriptionField = document.querySelector('[wire\\:model="description"]');
    const charCount = document.getElementById('char-count');
    
    if (descriptionField && charCount) {
        // Set initial count
        charCount.textContent = `${descriptionField.value.length}/2000 characters`;
        
        descriptionField.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = `${count}/2000 characters`;
            
            if (count > 1900) {
                charCount.classList.add('text-amber-600', 'font-semibold');
            } else {
                charCount.classList.remove('text-amber-600', 'font-semibold');
            }
        });
    }
    
    // Initialize progress
    updateProgress();
});

// Handle Livewire events
document.addEventListener('livewire:load', function() {
    // Listen for location updates from Livewire
    Livewire.hook('message.processed', (message) => {
        if (message.updateQueue) {
            updateSubmitButton();
            updateLocationPreview();
        }
    });
});
</script>
@endpush