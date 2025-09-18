<h2>Activity Log</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>User</th>
        <th>Aktivitas</th>
        <th>IP</th>
        <th>Waktu</th>
    </tr>
    @foreach($logs as $log)
    <tr>
        <td>{{ $log->user->nama ?? 'Guest' }}</td>
        <td>{{ $log->activity }}</td>
        <td>{{ $log->ip_address }}</td>
        <td>{{ $log->created_at }}</td>
    </tr>
    @endforeach
</table>

{{ $logs->links() }}
