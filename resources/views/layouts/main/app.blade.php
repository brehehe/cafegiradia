<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Giradia Cafe</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/main/css/bootstrap.min-1.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/main/css/fontawesome-1.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/main/css/animate-1.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/main/css/slick-1.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/main/css/slick-theme-1.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/main/css/magnific-popup-1.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/main/css/jquery-ui-1.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/main/css/style-1.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
    @yield('style')
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>

    <!-- body_wrap - start -->
    <div class="body_wrap">
        <div class="backtotop">
            <a href="#" class="scroll">
                <i class="far fa-arrow-up"></i>
                <i class="far fa-arrow-up"></i>
            </a>
        </div>
        @livewire('main.components.header')
        <main>
            @yield('content')
        </main>
        @livewire('main.components.footer')
    </div>
    @livewireScripts
    @stack('scripts')

    <script src="{{ asset('assets') }}/main/js/jquery.min-1.js"></script>
    <script src="{{ asset('assets') }}/main/js/bootstrap.min-1.js"></script>
    <script src="{{ asset('assets') }}/main/js/wow.min-1.js"></script>
    <script src="{{ asset('assets') }}/main/js/slick.min-1.js"></script>
    <script src="{{ asset('assets') }}/main/js/magnific-popup.min-1.js"></script>
    <script src="{{ asset('assets') }}/main/js/isotope.pkgd.min-1.js"></script>
    <script src="{{ asset('assets') }}/main/maps/api/js-1?key=AIzaSyDk2HrmqE4sWSei0XdKGbOMOHN3Mm2Bf-M&ver=2.1.6"></script>
    <script src="{{ asset('assets') }}/main/js/gmaps.min-1.js"></script>
    <script src="{{ asset('assets') }}/main/js/jquery-ui-1.js"></script>
    <script src="{{ asset('assets') }}/main/js/mCustomScrollbar-1.js"></script>
    <script src="{{ asset('assets') }}/main/js/main-1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script type="text/javascript">
        function showPassword() {
            var x = document.getElementById("password");
            var i = document.getElementById("changeicon");

            if (x.type === "password") {
                i.setAttribute("class", "fa fa-eye");
                x.type = "text";
            } else {
                i.setAttribute("class", "fa fa-eye-slash");
                x.type = "password";
            }
        }

        window.livewire.on("Popup", () => {
            $('#modal').modal('hide');
            $('#cek').modal('hide');
        });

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
</body>

</html>
