<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Campus Events</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="menu">
        <div class="container">
            <span class="site-name">LIMU Campus Events</span>
            <a href="{{ route('events.index') }}" @class(['active' => request()->routeIs('events.*')])>Events</a>
            <a href="{{ route('categories.index') }}" @class(['active' => request()->routeIs('categories.*')])>Categories</a>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <p class="flash flash-success">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="flash flash-error">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="container signature">
        Made by <span>Ahmad Ibrahim El Mufti</span>
    </footer>
</body>
</html>
