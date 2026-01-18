
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Job Application Review</h1>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-4 py-3">Applicant</th>
                    <th class="px-4 py-3">Job</th>
                    <th class="px-4 py-3">Location</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($applications as $application)
                    <tr>
                        <td class="px-4 py-3">{{ $application->user->name }}</td>
                        <td class="px-4 py-3">{{ $application->job->title }}</td>
                        <td class="px-4 py-3">{{ $application->job->location }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded
                                @if($application->status === 'approved') bg-green-100 text-green-600
                                @elseif($application->status === 'rejected') bg-red-100 text-red-600
                                @else bg-yellow-100 text-yellow-600 @endif">
                                {{ ucfirst($application->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 space-x-2">
                            @if($application->status !== 'approved')
                                <button
                                    wire:click="approve({{ $application->id }})"
                                    class="text-green-600 hover:underline">
                                    Approve
                                </button>
                            @endif

                            @if($application->status !== 'rejected')
                                <button
                                    wire:click="reject({{ $application->id }})"
                                    class="text-red-600 hover:underline">
                                    Reject
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
