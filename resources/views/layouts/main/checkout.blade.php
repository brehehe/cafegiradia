<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="Giradia Cafe">
    <meta name="keywords"
        content="Giradia Cafe, Giradia, Cafe, Giradia Surabya, Giradia Madiun, ISP, Internter Service Provider">
    <meta name="author" content="creative-wp">
    <title>Giradia Cafe</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('') }}favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('') }}favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('') }}favicon/favicon-16x16.png">
    <link rel="manifest" href="{{ asset('') }}favicon/site.webmanifest">

    <link
        href="https://fonts.googleapis.com/css2?family=Herr+Von+Muellerhoff&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Aguafina+Script&family=Poppins:wght@300;400;500;600;700&family=Oswald:wght@300;400;700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/magnific-popup.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/swiper.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/pagepilling.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/magnific-popup.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/simple-scrollbar.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/datepicker.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/fontawesome.all.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/icomoon.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/email-popup.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/style.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/main/css/color/color-one.css">

    <script src="{{ asset('assets') }}/main/js/modernizr.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* WhatsApp Button */

        .whatsApp {
            color: white;
            bottom: 30px;
            display: block;
            height: 50px;
            line-height: 50px;
            position: fixed;
            right: 90px;
            text-align: center;
            width: 50px;
            border-radius: 0;
            -webkit-transition: all 0.3s;
            transition: all 0.3s;
            z-index: 999;
            font-size: 20px;
            border-radius: 5px;
            background-color: whitesmoke;
            border-radius: 50%;
        }

        .whatsApp:hover {
            color: white !important;
            opacity: 0.9;
        }

        .whatsApp.btn-show {
            opacity: 1;
            -webkit-transform: translateY(0);
            transform: translateY(0);
        }

        .whatsApp.btn-hide {
            opacity: 0;
            -webkit-transform: translateY(40px);
            transform: translateY(40px);
        }

        .icon-paper-bag {
            color: black;
        }

        .my-whatsApp {
            margin-top: 16px;
        }

    </style>
    @livewireStyles
</head>

<body>

    <div class="site-content">
        @livewire('main.components.header1')
        @yield('content')
        @livewire('main.components.footer1')
    </div>
    @livewireScripts
    <!-- Javascript -->
    <script src="{{ asset('assets') }}/main/js/jquery.js"></script>
    <script src="{{ asset('assets') }}/main/js/popper.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/imagesloaded.pkgd.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/jquery.validate.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/theia-sticky-sidebar.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/ResizeSensor.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/owl.carousel.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/swiper.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/pagepilling.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/jarallax.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/masonry.pkgd.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/jquery.fitvids.js"></script>
    <script src="{{ asset('assets') }}/main/js/jquery.magnific-popup.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/simple-scrollbar.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/scrolla.jquery.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/wan-spinner.js"></script>
    <script src="{{ asset('assets') }}/main/js/jquery.nice-select.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/kinetic.js"></script>
    <script src="{{ asset('assets') }}/main/js/jquery.final-countdown.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/datepicker.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/email-popup.js"></script>
    <script src="{{ asset('assets') }}/main/js/main.js"></script>
    <!-- main-js -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'bottom-right',
            showConfirmButton: false,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        window.addEventListener('alert', ({
            detail: {
                type,
                message,
                timer
            }
        }) => {
            Toast.fire({
                icon: type,
                title: message,
                timer: timer
            })
        });
    </script>
    @stack('scripts')
</body>

</html>
