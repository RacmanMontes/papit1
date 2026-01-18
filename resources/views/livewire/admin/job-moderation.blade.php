
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Job Moderation</h1>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-4 py-3">Job Title</th>
                    <th class="px-4 py-3">Posted By</th>
                    <th class="px-4 py-3">Wage</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($jobs as $job)
                    <tr>
                        <td class="px-4 py-3">{{ $job->title }}</td>
                        <td class="px-4 py-3">{{ $job->user->name ?? 'Unknown' }}</td>
                        <td class="px-4 py-3">{{ $job->wage }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded
                                @if($job->status === 'approved') bg-green-100 text-green-600
                                @elseif($job->status === 'rejected') bg-red-100 text-red-600
                                @else bg-yellow-100 text-yellow-600 @endif">
                                {{ ucfirst($job->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 space-x-2">
                            @if($job->status !== 'approved')
                                <button
                                    wire:click="approve({{ $job->id }})"
                                    class="text-green-600 hover:underline">
                                    Approve
                                </button>
                            @endif

                            @if($job->status !== 'rejected')
                                <button
                                    wire:click="reject({{ $job->id }})"
                                    class="text-yellow-600 hover:underline">
                                    Reject
                                </button>
                            @endif

                            <button
                                wire:click="delete({{ $job->id }})"
                                class="text-red-600 hover:underline">
                                Delete
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
