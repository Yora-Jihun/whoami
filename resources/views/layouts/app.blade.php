<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 min-h-screen flex flex-col">
    @include('layouts.partials.navbar')

    <!-- Main content -->
    <main class="flex-grow flex items-center justify-center min-h-screen pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="w-full bg-white dark:bg-zinc-800 border-t border-zinc-200 dark:border-zinc-700 py-8">
        <div class="text-center text-zinc-600 dark:text-zinc-400">
            <p>&copy; {{ date('Y') }} Yora Ji-hun. All rights reserved.</p>
            <p>hey this is jirrum haha  </p>
        </div>
    </footer>

    @livewireScripts
    @stack('scripts')

    @livewire('portfolio-chat')
</body>
</html>