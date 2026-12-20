<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'STOCKIFY')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-8">
        <div class="mx-auto max-w-7xl">
            @yield('content')
        </div>
    </main>
</body>
</html>
