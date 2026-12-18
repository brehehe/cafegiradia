<div wire:ignore>
    <livewire:main.menu.header>
    <section class="breadcrumb_section text-uppercase"
        style="background-image: url({{ asset('assets/main') }}/images/breadcrumb/breadcrumb_bg_01-1.jpg);">
        <div class="container">
            <h1 class="text-white page_title wow fadeInUp" data-wow-delay=".1s">Menu {{ $toko->nama_toko }}</h1>
            <ul class="breadcrumb_nav ul_li wow fadeInUp" data-wow-delay=".2s">
                <li><a href="/{{ $type }}"><i class="fas fa-home"></i> Home</a></li>
                <li>Menu</li>
            </ul>
        </div>
        <div class="breadcrumb_icon_wrap">
            <div class="container">
                <div class="breadcrumb_icon wow fadeInUp" data-wow-delay=".3s">
                    <img src="{{ asset('assets/main') }}/images/feature/icon_01-1.png" alt="icon_not_found">
                    <span class="bg_shape"></span>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb_section - end
    ================================================== -->

    <!-- shop_section - start
        ================================================== -->
    <section class="shop_section sec_ptb_120 bg_default_gray">
        <div class="container">

            <livewire:main.menu.detail>

        </div>
    </section>
</div>
