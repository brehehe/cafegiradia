<div wire:ignore.self>
    <footer class="footer_section text-white deco_wrap"
        style="background: #333333; background-image: url({{ asset('assets') }}/main/images/backgrounds/bg_05-1.png);">
        <div class="overlay"></div>
        <div class="footer_widget_area">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 col-md-6 col-sm-7">
                        <div class="footer_subscribe_form text-center">
                            <h2 class="form_title text-uppercase wow fadeInUp" data-wow-delay=".1s">Giradia Cafe</h2>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-lg-between">
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="footer_widget footer_about wow fadeInUp" data-wow-delay=".1s">
                            <div class="brand_logo">
                                <a class="brand_link" href="index_1-1.html">
                                    <img src="{{ asset('assets/images/aaa-putih.png') }}"
                                        style="width: 201px; height: 52;"
                                        srcset="{{ asset('assets/images/aaa-putih.png') }} 2x" alt="logo_not_found">
                                </a>
                            </div>

                            <p>
                                {{ $konfig->deskripsi ?? '' }}
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="footer_widget footer_contact wow fadeInUp" data-wow-delay=".2s">
                            <h3 class="footer_widget_title text-uppercase">Contact us</h3>
                            <ul class="ul_li_block">
                                <li><strong class="text-uppercase">Adress:</strong> {{ $konfig->alamat ?? '' }}
                                </li>
                                <li><strong class="text-uppercase">Mail:</strong> {{ $konfig->email ?? '' }}</li>
                                <li><strong class="text-uppercase">Phone:</strong> +{{ $konfig->no_hp ?? '' }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="footer_widget footer_opening_time wow fadeInUp" data-wow-delay=".3s">
                            <h3 class="footer_widget_title text-uppercase">Opening Hours</h3>
                            <ul class="ul_li_block">
                                @foreach ($waktu as $item)
                                    @if ($item->buka == '1')
                                        <li>
                                            {{ $item->hari }}
                                            <span>{{ $item->jam_buka }} - {{ $item->jam_tutup }}</span>
                                        </li>
                                    @elseif ($item->buka == '0')
                                        <li>
                                            {{ $item->hari }}
                                            <span>Closed</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="footer_bottom text-center">
                <p class="copyright_text mb-0 wow fadeInUp" data-wow-delay=".2s">Copyright@ {{ now()->year }} Design
                    by <a class="btn_text" href="../../user/xpressrow-1.html"><span>Xpressrow</span></a></p>
            </div>
        </div>
    </footer>
</div>
