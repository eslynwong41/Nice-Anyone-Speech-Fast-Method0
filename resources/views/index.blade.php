<!DOCTYPE html>
<html>
<head>
    <title>Unread Announcements</title>
</head>
<body>

<h2>Unread Announcements</h2>

@if($logs->count() == 0)
    <p>No unread announcements 🎉</p>
@endif

<ul>
    @foreach($logs as $log)
        <li>
            <strong>{{ $log->announcement->type }}</strong>
            - {{ $log->announcement->description }}
        </li>
    @endforeach
</ul>

</body>
</html>
