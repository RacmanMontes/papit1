<div class="p-6 max-w-5xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold mb-4">Hiring Management</h1>

    @if(session()->has('message'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('message') }}
        </div>
    @endif

    @forelse($jobs as $job)
        <div class="border rounded p-4 shadow space-y-2">
            <h2 class="text-lg font-semibold">{{ $job->title }} ({{ $job->job_type }})</h2>

            {{-- Job-specific applications --}}
            @if($job->jobApplications && !$job->jobApplications->isEmpty())
                <table class="w-full text-left border mt-2">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-2 py-1 border">Applicant</th>
                            <th class="px-2 py-1 border">Email</th>
                            <th class="px-2 py-1 border">Status</th>
                            <th class="px-2 py-1 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($job->jobApplications as $app)
                            <tr>
                                <td class="px-2 py-1 border">{{ $app->user?->name ?? 'N/A' }}</td>
                                <td class="px-2 py-1 border">{{ $app->user?->email ?? 'N/A' }}</td>
                                <td class="px-2 py-1 border capitalize">
                                    <span class="@if($app->status === 'pending') text-yellow-600 @elseif($app->status === 'approved') text-green-600 @else text-red-600 @endif">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="px-2 py-1 border space-x-2">
                                    @if($app->status === 'pending')
                                        <button wire:click='updateStatus({{ $app->id }}, "approved")' 
                                                onclick="console.log('Approve clicked!'); 
                                                         console.log('App ID:', {{ $app->id }}); 
                                                         console.log('App Status:', '{{ $app->status }}');
                                                         console.log('App Job ID:', {{ $app->job_id ?? 'null' }});"
                                                class="bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700">
                                            Approve
                                        </button>
                                        <button wire:click='updateStatus({{ $app->id }}, "rejected")' 
                                                onclick="console.log('Reject clicked!'); 
                                                         console.log('App ID:', {{ $app->id }});"
                                                class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                                            Reject
                                        </button>
                                    @else
                                        <span class="text-gray-500">No actions</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500">No job-specific applications yet.</p>
            @endif

            {{-- General applications (optional) --}}
            @if($job->generalApplications && !$job->generalApplications->isEmpty())
                <h3 class="text-md font-semibold mt-4">General Applications</h3>
                <table class="w-full text-left border mt-2">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-2 py-1 border">Applicant</th>
                            <th class="px-2 py-1 border">Email</th>
                            <th class="px-2 py-1 border">Status</th>
                            <th class="px-2 py-1 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($job->generalApplications as $app)
                            <tr>
                                <td class="px-2 py-1 border">{{ $app->user?->name ?? 'N/A' }}</td>
                                <td class="px-2 py-1 border">{{ $app->user?->email ?? 'N/A' }}</td>
                                <td class="px-2 py-1 border capitalize">
                                    <span class="@if($app->status === 'pending') text-yellow-600 @elseif($app->status === 'approved') text-green-600 @else text-red-600 @endif">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="px-2 py-1 border space-x-2">
                                    @if($app->status === 'pending')
                                        <button wire:click='updateStatus({{ $app->id }}, "approved")' 
                                                onclick="console.log('General Approve clicked!'); 
                                                         console.log('General App ID:', {{ $app->id }}); 
                                                         console.log('General App Status:', '{{ $app->status }}');"
                                                class="bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700">
                                            Approve
                                        </button>
                                        <button wire:click='updateStatus({{ $app->id }}, "rejected")' 
                                                class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                                            Reject
                                        </button>
                                    @else
                                        <span class="text-gray-500">No actions</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @empty
        <p class="text-gray-500">You have not posted any jobs yet.</p>
    @endforelse
</div>

{{-- Add this JavaScript at the bottom --}}
<script>
document.addEventListener('livewire:initialized', () => {
    // Listen for Livewire events
    Livewire.on('status-updated', (event) => {
        console.log('✅ Status Updated Successfully:', event);
        console.log('Application ID:', event.applicationId);
        console.log('New Status:', event.newStatus);
    });
    
    Livewire.on('debug-event', (event) => {
        console.log('🔍 Livewire Debug:', event.message);
    });
    
    // Listen for errors
    Livewire.on('failed', (data) => {
        console.error('❌ Livewire Error:', data);
    });
    
    // Monitor all Livewire events
    Livewire.onAny((event, ...params) => {
        console.log('📡 Livewire Event:', event, params);
    });
    
    // Add click handler to monitor all approve/reject buttons
    document.addEventListener('click', (e) => {
        if (e.target.matches('[wire\\:click*="updateStatus"]')) {
            console.log('🎯 Update Status Button Clicked:', e.target);
            console.log('Wire Click Attribute:', e.target.getAttribute('wire:click'));
        }
    });
});

// Monitor network requests
const originalFetch = window.fetch;
window.fetch = function(...args) {
    console.log('🌐 Fetch Request URL:', args[0]);
    console.log('🌐 Fetch Request Method:', args[1]?.method || 'GET');
    
    // Log Livewire requests specifically
    if (args[0] && args[0].includes('/livewire/')) {
        console.log('🚀 Livewire Request Detected');
        if (args[1]?.body) {
            try {
                const body = JSON.parse(args[1].body);
                console.log('📦 Livewire Request Body:', body);
                
                // Look for updateStatus calls
                if (body.serverMemo?.data?.updates) {
                    console.log('🔄 Livewire Updates:', body.serverMemo.data.updates);
                }
            } catch (e) {
                console.log('📦 Request Body (raw):', args[1].body);
            }
        }
    }
    
    return originalFetch.apply(this, args).then(response => {
        console.log('📨 Response Status:', response.status, response.statusText);
        console.log('📨 Response URL:', response.url);
        
        // Clone response to read it without consuming it
        const clonedResponse = response.clone();
        
        clonedResponse.text().then(text => {
            try {
                const data = JSON.parse(text);
                console.log('📨 Response Data:', data);
                
                // Check for Livewire errors
                if (data.errors) {
                    console.error('❌ Livewire Response Errors:', data.errors);
                }
            } catch (e) {
                console.log('📨 Response is not JSON');
            }
        });
        
        return response;
    }).catch(error => {
        console.error('❌ Fetch Error:', error);
        throw error;
    });
};
</script>