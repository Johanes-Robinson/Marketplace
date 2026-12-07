<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="@yield('body-class', 'bg-binus-gradient min-h-screen text-gray-800')">
    @yield('content')

    @stack('scripts')
</body>
</html>
