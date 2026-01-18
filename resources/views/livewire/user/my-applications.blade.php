<div wire:poll.10s class="p-6 max-w-4xl mx-auto space-y-6">
    <!-- Auto-refresh every 10 seconds -->
    <h1 class="text-2xl font-bold mb-4">My Applications</h1>

    @if(session()->has('message'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($applications as $app)
            <div class="border rounded p-4 shadow hover:shadow-md transition">
                <h2 class="text-lg font-semibold">{{ $app->job->title ?? 'Job Not Found' }}</h2>
                <p class="text-sm text-gray-500">
                    {{ $app->job->job_type ?? 'N/A' }} | 
                    {{ $app->job->start_date ?? 'N/A' }} - 
                    {{ $app->job->end_date ?? 'N/A' }}
                </p>
                <p class="mt-2 text-gray-700">{{ Str::limit($app->job->description ?? 'No description', 100) }}</p>
                <p class="mt-2 font-medium">
                    Status: 
                    <span class="@if($app->status === 'pending') text-yellow-600 @elseif($app->status === 'approved') text-green-600 @else text-red-600 @endif">
                        {{ ucfirst($app->status) }}
                    </span>
                </p>
                <p class="text-xs text-gray-400 mt-2">
                    Last updated: {{ $app->updated_at->diffForHumans() }}
                </p>
            </div>
        @empty
            <p class="text-gray-500">You have not applied to any jobs yet.</p>
        @endforelse
    </div>
</div>