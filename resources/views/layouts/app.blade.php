<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'My App')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <nav>
        @include('components.navbar')
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

</body>
</html>
