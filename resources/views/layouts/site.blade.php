{{-- Faili hii inaweka HTML shell, fonti na partials za kila ukurasa. --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="@yield('meta_description', __('home.description'))">
    <title>@yield('title', __('home.title'))</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#juu">{{ __('common.skip_to_content') }}</a>
    @include('partials.header')
    <main id="juu">
        @yield('content')
    </main>
    @include('partials.footer')
    @include('partials.whatsapp-button')
</body>
</html>
