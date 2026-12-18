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
            <h1 class="page_title text-white wow fadeInUp" data-wow-delay=".1s">Shoping Cart</h1>
            <ul class="breadcrumb_nav ul_li wow fadeInUp" data-wow-delay=".2s">
                <li><a href="/{{ $type }}"><i class="fas fa-home"></i> Home</a></li>
                <li>Shoping Cart</li>
            </ul>
        </div>
        <div class="breadcrumb_icon_wrap">
            <div class="container">
                <div class="breadcrumb_icon wow fadeInUp" data-wow-delay=".1s">
                    <img src="{{ asset('assets') }}/main/images/feature/icon_01.png" alt="icon_not_found">
                    <span class="bg_shape"></span>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb_section - end
    ================================================== -->

    <!-- cart_section - start
    ================================================== -->
    <section class="cart_section sec_ptb_120 bg_default_gray">
        <div class="container">
            <div class="cart_table">
                <table class="table">
                    <thead class="text-uppercase wow fadeInUp" data-wow-delay=".1s">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billing as $item)
                            <tr class="wow fadeInUp" data-wow-delay=".1s">
                                <td>
                                    <div class="carttable_product_item">
                                        <div class="item_image">
                                            @if ($item->menu->foto)
                                                <img src="{{ asset('storage/' . $item->menu->foto) }}"
                                                    style="width: 50px;height: 100px;" alt="Image">
                                            @else
                                                <img src="{{ asset('assets/admin/images/no-image.png') }}"
                                                    style="width: 50px;height: 100px;" alt="Image">
                                            @endif
                                        </div>
                                        <button type="button" class="remove_btn"
                                            wire:click="delete({{ $item->id }})"><i
                                                class="fal fa-times"></i></button>
                                        <h3 class="item_title">
                                            @if ($item->menu->opsi_variant == 0)
                                                {{ $item->menu->nama_menu }}
                                            @else
                                                @if ($item->menu->opsi_variant == $item->submenu->opsi_variant)
                                                    {{ $item->menu->nama_menu }} -
                                                    {{ $item->submenu->nama_varian }}
                                                @endif
                                            @endif
                                            @if (!empty(json_decode($item->selectTopping)))
                                                <br>
                                                <span class="text-secondary" style="font-size: 12.5px">
                                                    Topping :
                                                </span>
                                                @foreach (json_decode($item->selectTopping) as $result)
                                                    @foreach ($detailtopping->where('id', $result) as $data)
                                                        <br>
                                                        <span class="text-secondary" style="font-size: 12.5px">
                                                            {{ $data->isi_topping }} -
                                                            {{ Currency_IDR($data->harga_topping) }}
                                                        </span>
                                                    @endforeach
                                                @endforeach
                                            @endif
                                            @if ($item->catatan)
                                                <br>
                                                <span class="text-secondary" style="font-size: 12.5px">
                                                    Catatan :
                                                </span>
                                                <br>
                                                <span class="text-secondary" style="font-size: 12.5px">
                                                    {{ $item->catatan }}
                                                </span>
                                            @endif
                                        </h3>
                                    </div>
                                </td>
                                <td>
                                    <span class="price_text1">{{ Currency_IDR($item->total) }}</span>
                                    <br>
                                </td>
                                <td>
                                    <div class="quantity_input">
                                        <input type="text" value="{{ $item->jumlah }}" disabled>
                                        <br>
                                        <a href="javascript:void(0)" style="color: #c7a17a;"
                                            wire:click="deskripsi({{ $item->id }})"><i class="fa fa-plus"></i>
                                            Catatan</a>
                                    </div>
                                </td>
                                <td><span class="price_text2">{{ Currency_IDR($item->total) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @if ($bill->id ?? '')
            <div class="container mt-4">
                <div class="row wow fadeInUp" data-wow-delay=".3s">
                    <div class="col-lg-12">
                        <div class="form_item">
                            <h4 class="form_field_title">Catatan {{ $bill->menu->nama_menu }}<sup>*</sup></h4>
                            <input type="text" wire:model="deskripsi" class="@error('deskripsi') is-invalid @enderror"
                                placeholder="Catatan Untuk Resto">
                            @error('deskripsi')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit" wire:click="simpan({{ $bill->id }})"
                            class="btn btn_primary text-uppercase">Konfirmasi Cacatan</button>
                        <button type="submit" wire:click="cancel({{ $bill->id }})"
                            class="btn btn_primary text-uppercase">Cancel</button>
                    </div>
                </div>
            </div>
        @endif
        <div class="container mt-4">
            <ul class="carttable_footer ul_li_right wow fadeInUp" data-wow-delay=".1s">
                <li>
                    <div class="total_price text-uppercase">
                        <span>Subtotal</span>
                        <span>{{ Currency_IDR($total) }}</span>
                    </div>
                </li>
                @if (!empty($total))
                    @if ($tax->aktif == 1)
                        <li>
                            <div class="total_price text-uppercase">
                                <span>Tax</span>
                                <span>{{ $tax->jumlah }}%</span>
                            </div>
                        </li>
                    @endif
                @endif
                <li>
                    <div class="total_price text-uppercase">
                        <span>total</span>
                        @if (!empty($tax))
                            @if ($tax->aktif == 1)
                                <span>{{ Currency_IDR($total * ($tax->jumlah / 100) + $total) }}</span>
                            @elseif($tax->aktif == 0)
                                <span>{{ Currency_IDR($total) }}</span>
                            @endif
                        @endif
                    </div>
                </li>
                <li>
                    <a class="btn btn_primary text-uppercase" href="/checkout/{{ session()->get('type') }}">procced
                        to checkout</a>
                </li>
            </ul>
        </div>
    </section>
</div>
