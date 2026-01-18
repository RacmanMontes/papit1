<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">User Management</h1>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($users as $user)
                    <tr>
                        <td class="px-4 py-3">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs
                                {{ $user->is_admin ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                                {{ $user->is_admin ? 'Admin' : 'User' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 space-x-3">
                            <button
                                wire:click="toggleAdmin({{ $user->id }})"
                                class="text-blue-600 hover:underline">
                                Toggle Role
                            </button>

                            @if($user->id !== auth()->id())
                                <button
                                    wire:click="deleteUser({{ $user->id }})"
                                    class="text-red-600 hover:underline">
                                    Delete
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
