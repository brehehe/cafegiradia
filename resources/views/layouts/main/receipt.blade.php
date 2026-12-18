<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('') }}favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('') }}favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('') }}favicon/favicon-16x16.png">
    <link rel="manifest" href="{{ asset('') }}favicon/site.webmanifest">
    <title>General Invoice - Koice</title>
    <meta name="author" content="harnishdesign.net">

    <!-- Web Fonts
======================= -->
    <link rel='stylesheet'
        href='{{ asset('assets/receipt') }}/css/css.css?family=Poppins:100,200,300,400,500,600,700,800,900'
        type='text/css'>

    <!-- Stylesheet
======================= -->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/receipt') }}/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/receipt') }}/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/receipt') }}/css/stylesheet.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
</head>

<body>
    <div class="container-fluid invoice-container">
        @yield('content')
    </div>
    @stack('scripts')
    @livewireScripts
</body>

</html>
