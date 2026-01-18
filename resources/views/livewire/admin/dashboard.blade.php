<div class="p-6">
    <!-- Dashboard Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
       <!-- <p class="text-gray-600 mt-2">Welcome back, {{ auth()->user()->name }}! Here's what's happening with your application.</p> -->
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users Card -->
        <div class="bg-white rounded-lg shadow p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\User::count() }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 3.75l-4.5-4.5-4.5 4.5" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500">
                    <span class="text-green-600 font-medium">+{{ \App\Models\User::whereDate('created_at', today())->count() }}</span> new today
                </span>
            </div>
        </div>

        <!-- Total Jobs Card -->
        <div class="bg-white rounded-lg shadow p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Jobs</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Jab::count() }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500">
                    <span class="text-blue-600 font-medium">{{ \App\Models\Jab::where('status', 'open')->count() }}</span> open jobs
                </span>
            </div>
        </div>

        <!-- Total Applications Card -->
        <div class="bg-white rounded-lg shadow p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Applications</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\JobApplication::count() }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500">
                    <span class="text-yellow-600 font-medium">{{ \App\Models\JobApplication::where('status', 'pending')->count() }}</span> pending review
                </span>
            </div>
        </div>

        <!-- Recent Activity Card -->
        <div class="bg-white rounded-lg shadow p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Recent Logins</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\LoginLog::whereDate('logged_in_at', today())->count() }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500">
                    <span class="text-green-600 font-medium">{{ \App\Models\LoginLog::whereNull('logged_out_at')->count() }}</span> active now
                </span>
            </div>
        </div>
    </div>

    <!-- Charts and Detailed Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Application Status Chart -->
        <div class="bg-white rounded-lg shadow p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Application Status</h2>
            <div class="space-y-4">
                @php
                    $totalApplications = \App\Models\JobApplication::count();
                    $pending = \App\Models\JobApplication::where('status', 'pending')->count();
                    $approved = \App\Models\JobApplication::where('status', 'approved')->count();
                    $rejected = \App\Models\JobApplication::where('status', 'rejected')->count();
                @endphp
                
                <!-- Pending -->
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-yellow-600">Pending</span>
                        <span class="text-sm font-medium text-gray-700">{{ $pending }} ({{ $totalApplications > 0 ? round(($pending/$totalApplications)*100) : 0 }}%)</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-yellow-400 h-2.5 rounded-full" style="width: {{ $totalApplications > 0 ? ($pending/$totalApplications)*100 : 0 }}%"></div>
                    </div>
                </div>
                
                <!-- Approved -->
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-green-600">Approved</span>
                        <span class="text-sm font-medium text-gray-700">{{ $approved }} ({{ $totalApplications > 0 ? round(($approved/$totalApplications)*100) : 0 }}%)</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-green-500 h-2.5 rounded-full" style="width: {{ $totalApplications > 0 ? ($approved/$totalApplications)*100 : 0 }}%"></div>
                    </div>
                </div>
                
                <!-- Rejected -->
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-red-600">Rejected</span>
                        <span class="text-sm font-medium text-gray-700">{{ $rejected }} ({{ $totalApplications > 0 ? round(($rejected/$totalApplications)*100) : 0 }}%)</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-red-500 h-2.5 rounded-full" style="width: {{ $totalApplications > 0 ? ($rejected/$totalApplications)*100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow p-6 border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800">Recent Users</h2>
                <a href="{{ route('admin.users') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="space-y-4">
                @foreach(\App\Models\User::latest()->limit(5)->get() as $user)
                    <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                <span class="font-bold text-gray-600">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                            <div class="ml-3">
                                <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-2 py-1 text-xs rounded 
                                @if($user->role === 'admin') bg-purple-100 text-purple-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                            <p class="text-xs text-gray-400 mt-1">{{ $user->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.users') }}" 
               class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg mr-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 3.75l-4.5-4.5-4.5 4.5" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Manage Users</h3>
                    <p class="text-sm text-gray-500">View and manage user accounts</p>
                </div>
            </a>
            
            <a href="{{ route('admin.jobs') }}" 
               class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow flex items-center">
                <div class="p-3 bg-green-100 rounded-lg mr-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Manage Jobs</h3>
                    <p class="text-sm text-gray-500">View and manage job postings</p>
                </div>
            </a>
            
            <a href="{{ route('admin.applications') }}" 
               class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg mr-4">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Manage Applications</h3>
                    <p class="text-sm text-gray-500">Review job applications</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activity Table -->
    <div class="bg-white rounded-lg shadow border border-gray-100">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Recent Activity</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $recentActivities = collect();
                        
                        // Recent logins
                        $recentLogins = \App\Models\LoginLog::with('user')
                            ->latest()
                            ->limit(5)
                            ->get()
                            ->map(function($log) {
                                return (object) [
                                    'user' => $log->user,
                                    'activity' => 'User login',
                                    'time' => $log->logged_in_at,
                                    'type' => 'login'
                                ];
                            });
                        
                        // Recent job postings
                        $recentJobs = \App\Models\Jab::with('user')
                            ->latest()
                            ->limit(5)
                            ->get()
                            ->map(function($job) {
                                return (object) [
                                    'user' => $job->user,
                                    'activity' => 'Posted job: ' . $job->title,
                                    'time' => $job->created_at,
                                    'type' => 'job'
                                ];
                            });
                        
                        // Recent applications
                        $recentApplications = \App\Models\JobApplication::with(['user', 'job'])
                            ->latest()
                            ->limit(5)
                            ->get()
                            ->map(function($app) {
                                return (object) [
                                    'user' => $app->user,
                                    'activity' => 'Applied to: ' . ($app->job->title ?? 'Unknown Job'),
                                    'time' => $app->created_at,
                                    'type' => 'application'
                                ];
                            });
                        
                        // Merge and sort by time
                        $recentActivities = $recentLogins->merge($recentJobs)->merge($recentApplications)
                            ->sortByDesc('time')
                            ->take(5);
                    @endphp
                    
                    @forelse($recentActivities as $activity)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-sm font-bold text-gray-600">
                                            {{ strtoupper(substr($activity->user->name ?? 'U', 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $activity->user->name ?? 'Unknown' }}</div>
                                        <div class="text-sm text-gray-500">{{ $activity->user->email ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $activity->activity }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $activity->time->format('M d, Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $activity->time->format('h:i A') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if($activity->type === 'login') bg-blue-100 text-blue-800
                                    @elseif($activity->type === 'job') bg-green-100 text-green-800
                                    @else bg-purple-100 text-purple-800 @endif">
                                    {{ ucfirst($activity->type) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p>No recent activity found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- System Info -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-4 border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-2">System Status</h3>
            <div class="flex items-center">
                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                <span class="text-sm text-gray-600">All systems operational</span>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-2">Database</h3>
            <div class="text-sm text-gray-600">
                @php
                    $tables = ['users', 'jabs', 'job_applications', 'notifications', 'login_logs'];
                    $totalRecords = 0;
                    foreach ($tables as $table) {
                        try {
                            $totalRecords += \DB::table($table)->count();
                        } catch (\Exception $e) {
                            // Table might not exist
                        }
                    }
                @endphp
                {{ number_format($totalRecords) }} total records
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-2">Last Updated</h3>
            <div class="text-sm text-gray-600">{{ now()->format('F j, Y \a\t g:i A') }}</div>
        </div>
    </div>
</div>