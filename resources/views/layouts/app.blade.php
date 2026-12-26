<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{$pageTitle ?? 'SuroFood' - Surabaya Food Rescue' }}</title>
        @vite('resources/sass/app.scss')
        @stack('styles')
    </head>
    <body class="bg-light">
        @include('layouts.navbar')

        <main class="container py-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                     <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                     <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>

        @vite('resources/js/app.js')
        @stack('scripts')
    </body>
</html>

