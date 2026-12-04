<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Course Catalog')</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; line-height: 1.6;">
    <header style="border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 25px;">
        <a href="{{ route('courses.index') }}" style="text-decoration: none; color: #111; font-size: 1.5rem; font-weight: bold;">
            University Course Catalog
        </a>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>