
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">User Login Logs</h1>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">IP Address</th>
                    <th class="px-4 py-3">User Agent</th>
                    <th class="px-4 py-3">Login Time</th>
                    <th class="px-4 py-3">Logout Time</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($logs as $log)
                    <tr>
                        <td class="px-4 py-3">{{ $log->user->name }}</td>
                        <td class="px-4 py-3">{{ $log->ip_address }}</td>
                        <td class="px-4 py-3">{{ $log->user_agent }}</td>
                        <td class="px-4 py-3">{{ $log->logged_in_at }}</td>
                        <td class="px-4 py-3">{{ $log->logged_out_at ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</div>
