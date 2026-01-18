
<div class="p-4 max-w-md mx-auto space-y-2">
    <h2 class="text-lg font-bold mb-2">Notifications</h2>

    @forelse($notifications as $notification)
        <div class="border rounded p-2 flex justify-between items-center bg-white shadow-sm @if(!$notification->is_read) border-blue-400 @endif">
            <div>
                <p class="text-sm">{{ $notification->message }}</p>
                <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
            </div>
            @if(!$notification->is_read)
                <button wire:click="markAsRead({{ $notification->id }})" class="text-blue-600 text-xs px-2 py-1 border rounded hover:bg-blue-100">Mark Read</button>
            @endif
        </div>
    @empty
        <p class="text-gray-500 text-sm">No notifications yet.</p>
    @endforelse
</div>
