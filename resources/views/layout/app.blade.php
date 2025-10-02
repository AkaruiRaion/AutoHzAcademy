<!DOCTYPE html>
<html lang="ru" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>АвтоHz Академия</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon">
    <!-- Предзагрузка скриптов -->
    <link rel="preload" href="{{ asset('assets/js/main.js') }}" as="script">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.js" as="script">
</head>

<body>
    @include('components.header') 
    <div class="body_margin">
        @yield('content')
    </div>
    @include('components.footer')

    @if (session('success'))
        <div class="alert auto-close">
            {{ session('success') }}
        </div>
    @endif
    <!-- Скрипты с defer в конце body -->
    <script src="{{ asset('assets/js/main.js') }}" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.js" defer></script>
</body>

</html>
