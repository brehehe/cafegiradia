<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Admin Panel</title>
    <meta name="author" content="Gcafe Pos">
    <meta name="robots" content="noindex, nofollow">
    <!-- FAVICON -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <!-- CSS -->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v6.0.0-beta2/css/all.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" id="css-main" href="{{ asset('assets/admin/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin') }}/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css">
    <link rel="stylesheet" href="{{ asset('') }}assets/admin/js/plugins/flatpickr/flatpickr.min.css">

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
    <div id="page-container" @auth
        class="sidebar-o enable-page-overlay side-scroll page-header-fixed side-trans-enabled page-header-dark" @endauth>
        @auth
            @livewire('superadmin.components.navigation')
            @livewire('superadmin.components.header')
        @endauth
        <main id="main-container">
            @yield('content')
        </main>
        @auth
            <footer id="page-footer" class="bg-body-light">
                <div class="py-0 content">
                    <div class="row fs-sm">
                        <div class="mb-1 text-center col-sm-6 order-sm-2 mb-sm-0 text-sm-end">
                            Crafted with <i class="fa fa-heart text-danger"></i> by <a class="fw-semibold"
                                href="https://mediatama.info" target="_blank">MKS</a>
                        </div>
                        <div class="text-center col-sm-6 order-sm-1 text-sm-start">
                            <a class="fw-semibold" href="/admin">Admin Panel</a> &copy; {{ now()->year }}
                        </div>
                    </div>
                </div>
            </footer>
        @endauth
    </div>
    @livewireChartsScripts
    @livewireScripts
    <script src="{{ asset('assets/admin/js/scripts.js') }}"></script>
    <script src="{{ asset('assets/admin/js/lib/jquery.min.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <script src="{{ asset('') }}assets/admin/js/plugins/flatpickr/flatpickr.min.js"></script>
    <script src="{{ asset('assets/admin') }}/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
    <script>
        Dashmix.helpersOnLoad(['js-flatpickr', 'jq-datepicker']);
    </script>
    @stack('scripts')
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
            $('#view').modal('hide');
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
