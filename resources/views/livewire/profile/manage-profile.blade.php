

<div class="max-w-xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">My Profile</h2>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-700 p-2 mb-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="updateProfile">
        <div class="mb-4">
            <label class="block font-semibold mb-1">Skills</label>
            <textarea wire:model="skills" class="w-full border rounded p-2"
                placeholder="e.g. Rice planting, harvesting, fertilizer application"></textarea>
            @error('skills') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Experience</label>
            <textarea wire:model="experience" class="w-full border rounded p-2"
                placeholder="Years of experience or past farm work"></textarea>
            @error('experience') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Location</label>
            <input type="text" wire:model="location" class="w-full border rounded p-2"
                placeholder="Barangay / Municipality">
            @error('location') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Save Profile
        </button>
    </form>
</div>
