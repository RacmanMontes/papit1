
<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold">System Maintenance</h1>

    @if($message)
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ $message }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
       
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="font-semibold text-gray-700">Users</h2>
            <p class="text-2xl font-bold">{{ $totalUsers }}</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="font-semibold text-gray-700">Jobs</h2>
            <p class="text-2xl font-bold">{{ $totalJobs }}</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="font-semibold text-gray-700">Applications</h2>
            <p class="text-2xl font-bold">{{ $totalApplications }}</p>
        </div>
    </div>

    
    <div class="mt-6 space-y-4">
        <button wire:click="clearCache" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Clear System Cache
        </button>

        <button wire:click="resetJobs" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
            Reset All Jobs & Applications
        </button>
    </div>
</div>

