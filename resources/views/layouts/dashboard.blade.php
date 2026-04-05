<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('tasks.index') }}">Task Manager</a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('tasks.index') }}">Tasks</a>
                <a class="nav-link" href="{{ route('tasks.create') }}">Create Task</a>
                <a class="nav-link" href="{{ route('tasks.trashed') }}">Trashed</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @include('partials.flash')
        @yield('content')
    </div>
</body>
</html>