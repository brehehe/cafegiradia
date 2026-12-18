<div>
    {{-- In work, do what you enjoy. --}}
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

    <section class="breadcrumb_section text-uppercase"
        style="background-image: url({{ asset('assets/main') }}/images/breadcrumb/breadcrumb_bg_01.jpg);">
        <div class="container">
            <h1 class="page_title text-white wow fadeInUp" data-wow-delay=".1s">Menu Detail {{ $menu->nama_menu }}
            </h1>
            <ul class="breadcrumb_nav ul_li wow fadeInUp" data-wow-delay=".2s">
                <li><a href="/{{ $type }}"><i class="fas fa-home"></i> Home</a></li>
                <li>Menu Detail {{ $menu->nama_menu }}</li>
            </ul>
        </div>
        <div class="breadcrumb_icon_wrap">
            <div class="container">
                <div class="breadcrumb_icon wow fadeInUp" data-wow-delay=".3s">
                    <img src="{{ asset('assets/main') }}/images/feature/icon_01.png" alt="icon_not_found">
                    <span class="bg_shape"></span>
                </div>
            </div>
        </div>
    </section>
    <section class="details_section shop_details sec_ptb_120 bg_default_gray">
        <div class="container">

            <div class="row justify-content-lg-between justify-content-md-center justify-content-sm-center">
                <div class="col-lg-6 col-md-7">
                    <div class="details_image_wrap wow fadeInUp" data-wow-delay=".1s">
                        <div class="details_image_carousel card p-4">
                            @if (!empty($menu->foto))
                                <img src="{{ asset('storage/' . $menu->foto) }}" alt="image_not_found">
                            @elseif (empty($menu->foto))
                                <img src="{{ asset('assets/admin/images/no-image.png') }}" alt="image_not_found">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-7">
                    <div class="details_content wow fadeInUp" data-wow-delay=".2s">
                        <div class="details_flex_title">
                            <h2 class="details_title text-uppercase">{{ $menu->nama_menu }}</h2>
                        </div>
                        <p>
                            {{ $menu->deskripsi }}
                        </p>
                        @if ($menu->opsi_variant == 1)
                            @foreach ($submenu->where('opsi_variant', 1)->where('menu_id', $menu->id) as $item)
                                <button type="button" style="height: 50px;"
                                    wire:click="Submenu_id({{ $menu->id }},{{ $item->id }})"
                                    class="mb-2 btn rounded-pill @if ($this->submenus_id == $item->id) btn_primary @else btn_border border_black @endif btn-sm w-100">
                                    <div class="row">
                                        <div class="text-left col-4">
                                            {{ $item->nama_varian }}
                                        </div>
                                        <div class="col-4"></div>
                                        <div class="col-4 text-end">{{ Currency_IDR($item->harga) }}</div>
                                    </div>
                                </button>
                            @endforeach
                        @else
                            @foreach ($submenu->where('opsi_variant', 0)->where('menu_id', $menu->id) as $item)
                                <button type="button" style="height: 50px;"
                                    wire:click="Submenu_id({{ $menu->id }},{{ $item->id }})"
                                    class="mb-2 btn rounded-pill @if ($this->submenus_id == $item->id) btn_primary @else btn_primary @endif btn-sm w-100">
                                    <div class="row">
                                        <div class="text-left col-4">{{ $menu->nama_menu }}</div>
                                        <div class="col-4"></div>
                                        <div class="col-4 text-end">{{ Currency_IDR($item->harga) }}</div>
                                    </div>
                                </button>
                            @endforeach
                        @endif

                        <div class="form-group">
                            <label for="">Catatan</label>
                            <textarea class="form-control form-control-sm" placeholder="Catatan" wire:model="catatan" style="resize: none"></textarea>
                        </div>

                        @if ($topping)
                            <div class="space-y-2 mb-2">
                                @foreach ($topping as $item)
                                    @foreach ($toppings->where('id', $item) as $cek)
                                        <h5>{{ $cek->nama_topping }}</h5>
                                    @endforeach
                                    @foreach ($detailtopping->where('topping_id', $item) as $result)
                                        <div class="form-check">
                                            <input class="mb-2 ml-5 form-check-input" type="checkbox"
                                                value="{{ $result->id }}" id="example-checkbox-default1"
                                                name="example-checkbox-default1" wire:model="selectTopping">
                                            <label class="form-check-label"
                                                for="example-checkbox-default1">{{ $result->isi_topping }} -
                                                {{ Currency_IDR($result->harga_topping) }}</label>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        @endif
                        <ul class="btns_group ul_li">
                            <li>
                                <div class="quantity_input quantity_boxed">
                                    <h4 class="quantity_title text-uppercase">Quantity</h4>
                                    <form action="#">
                                        <button type="button" wire:click="decrement"
                                            class="input_number_decrement">–</button>
                                        <input class="input_number" oninput="this.value =
                                        !!this.value && Math.abs(this.value) >= 1 ? Math.abs(this.value) : null"
                                            wire:model="jumlah" type="text">
                                        <button type="button" wire:click="increment"
                                            class="input_number_increment">+</button>
                                    </form>
                                </div>
                            </li>
                            <li><a class="btn btn_secondary text-uppercase" href="javascript:void(0)"
                                    wire:click="tambah">Add To Cart</a></li>
                        </ul>
                        <div class="details_price">
                            <strong class="price_text">
                                @php
                                    $harga = App\Models\Submenu::where('akun_id', session()->get('type'))
                                        ->where('menu_id', $menus_id)
                                        ->where('id', $submenus_id)
                                        ->first();
                                @endphp
                                @if ($harga)
                                    @if (!empty($jumlah))
                                        <b>{{ Currency_IDR(($total + $harga->harga) * $jumlah) }}</b>
                                    @elseif (empty($jumlah))
                                        <b>
                                            {{ Currency_IDR(($total + $harga->harga) * 1) }}
                                        </b>
                                    @endif
                                @else
                                    <b>
                                        {{ Currency_IDR(0 * 1) ?? Currency_IDR(0) }}
                                    </b>
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="related_products" wire:ignore>
                <h4 class="area_title text-uppercase mb-0 wow fadeInUp" data-wow-delay=".1s">Product
                    {{ $toko->nama_toko }}
                </h4>
                <div class="row">
                    @foreach ($random as $item)
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="shop_card wow fadeInUp" data-wow-delay=".2s">
                                <a class="item_image" href="/detail/{{ $type }}/{{ $item->id }}">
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
                                            href="/detail/{{ $type }}/{{ $item->id }}">{{ $item->nama_menu }}</a>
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
                                            wire:click="addToCart({{ $item->id }},'1')">Add To Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
</div>
