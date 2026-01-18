
<div class="p-6 max-w-4xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold mb-4">My Job Posts</h1>

    @if(session()->has('message'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="space-y-4">
        @foreach($jobs as $job)
            <div class="border rounded p-4 shadow hover:shadow-md transition">
                @if($editingJobId === $job->id)
                    <div class="space-y-2">
                        <input type="text" wire:model.defer="title" class="w-full border px-3 py-2 rounded" />
                        <textarea wire:model.defer="description" class="w-full border px-3 py-2 rounded"></textarea>
                        <select wire:model.defer="job_type" class="w-full border px-3 py-2 rounded">
                            @foreach($jobTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                        <div class="grid grid-cols-2 gap-4">
                            <input type="date" wire:model.defer="start_date" class="border px-3 py-2 rounded" />
                            <input type="date" wire:model.defer="end_date" class="border px-3 py-2 rounded" />
                        </div>
                        <input type="number" wire:model.defer="wage" class="w-full border px-3 py-2 rounded" />

                        <div class="flex space-x-2 mt-2">
                            <button wire:click="update" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
                            <button wire:click="resetEditing" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Cancel</button>
                        </div>
                    </div>
                @else
                    <h2 class="text-lg font-semibold">{{ $job->title }}</h2>
                    <p class="text-sm text-gray-500">{{ $job->job_type }} | {{ $job->start_date }} - {{ $job->end_date ?? 'N/A' }}</p>
                    <p class="mt-2 text-gray-700">{{ Str::limit($job->description, 100) }}</p>
                    <p class="mt-2 font-medium">Wage: ₱{{ number_format($job->wage,2) }}</p>

                    <div class="flex space-x-2 mt-2">
                        <button wire:click="edit({{ $job->id }})" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit</button>
                        <button wire:click="delete({{ $job->id }})" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Delete</button>
                    </div>
                @endif
            </div>
        @endforeach

        @if($jobs->isEmpty())
            <p class="text-gray-500">You have not posted any jobs yet.</p>
        @endif
    </div>
</div>
