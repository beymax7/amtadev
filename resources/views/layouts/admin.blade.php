<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- font aweson --}}
    <script src="https://kit.fontawesome.com/985a15aa2f.js" crossorigin="anonymous"></script>
    {{-- font aweson --}}

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- iconos --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/fontawesome-free/css/all.min.css') }}">
    <!-- Scripts -->
    @wireUiScripts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>

<body class="font-sans antialiased" x-data="{
    sidebarOpen: false
}">


    @include('layouts.partials.admin.sidebar')
    @include('layouts.partials.admin.navigation')

    <div class="p-4 sm:ml-64">
        <div>

            {{ $slot }}

        </div>
    </div>
    {{-- @include('layouts.partials.admin.footer') --}}

    @stack('modals')

    @livewireScripts


</body>


</html>
