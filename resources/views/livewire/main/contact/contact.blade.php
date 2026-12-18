<div>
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
        style="background-image: url({{ asset('assets') }}/main/images/breadcrumb/breadcrumb_bg_01.jpg);">
        <div class="container">
            <h1 class="page_title text-white wow fadeInUp" data-wow-delay=".1s">Contact Us</h1>
            <ul class="breadcrumb_nav ul_li wow fadeInUp" data-wow-delay=".2s">
                <li><a href="/{{ $type }}"><i class="fas fa-home"></i> Home</a></li>
                <li>Contact Us</li>
            </ul>
        </div>
        <div class="breadcrumb_icon_wrap">
            <div class="container">
                <div class="breadcrumb_icon wow fadeInUp" data-wow-delay=".3s">
                    <img src="{{ asset('assets') }}/main/images/feature/icon_01.png" alt="icon_not_found">
                    <span class="bg_shape"></span>
                </div>
            </div>
        </div>
    </section>
    <section class="contact_section sec_ptb_120 bg_default_gray">
        <div class="container">
            <div class="contact_form bg_white wow fadeInUp" data-wow-delay=".1s">
                <div class="main_contact_info_wrap">
                    <div class="contact_info_item">
                        <div class="item_icon"><i class="fal fa-envelope"></i></div>
                        <div class="item_content">
                            <h3 class="item_title text-uppercase">Email Adress</h3>
                            <p>{{ $toko->email ?? '' }}</p>
                        </div>
                    </div>
                    <div class="contact_info_item">
                        <div class="item_icon"><i class="fal fa-map-marker-alt"></i></div>
                        <div class="item_content">
                            <h3 class="item_title text-uppercase">Our Location</h3>
                            <p>{{ $toko->alamat ?? '' }}</p>
                        </div>
                    </div>
                    <div class="contact_info_item">
                        <div class="item_icon"><i class="fal fa-phone"></i></div>
                        <div class="item_content">
                            <h3 class="item_title text-uppercase">Phone Number</h3>
                            <p>{{ $toko->no_hp ?? '' }}</p>
                        </div>
                    </div>
                </div>
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form_item">
                                <input type="text" wire:model="name" class="@error('name') is-invalid @enderror"
                                    name="name" placeholder="Your name:">
                                @error('name')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form_item">
                                <input type="text" name="email" class="@error('email') is-invalid @enderror"
                                    wire:model="email" placeholder="Your Mail:">
                                @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form_item">
                        <input type="text" name="subject" class="@error('subject') is-invalid @enderror"
                            wire:model="subject" placeholder="Enter Your Subject:">
                        @error('subject')<span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form_item">
                        <textarea name="message" class="@error('message') is-invalid @enderror" wire:model="message"
                            placeholder="Your Massage:"></textarea>
                        @error('message')<span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn_primary text-uppercase">Send
                            massage</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
