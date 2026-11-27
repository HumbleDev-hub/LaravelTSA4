<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Completed</title>
</head>
<body>
    <h2>Task Completed</h2>

    <p>The following task has been marked as done:</p>

    <p>
        <strong>{{ $task->title }}</strong>
    </p>

    <p>
        Completed at:
        {{ $task->updated_at->format('F j, Y g:i A') }}
    </p>

    <p>
        This is an automatic notification from LaravelTSA4.
    </p>
</body>
</html>