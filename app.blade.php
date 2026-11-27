<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Course List') | Online Course Management System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('courses.index') }}">Online Course Management System</a>
        <nav>
            <a href="{{ route('courses.index') }}">Courses</a>
            <a href="{{ route('courses.create') }}">+ Add Course</a>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">Harshita Sisodiya &middot; 92400527365 &middot; Milestone 2</footer>
</body>
</html>
