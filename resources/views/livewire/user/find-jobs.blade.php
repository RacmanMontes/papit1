<div class="p-6 max-w-6xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold mb-4">Find Jobs</h1>

    @if(session()->has('message'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search and Filters -->
    <div class="bg-white p-4 rounded-lg shadow border space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" wire:model.live.debounce.500ms="search" 
                       placeholder="Job title or description..." 
                       class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Job Type</label>
                <select wire:model.live="job_type" 
                        class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Types</option>
                    @foreach($jobTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input type="text" wire:model.live.debounce.500ms="location" 
                       placeholder="City or area..." 
                       class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">Wage Range</label>
                <div class="flex space-x-2">
                    <input type="number" wire:model.live.debounce.500ms="min_wage" 
                           placeholder="Min" 
                           class="w-1/2 border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <input type="number" wire:model.live.debounce.500ms="max_wage" 
                           placeholder="Max" 
                           class="w-1/2 border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>
        
        <div class="flex justify-between items-center pt-2 border-t">
            <span class="text-sm text-gray-500">
                Found {{ $jobs->count() }} job(s)
            </span>
            <button wire:click="$set('search', '')" 
                    wire:click="$set('job_type', '')" 
                    wire:click="$set('location', '')"
                    wire:click="$set('min_wage', '')"
                    wire:click="$set('max_wage', '')"
                    class="text-sm text-gray-600 hover:text-blue-600 px-3 py-1 border rounded hover:bg-gray-50">
                Clear Filters
            </button>
        </div>
    </div>

    <!-- Jobs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($jobs as $job)
            <div class="border rounded-lg p-5 shadow-sm hover:shadow-md transition-all duration-300 bg-white group">
                <!-- Job Header -->
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                            {{ $job->title }}
                        </h2>
                        <div class="flex items-center space-x-2 mt-1">
                            <span class="inline-block px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">
                                {{ $job->job_type }}
                            </span>
                            @if(in_array($job->id, $appliedJobIds))
                                <span class="inline-block px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                    Applied
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-green-600">
                            ₱{{ number_format($job->wage, 2) }}
                        </div>
                        <div class="text-xs text-gray-500">per job</div>
                    </div>
                </div>
                
                <!-- Job Details -->
                <div class="space-y-3 mb-4">
                    <div class="flex items-center text-gray-600">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>{{ $job->location }}</span>
                    </div>
                    
                    <div class="flex items-center text-gray-600">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>
                            {{ \Carbon\Carbon::parse($job->start_date)->format('M d, Y') }}
                            @if($job->duration_days)
                                ({{ $job->duration_days }} days)
                            @endif
                        </span>
                    </div>
                </div>
                
                <!-- Job Description -->
                <p class="text-gray-600 mb-5 line-clamp-3">
                    {{ Str::limit($job->description, 150) }}
                </p>
                
                <!-- Job Footer -->
                <div class="pt-4 border-t">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500">
                            Posted {{ $job->created_at->diffForHumans() }}
                        </span>
                        
                        @if(in_array($job->id, $appliedJobIds))
                            <button class="px-4 py-2 bg-gray-100 text-gray-500 rounded cursor-not-allowed text-sm font-medium">
                                Already Applied
                            </button>
                        @else
                            <button wire:click="applyForJob({{ $job->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="applyForJob({{ $job->id }})"
                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors text-sm font-medium">
                                <span wire:loading.remove wire:target="applyForJob({{ $job->id }})">
                                    Apply Now
                                </span>
                                <span wire:loading wire:target="applyForJob({{ $job->id }})">
                                    Applying...
                                </span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-500 text-lg">No jobs found</p>
                <p class="text-gray-400 mt-2">Try adjusting your search filters</p>
            </div>
        @endforelse
    </div>
</div>