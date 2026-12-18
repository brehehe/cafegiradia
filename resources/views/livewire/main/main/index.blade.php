<div>
    @include('livewire.main.main.modal')
    <div class="sidebar-menu-wrapper">
        <div class="cart_sidebar">
            <button type="button" class="close_btn"><i class="fal fa-times"></i></button>
            <h2 class="heading_title text-uppercase">Cart Items - <span>{{ $sum }}</span></h2>

            <div class="cart_items_list">
                @foreach ($transaksi as $item)
                    <div class="cart_item">
                        <div class="item_image">
                            @if (!empty($item->menu->foto))
                                <img src="{{ asset('storage/' . $item->menu->foto) }}"
                                    style="width: 70px; height:70px;" alt="image_not_found">
                            @elseif (empty($item->menu->foto))
                                <img src="{{ asset('assets/admin/images/no-image.png') }}"
                                    style="width: 70px; height:70px;" alt="image_not_found">
                            @endif
                        </div>
                        <div class="item_content">
                            <h4 class="item_title">
                                @if ($item->menu->opsi_variant == 0)
                                    {{ $item->menu->nama_menu }}
                                @else
                                    @if ($item->menu->opsi_variant == $item->submenu->opsi_variant)
                                        {{ $item->menu->nama_menu }} -
                                        {{ $item->submenu->nama_varian }}
                                    @endif
                                @endif
                                @if (!empty(json_decode($item->selectTopping)))
                                    @foreach (json_decode($item->selectTopping) as $result)
                                        @foreach ($detailtopping->where('id', $result) as $data)
                                            <br>
                                            <span class="text-secondary" style="font-size: 10px">
                                                {{ $data->isi_topping }} -
                                                {{ Currency_IDR($data->harga_topping) }}
                                            </span>
                                        @endforeach
                                    @endforeach
                                @endif
                            </h4>
                            <span class="item_price">{{ Currency_IDR($item->total) }} x
                                {{ $item->jumlah }}</span>
                            <button type="button" wire:click="delete({{ $item->id }})" class="remove_btn"><i
                                    class="fal fa-times"></i></button>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($tax->aktif == '1')
                <div class="total_price text-uppercase">
                    <span>Tax:</span>
                    <span>{{ $tax->jumlah }} %</span>
                </div>
                <div class="total_price text-uppercase">
                    <span>Sub Total:</span>
                    <span>{{ Currency_IDR($count * ($tax->jumlah / 100) + $count) }}</span>
                </div>
            @elseif ($tax->aktif == '0')
                <div class="total_price text-uppercase">
                    <span>Sub Total:</span>
                    <span>{{ Currency_IDR($count) }}</span>
                </div>
            @endif
            <ul class="btns_group ul_li">
                <li><a href="/cart/{{ session()->get('type') }}" class="btn btn_primary text-uppercase">View Cart</a>
                </li>
                <li><a href="/checkout/{{ session()->get('type') }}"
                        class="btn btn_border border_black text-uppercase">Checkout</a></li>
            </ul>
        </div>
        <div class="cart_sidebar_overlay"></div>
    </div>
    <section class="slider_section slider_dark"
        style="background-image: url({{ asset('assets') }}/main/images/backgrounds/bg_01-1.png);">
        <div class="pb-0 main_slider wow fadeInUp" data-wow-delay=".1s">
            <div class="text-white slider_item"
                style="background-image: url({{ asset('assets') }}/main/images/slider/img_01-1.png);">
                <div class="container">
                    <div class="row justify-content-lg-start justify-content-md-center">
                        <div class="col-lg-6 col-md-8">
                            <h3 class="text-white title_text text-uppercase" data-animation="fadeInUp" data-delay=".2s">
                                Selamat Datang Di {{ $toko->nama_toko }}
                            </h3>
                            <p data-animation="fadeInUp" data-delay=".4s">
                                Silahkan Memilih Pesanan Jika Ingin Mendapatkan Akses Internet Kami <a
                                    href="/menu/{{ $type }}" class="text-white text-decoration-underline">Pilih
                                    Menu</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="shape_image">
                    <img src="{{ asset('assets') }}/main/images/slider/shape_01-1.png" alt="image_not_found">
                </div>
            </div>
        </div>
        <div class="carousel_nav">
            <button class="main_left_arrow" type="button"><i class="fal fa-arrow-up"></i></button>
            <button class="main_right_arrow" type="button"><i class="fal fa-arrow-down"></i></button>
        </div>
        <div class="slider_social_wrap">
            <div class="container maxw_1560">
            </div>
        </div>
    </section>
    <section class="feature_primary_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="feature_primary wow fadeInUp" data-wow-delay=".1s">
                        <div class="item_icon">
                            <span class="item_serial">1</span>
                            <img src="{{ asset('assets') }}/main/images/feature/icon_01-1.png" alt="icon_not_found">
                        </div>
                        <h3 class="item_title text-uppercase">awesome aroma</h3>
                        <p class="mb-0">
                            Aroma Yang Sangat Luar Biasa
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="feature_primary wow fadeInUp" data-wow-delay=".2s">
                        <div class="item_icon">
                            <span class="item_serial">2</span>
                            <img src="{{ asset('assets') }}/main/images/feature/icon_02-1.png" alt="icon_not_found">
                        </div>
                        <h3 class="item_title text-uppercase">high quality</h3>
                        <p class="mb-0">
                            Biji kopi grade Specialty Arabica dan Fine Robusta dari 9 perkebunan terbaik Indonesia
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="feature_primary wow fadeInUp" data-wow-delay=".3s">
                        <div class="item_icon">
                            <span class="item_serial">3</span>
                            <img src="{{ asset('assets') }}/main/images/feature/icon_03-1.png" alt="icon_not_found">
                        </div>
                        <h3 class="item_title text-uppercase">pure grades</h3>
                        <p class="mb-0">
                            Kami Selalu Memilihi Biji Kopi Yang Bermutu
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="feature_primary wow fadeInUp" data-wow-delay=".4s">
                        <div class="item_icon">
                            <span class="item_serial">4</span>
                            <img src="{{ asset('assets') }}/main/images/feature/icon_04-1.png" alt="icon_not_found">
                        </div>
                        <h3 class="item_title text-uppercase">proper roasting</h3>
                        <p class="mb-0">
                            Proses panas yang mengubah kopi menjadi harum, biji coklat tua yang kita kenal dan cintai.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="about_section sec_ptb_120">
        <div class="container">
            <div class="row align-items-center justify-content-lg-between">
                <div class="order-last col-lg-6 col-md-6">
                    <div class="about_image1 wow fadeInRight" data-wow-delay=".1s">
                        <img src="{{ asset('assets/main/img/jakarta-coffee-house.jpg') }}" alt="image_not_found">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="about_content">
                        <div class="section_title text-uppercase">
                            <h2 class="small_title"><i class="fas fa-coffee"></i> Tentang Kami</h2>
                            <h3 class="big_title wow fadeInUp" data-wow-delay=".1s">
                                Cerita Tentang {{ $toko->nama_toko ?? '' }}
                            </h3>
                        </div>
                        {!! $toko->deskripsi ?? '-' !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="shop_section sec_ptb_120 bg_gray">
        <div class="container">
            <div class="section_title text-uppercase">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-8">
                        <h2 class="small_title wow fadeInUp" data-wow-delay=".1s"><i class="fas fa-coffee"></i>
                            special online shop</h2>
                        <h3 class="big_title wow fadeInUp" data-wow-delay=".2s">
                            Our popular product
                        </h3>
                    </div>

                    <div class="col-lg-6 col-md-4">
                        <div class="abtn_wrap text-lg-end text-md-end wow fadeInUp" data-wow-delay=".3s">
                            <a class="btn btn_border border_black" href="/menu/{{ session()->get('type') }}">See all
                                product</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                @foreach ($cart as $item)
                    <div class="col-lg-4 col-md-6 col-sm-6" wire:ignore>
                        <div class="shop_card wow fadeInUp" data-wow-delay=".1s">
                            <a class="item_image"
                                href="/detail/{{ session()->get('type') }}/{{ $item->id }}">
                                @if (!empty($item->foto))
                                    <img src="{{ asset('storage/' . $item->foto) }}"
                                        style="width: 300px; height:250px;" alt="image_not_found">
                                @elseif (empty($item->foto))
                                    <img src="{{ asset('assets/admin/images/no-image.png') }}"
                                        style="width: 300px; height:250px;" alt="image_not_found">
                                @endif
                            </a>
                            <div class="item_content">
                                <h3 class="item_title text-uppercase">
                                    <a
                                        href="/detail/{{ session()->get('type') }}/{{ $item->id }}">{{ $item->nama_menu }}</a>
                                </h3>
                                <div class="btns_group">
                                    <span class="item_price bg_default_brown">
                                        @if ($item->opsi_variant == 1)
                                            @php
                                                $sub_menu = \App\Models\Submenu::where('opsi_variant', $item->opsi_variant)
                                                    ->where('menu_id', $item->id)
                                                    ->get();
                                            @endphp
                                            @if ($sub_menu->count() == 1)
                                                {{ Currency_IDR($sub_menu->first()->harga) }}
                                            @else
                                                {{ $sub_menu->count() }} Price
                                            @endif
                                        @elseif ($item->opsi_variant == 0)
                                            @php
                                                $sub_menu = \App\Models\Submenu::where('opsi_variant', $item->opsi_variant)
                                                    ->where('menu_id', $item->id)
                                                    ->first();
                                            @endphp
                                            {{ Currency_IDR($sub_menu->harga) }}
                                        @endif
                                    </span>
                                    <a class="btn btn_border border_black text-uppercase" href="javascript:void(0)"
                                        wire:click="cek({{ $item->id }})" data-bs-toggle="modal"
                                        data-bs-target="#cek">Add To Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
