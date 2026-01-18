
<div class="p-6 max-w-3xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold mb-4">Set Your Availability</h1>

    @if(session()->has('message'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-6">

        @foreach($days as $day)
            <div>
                <h2 class="font-semibold text-gray-700">{{ $day }}</h2>
                <div class="flex space-x-4 mt-2">
                    @foreach($slots as $slot)
                        <label class="inline-flex items-center space-x-2">
                            <input type="checkbox" wire:click="toggleAvailability('{{ $day }}', '{{ $slot }}')" 
                                @if(isset($availability[$day]) && in_array($slot, $availability[$day])) checked @endif>
                            <span>{{ $slot }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Availability
        </button>
    </form>
</div>
