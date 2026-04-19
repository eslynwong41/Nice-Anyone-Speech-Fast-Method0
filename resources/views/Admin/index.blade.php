<!DOCTYPE html>
<html>
<head>
    <title>Admin - Announcement Logs</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f5f5f5; }
        .read { color: green; font-weight: bold; }
        .unread { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h2>Announcement Logs (Admin Panel)</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<hr>

{{-- MARK AS READ FORM --}}
<h3>Mark Announcement as Read</h3>

<form method="POST" action="/admin/announcement-logs/read">
    @csrf
    @method('PATCH')

    <label>User:</label>
    <select name="user_id" required>
        <option value="">-- Select User --</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
    </select>

    <label>Announcement:</label>
    <select name="announcement_id" required>
        <option value="">-- Select Announcement --</option>
        @foreach($announcements as $a)
            <option value="{{ $a->id }}">
                {{ $a->description }}
            </option>
        @endforeach
    </select>

    <button type="submit">Mark as Read</button>
</form>

<hr>

{{-- LOG TABLE --}}
<h3>All Announcement Logs</h3>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Announcement Description</th>
            <th>Type</th>
            <th>Language</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>

                {{-- USER NAME --}}
                <td>{{ $log->user->name ?? '-' }}</td>

                {{-- LINKED ANNOUNCEMENT DESCRIPTION --}}
                <td>
                    {{ $log->announcement->description ?? '-' }}
                </td>

                {{-- TYPE --}}
                <td>{{ $log->announcement->type ?? '-' }}</td>

                {{-- LANGUAGE --}}
                <td>{{ $log->announcement->language ?? '-' }}</td>

                {{-- STATUS --}}
                <td>
                    @if($log->status)
                        <span class="read">Read</span>
                    @else
                        <span class="unread">Unread</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
