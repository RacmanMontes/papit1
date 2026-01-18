<div class="bg-gradient-to-b from-gray-50 to-white min-h-screen w-full max-w-none overflow-x-hidden">

    <!-- Success Notification -->
    @if (session()->has('success'))
        <div class="p-4 bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-200 shadow-lg backdrop-blur-sm w-full">
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-emerald-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Error Notification -->
    @if (session()->has('error'))
        <div class="p-4 bg-gradient-to-r from-rose-50 to-red-50 border border-rose-200 shadow-lg backdrop-blur-sm w-full">
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-8 h-8 bg-rose-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-rose-800 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

   

    <!-- Empty State -->
    @if($jobs->isEmpty())
    <div class="w-full">
        <div class="text-center py-16 px-4 md:px-8 bg-white border-b border-gray-200/60">
            <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No jobs available yet</h3>
            <p class="text-gray-600 mb-8 max-w-md mx-auto">
                Be the first to post a job opportunity! Create a job posting to find the right talent for your project.
            </p>
            <a href="{{ route('user.job-post') }}"
               class="group inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-300 w-full md:w-auto">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Post Your First Job
            </a>
        </div>
    </div>
    @endif

    <!-- Job Cards -->
    @foreach ($jobs as $job)
        <div class="group bg-white border-b border-gray-200/60 hover:bg-gray-50/50 transition-all duration-300 overflow-hidden w-full">
            
            <!-- Gradient Accent Bar - Full width -->
            <div class="h-1.5 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500 w-full"></div>

            <div class="p-4 md:p-8 w-full">
                <!-- Header Section -->
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 w-full">
                    <div class="flex-1 w-full">
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center shadow-sm flex-shrink-0">
                                <span class="text-blue-600 font-semibold text-sm">
                                    {{ substr($job->user->name, 0, 1) }}
                                </span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="text-xl md:text-2xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300 truncate">
                                    {{ $job->title }}
                                </h2>
                                <p class="text-sm text-gray-500 mt-1 truncate">
                                    Posted by <span class="font-medium text-gray-700">{{ $job->user->name }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Badges Container -->
                    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                        <!-- Labor Slots Badge -->
                        <div class="relative group/badge w-full sm:w-auto">
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium 
                                @if($job->is_full)
                                    bg-gradient-to-r from-rose-50 to-red-50 text-rose-700 border border-rose-200/60
                                @else
                                    bg-gradient-to-r from-amber-50 to-orange-50 text-amber-700 border border-amber-200/60
                                @endif
                                shadow-sm hover:shadow-md transition-shadow duration-200 w-full justify-center sm:justify-start">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                                </svg>
                                @if($job->is_full)
                                    Full
                                @else
                                    {{ $job->available_slots }} / {{ $job->labor_needed }} Slots
                                @endif
                            </span>
                            <!-- Tooltip -->
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 text-xs bg-gray-900 text-white rounded opacity-0 group-hover/badge:opacity-100 transition-opacity duration-200 whitespace-nowrap pointer-events-none z-10">
                                @if($job->is_full)
                                    No available slots
                                @else
                                    {{ $job->available_slots }} slot{{ $job->available_slots > 1 ? 's' : '' }} available
                                @endif
                                <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-l-transparent border-r-transparent border-t-gray-900"></div>
                            </div>
                        </div>
                        
                        <!-- Applicants Badge -->
                        <div class="relative group/badge w-full sm:w-auto">
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-700 border border-emerald-200/60 shadow-sm hover:shadow-md transition-shadow duration-200 w-full justify-center sm:justify-start">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                {{ $job->jobApplications_count }} Applied
                            </span>
                            <!-- Tooltip -->
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 text-xs bg-gray-900 text-white rounded opacity-0 group-hover/badge:opacity-100 transition-opacity duration-200 whitespace-nowrap pointer-events-none z-10">
                                {{ $job->approved_applications_count ?? 0 }} approved
                                <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-l-transparent border-r-transparent border-t-gray-900"></div>
                            </div>
                        </div>
                        
                        <!-- Job Type Badge -->
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 border border-blue-200/60 shadow-sm w-full justify-center sm:justify-start">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                            </svg>
                            {{ $job->job_type }}
                        </span>
                    </div>
                </div>

                <!-- Description -->
                <p class="mt-6 text-gray-700 leading-relaxed text-base md:text-lg line-clamp-3">
                    {{ $job->description }}
                </p>

                <!-- Job Details Grid with Map Style Location -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 w-full">
                    <!-- Map Style Location Card -->
                    <div class="col-span-1 md:col-span-2 lg:col-span-2">
                        <div class="relative h-full p-4 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border border-blue-100/50 overflow-hidden group/location hover:shadow-md transition-shadow duration-300 w-full">
                            <!-- Subtle Map Pattern Background -->
                            <div class="absolute inset-0 opacity-5">
                                <div class="absolute top-4 left-4 w-16 h-16 border-2 border-blue-300 rounded-full"></div>
                                <div class="absolute bottom-8 right-8 w-12 h-12 border-2 border-blue-300 rounded-full"></div>
                                <div class="absolute top-1/2 left-1/3 w-8 h-8 border-2 border-blue-300 rounded-full"></div>
                            </div>
                            
                            <!-- Horizontal Road Lines -->
                            <div class="absolute inset-0 opacity-10">
                                <div class="absolute top-1/3 left-0 right-0 h-[2px] bg-blue-400"></div>
                                <div class="absolute top-2/3 left-0 right-0 h-[2px] bg-blue-400"></div>
                            </div>
                            
                            <div class="relative z-10 flex items-start space-x-4">
                                <!-- Map Pin -->
                                <div class="relative flex-shrink-0">
                                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-white to-blue-50 shadow-lg border border-blue-200 flex items-center justify-center">
                                        <div class="relative">
                                            <!-- Pin Head -->
                                            <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-red-600 rounded-full shadow-lg flex items-center justify-center">
                                                <!-- White Center Dot -->
                                                <div class="w-2 h-2 bg-white rounded-full"></div>
                                            </div>
                                            <!-- Pin Shadow -->
                                            <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-3 h-3 bg-red-600/30 blur-sm rounded-full"></div>
                                            <!-- Pin Tail -->
                                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-1 h-4 bg-gradient-to-b from-red-600 to-red-700"></div>
                                        </div>
                                    </div>
                                    <!-- Animated Ripple Effect -->
                                    <div class="absolute inset-0">
                                        <div class="absolute inset-0 rounded-xl border-2 border-red-400/30 animate-ping opacity-0 group-hover/location:opacity-100 transition-opacity duration-300"></div>
                                    </div>
                                </div>

                                <!-- Location Details -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-sm font-medium text-blue-700 uppercase tracking-wider truncate">Location</span>
                                    </div>
                                    <p class="text-lg md:text-xl font-bold text-gray-900 mb-2 truncate">{{ $job->location }}</p>
                                    
                                    <!-- Location Info with Interactive Elements -->
                                    <div class="flex flex-wrap gap-2 mt-3">
                                        <!-- Get Directions Button -->
                                        <a 
                                            href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($job->location) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-xs px-3 py-1.5 bg-white/80 backdrop-blur-sm rounded-lg border border-blue-200 text-blue-700 hover:bg-white hover:border-blue-300 hover:shadow-sm transition-all duration-200 flex items-center space-x-1 group/btn"
                                        >
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                                <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="truncate">Get Directions</span>
                                            <svg class="w-3 h-3 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-200 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                        </a>
                                        
                                        <!-- View on Map Button -->
                                        <a 
                                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($job->location) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-xs px-3 py-1.5 bg-white/80 backdrop-blur-sm rounded-lg border border-blue-200 text-blue-700 hover:bg-white hover:border-blue-300 hover:shadow-sm transition-all duration-200 flex items-center space-x-1 group/btn"
                                        >
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="truncate">View on Map</span>
                                            <svg class="w-3 h-3 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-200 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Salary Card -->
                    <div class="flex items-center space-x-3 p-4 bg-gradient-to-br from-emerald-50 to-green-50 rounded-xl border border-emerald-100 w-full">
                        <div class="relative flex-shrink-0">
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center shadow-sm">
                                <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-emerald-700 truncate">Salary</p>
                            <p class="font-bold text-gray-900 text-lg md:text-xl truncate">₱{{ number_format($job->wage, 2) }}</p>
                            <p class="text-xs text-emerald-600 mt-1 truncate">Per project</p>
                        </div>
                    </div>

                    <!-- Date & Duration Cards -->
                    <div class="flex flex-col gap-4 w-full">
                        <!-- Start Date Card -->
                        <div class="flex items-center space-x-3 p-4 bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl border border-amber-100 w-full">
                            <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-amber-700 truncate">Starts</p>
                                <p class="font-medium text-gray-900 truncate">{{ $job->start_date }}</p>
                            </div>
                        </div>

                        <!-- Duration Card -->
                        <div class="flex items-center space-x-3 p-4 bg-gradient-to-br from-purple-50 to-violet-50 rounded-xl border border-purple-100 w-full">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-purple-700 truncate">Duration</p>
                                <p class="font-medium text-gray-900 truncate">{{ $job->duration_days }} days</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="mt-8 pt-6 border-t border-gray-100 w-full">
                    <div class="flex justify-end w-full">
                        @auth
                            @if ($job->user_id !== auth()->id())
                                @if ($job->is_full)
                                    <!-- Job Full State -->
                                    <div class="flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-rose-50 to-red-50 text-rose-700 rounded-xl border border-rose-200 w-full md:w-auto justify-center">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="font-medium">She's already taken</span>
                                    </div>
                                @elseif ($job->hasUserApplied())
                                    <!-- Already Applied State -->
                                    <div class="flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-700 rounded-xl border border-emerald-200 w-full md:w-auto justify-center">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="font-medium">Applied</span>
                                    </div>
                                @else
                                    <!-- Apply Button -->
                                    <button
                                        wire:click="apply({{ $job->id }})"
                                        class="group relative px-6 md:px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] overflow-hidden w-full md:w-auto">
                                        <span class="relative z-10 flex items-center space-x-2 justify-center">
                                            <span>Apply Now</span>
                                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                            </svg>
                                        </span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    </button>
                                @endif
                            @else
                                <div class="flex items-center space-x-2 px-5 py-3 bg-gradient-to-r from-gray-100 to-gray-50 text-gray-500 rounded-xl border border-gray-200 w-full md:w-auto justify-center">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="font-medium">Your Job Post</span>
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="group px-6 md:px-8 py-3 bg-gradient-to-r from-gray-100 to-gray-50 text-gray-700 rounded-xl font-semibold border border-gray-200 hover:border-gray-300 hover:shadow-lg transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] overflow-hidden w-full md:w-auto text-center">
                                <span class="relative z-10 flex items-center space-x-2 justify-center">
                                    <span>Login to Apply</span>
                                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </span>
                                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>