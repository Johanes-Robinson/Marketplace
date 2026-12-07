<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md glass-card p-8 sm:p-10 rounded-[2.5rem]">
        {{ $slot }}
    </div>
</body>
</html>
