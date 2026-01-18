<div class="p-6 max-w-5xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold mb-4">My Posted Jobs</h1>
    
    <div class="flex space-x-2 mb-4">
        <button wire:click="filterStatus('all')" 
                class="px-3 py-1 rounded @if($statusFilter=='all') bg-blue-600 text-white @else bg-gray-200 @endif">
            All
        </button>
        <button wire:click="filterStatus('upcoming')" 
                class="px-3 py-1 rounded @if($statusFilter=='upcoming') bg-blue-600 text-white @else bg-gray-200 @endif">
            Upcoming
        </button>
        <button wire:click="filterStatus('in-progress')" 
                class="px-3 py-1 rounded @if($statusFilter=='in-progress') bg-blue-600 text-white @else bg-gray-200 @endif">
            In Progress
        </button>
        <button wire:click="filterStatus('completed')" 
                class="px-3 py-1 rounded @if($statusFilter=='completed') bg-blue-600 text-white @else bg-gray-200 @endif">
            Completed
        </button>
    </div>

    @forelse($jobs as $job)
        <div class="border rounded p-4 shadow space-y-2">
            <h2 class="text-lg font-semibold">{{ $job->title }} ({{ $job->job_type }})</h2>
            <p><strong>Location:</strong> {{ $job->location }}</p>
            <p><strong>Duration:</strong> {{ $job->duration_days }} days</p>
            <p><strong>Wage:</strong> ₱{{ number_format($job->wage, 2) }}</p>
            <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($job->start_date)->format('M d, Y') }}</p>
            <p>
                <strong>Status:</strong>
                <span class="@if($job->status=='upcoming') text-yellow-600 @elseif($job->status=='in-progress') text-blue-600 @elseif($job->status=='completed') text-green-600 @endif">
                    {{ ucfirst($job->status) }}
                </span>
            </p>
        </div>
    @empty
        <p class="text-gray-500">No jobs found for this status.</p>
    @endforelse
</div>