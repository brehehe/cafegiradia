<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Masjid Baitul Khaliq</title>
    <link rel="canonical" href="{{ url()->full() }}">
    <meta name="author" content="PT Mediatama Kreatif Solusindo">
    <meta name="keywords" content="Masjid, Islam, Baitul Khaliq, Masjid Baitul Khaliq, Muslim, Muslimah, Mosque, Surabaya, Indonesia, Medokan Ayu, Rungkut">
    <meta name="description" content="Masjid adalah rumah tempat ibadah umat Islam atau Muslim. Masjid artinya tempat sujud, sebutan lain yang berkaitan dengan masjid di Indonesia adalah musala, langgar atau surau. Istilah tersebut diperuntukkan bagi bangunan menyerupai masjid yang tidak digunakan untuk salat Jumat, iktikaf, dan umumnya berukuran kecil. Selain digunakan sebagai tempat ibadah, masjid juga merupakan pusat kehidupan komunitas muslim.">
    <meta name="msapplication-TileImage" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:url" content="{{ url()->full() }}">
    <meta property="og:site_name" content="Masjid Baitul Khaliq">
    <meta property="og:title" content="Masjid Baitul Khaliq">
    <meta property="og:type" content="website">
    <meta property="og:description" content="Masjid adalah rumah tempat ibadah umat Islam atau Muslim. Masjid artinya tempat sujud, sebutan lain yang berkaitan dengan masjid di Indonesia adalah musala, langgar atau surau. Istilah tersebut diperuntukkan bagi bangunan menyerupai masjid yang tidak digunakan untuk salat Jumat, iktikaf, dan umumnya berukuran kecil. Selain digunakan sebagai tempat ibadah, masjid juga merupakan pusat kehidupan komunitas muslim.">
    <meta property="og:image" itemprop="image" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:url" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="300">
    <meta property="og:image:height" content="300">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/main/css/vendor.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/main/vendor/bootstrap-icons/font/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/main/vendor/aos/dist/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/main/css/theme.min.css?v=1.0') }}">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v6.0.0-beta2/css/all.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style type="text/css">
    .card-body.scroll {
        max-height: calc(55vh - 149px);
        overflow-y: auto;
    }

    .form-check-label {
        color: #1e2022;
    }

    img {
        pointer-events: none;
    }

    .position-relative.dashboard {
        bottom: 20%;
        left: 10%;
    }

    .mosque-color {
        color: #134D87;
    }

    @media only screen and (max-width: 600px) {
        .position-relative.dashboard {
            bottom: initial !important;
            left: initial !important;
        }
    }

    </style>
    @livewireStyles
</head>

<body onload="startTime()">
    @livewire('main.components.header')
    <main id="content">
        <div class="d-flex content-space-t-1">
            <div class="container d-flex align-items-center vh-100">
                <div class="w-sm-75 w-lg-50 text-center mx-sm-auto">
                    <div class="mb-7">
                        <img class="img-fluid" src="{{ asset('assets/main/img/illustrations/think.png') }}" alt="SVG Illustration">
                    </div>
                    <h1 class="h2">Under Construction 🚧</h1>
                    <p>Kami mohon maaf atas ketidaknyamanan ini, tetapi website saat ini sedang dalam pengembangan terencana. Pantau terus yaa!</p>
                </div>
            </div>
        </div>
    </main>
    @livewire('main.components.footer')
    <a class="js-go-to go-to position-fixed" href="javascript:;" style="visibility: hidden;" data-hs-go-to-options='{
       "offsetTop": 700,
       "position": {
         "init": {
           "right": "2rem"
         },
         "show": {
           "bottom": "2rem"
         },
         "hide": {
           "bottom": "-2rem"
         }
       }
     }'>
        <i class="bi-chevron-up"></i>
    </a>
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('assets/main/js/vendor.min.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/aos/dist/aos.js') }}"></script>
    <script src="{{ asset('assets/main/js/theme.min.js') }}"></script>
    <script>
    (function() {
        // INITIALIZATION OF HEADER
        // =======================================================
        new HSHeader('#header').init()


        // INITIALIZATION OF MEGA MENU
        // =======================================================
        new HSMegaMenu('.js-mega-menu', {
            desktop: {
                position: 'left'
            }
        })


        // INITIALIZATION OF SHOW ANIMATIONS
        // =======================================================
        new HSShowAnimation('.js-animation-link')


        // INITIALIZATION OF BOOTSTRAP VALIDATION
        // =======================================================
        HSBsValidation.init('.js-validate', {
            onSubmit: data => {
                data.event.preventDefault()
                alert('Submited')
            }
        })


        // INITIALIZATION OF BOOTSTRAP DROPDOWN
        // =======================================================
        HSBsDropdown.init()


        // INITIALIZATION OF GO TO
        // =======================================================
        new HSGoTo('.js-go-to')


        // INITIALIZATION OF AOS
        // =======================================================
        AOS.init({
            duration: 650,
            once: true
        });


        // INITIALIZATION OF SWIPER
        // =======================================================
        let activeIndex = 0
        var sliderMain = new Swiper('.js-swiper-main', {
            effect: 'fade',
            autoplay: false,
            disableOnInteraction: true,
            loop: true,
            navigation: {
                nextEl: '.js-swiper-main-button-next',
                prevEl: '.js-swiper-main-button-prev',
            }
        })

        // Clients
        var swiper = new Swiper('.js-swiper-clients', {
            slidesPerView: 2,
            breakpoints: {
                380: {
                    slidesPerView: 3,
                    spaceBetween: 15,
                },
                768: {
                    slidesPerView: 4,
                    spaceBetween: 15,
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 15,
                },
            },
        });

        // Card Grid
        var swiper = new Swiper('.js-swiper-card-blocks', {
            slidesPerView: 1,
            pagination: {
                el: '.js-swiper-card-blocks-pagination',
                dynamicBullets: true,
                clickable: true,
            },
            breakpoints: {
                620: {
                    slidesPerView: 2,
                    spaceBetween: 15,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 15,
                },
            },
        });
    })()

    function startTime() {
        const today = new Date();
        let h = today.getHours();
        let m = today.getMinutes();
        let s = today.getSeconds();
        m = checkTime(m);
        s = checkTime(s);
        document.getElementById('waktu').innerHTML = h + ":" + m + ":" + s + " <b>WIB</b>";
        setTimeout(startTime, 1000);
    }

    function checkTime(i) {
        if (i < 10) { i = "0" + i }; // add zero in front of numbers < 10
        return i;
    }

    HSCore.components.HSTyped.init('.js-typedjs')

    </script>
    @stack('scripts')
</body>

</html>
