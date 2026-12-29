<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Autentikasi' }} | {{ get_option('nama_situs', 'Toko Online') }}</title>
    <link rel="shortcut icon" href="{{ get_option('icon_situs', asset('assets/image/icon-2.png')) }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ get_option('icon_situs', asset('assets/image/icon-2.png')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}?ver={{ fileatime(public_path('assets/css/auth.css')) }}">
</head>
<body class="autentikasi {{ $class ?? '' }}">
    <main id="main" class="main">
        @include('components.alert')
        @yield('content')
    </main>
    @stack('custom-js')
</body>
</html>