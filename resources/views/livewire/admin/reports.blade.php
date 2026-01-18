
<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold">Admin Reports Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="font-semibold text-gray-700">Total Users</h2>
            <p class="text-2xl font-bold">{{ $totalUsers }}</p>
            <p class="text-sm text-gray-500">Admins: {{ $totalAdmins }}</p>
        </div>

        
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="font-semibold text-gray-700">Jobs</h2>
            <p class="text-2xl font-bold">{{ $totalJobs }}</p>
            <p class="text-sm text-gray-500">
                Approved: {{ $approvedJobs }} | Rejected: {{ $rejectedJobs }} | Pending: {{ $pendingJobs }}
            </p>
        </div>

       
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="font-semibold text-gray-700">Applications</h2>
            <p class="text-2xl font-bold">{{ $totalApplications }}</p>
            <p class="text-sm text-gray-500">
                Approved: {{ $approvedApplications }} | Rejected: {{ $rejectedApplications }} | Pending: {{ $pendingApplications }}
            </p>
        </div>

    </div>
</div>

