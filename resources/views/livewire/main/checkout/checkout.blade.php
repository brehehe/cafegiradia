<div>
    @section('style')
        <style>
            .checkout_form .form_item input,
            .checkout_form .form_item textarea,
            .checkout_form .form_item option,
            .checkout_form .form_item select {
                border-radius: 0px;
                background-color: #f6f6f6;
            }

            .form_item input,
            .form_item option,
            .form_item select {
                height: 56px;
                padding: 0px 25px;
            }

            .form_item textarea,
            .form_item input,
            .form_item option,
            .form_item select {
                width: 100%;
                outline: none;
                display: block;
                box-shadow: none;
                border-radius: 5px;
                border: 1px solid #f5f5f5;
                transition: 0.6s cubic-bezier(0.25, 1, 0.5, 1);
            }

        </style>
    @endsection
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
        style="background-image: url({{ asset('assets/main') }}/images/breadcrumb/breadcrumb_bg_01-1.jpg);">
        <div class="container">
            <h1 class="text-white page_title wow fadeInUp" data-wow-delay=".1s">check Out</h1>
            <ul class="breadcrumb_nav ul_li wow fadeInUp" data-wow-delay=".2s">
                <li><a href="/{{ $type }}"><i class="fas fa-home"></i> Home</a></li>
                <li>check Out</li>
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
                        @foreach ($billing_get as $item)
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
                                            wire:click="delete_get({{ $item->id }})"><i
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
                                                <span class="text-secondary" style="font-size: 10px">
                                                    Topping :
                                                </span>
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
                                            @if ($item->catatan)
                                                <br>
                                                <span class="text-secondary" style="font-size: 10px">
                                                    Catatan :
                                                </span>
                                                <br>
                                                <span class="text-secondary" style="font-size: 10px">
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
                                    </div>
                                </td>
                                <td><span class="price_text2">{{ Currency_IDR($item->total) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="container container_boxed">
            <div class="checkout_form">
                <h2 class="form_title text-uppercase wow fadeInUp" data-wow-delay=".1s">Masukan Data Pembeli
                </h2>
                <div class="row wow fadeInUp" data-wow-delay=".3s">
                    <div class="col-lg-6">
                        <div class="form_item">
                            <h4 class="form_field_title">Masukan Nama<sup>*</sup></h4>
                            <input type="text" wire:model="nama_pembeli"
                                class="@error('nama_pembeli') is-invalid @enderror" placeholder="Masukan Nama">
                            @error('nama_pembeli')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form_item">
                            <h4 class="form_field_title">Email<sup>*</sup></h4>
                            <input type="text" wire:model="email" class="@error('email') is-invalid @enderror"
                                placeholder="Email">
                            @error('email')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form_item">
                            <h4 class="form_field_title">Nomor Handphone<sup>*</sup></h4>
                            <input type="number" wire:model="no_hp" class="@error('no_hp') is-invalid @enderror"
                                placeholder="Nomor Handphone">
                            @error('no_hp')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form_item">
                            <h4 class="form_field_title">Pilih Meja<sup>*</sup></h4>
                            <select wire:model="table_id" class="@error('table_id') is-invalid @enderror">
                                <option value="0">Pilih Meja</option>
                                @foreach ($meja as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_meja }}
                                    </option>
                                @endforeach
                            </select>
                            @error('table_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    @if ($billing)
                        <div class="col-lg-4">
                            <div class="form_item">
                                <input type="text" wire:model="voucher" class="@error('voucher') is-invalid @enderror"
                                    placeholder="Klaim Kode Voucher">
                                @error('voucher')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                @if ($discount)
                                    <a href="javascript:void(0)" wire:click="deleteVoucher">Hapus Voucher</a>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form_item">
                                <button type="submit" wire:click="cekVoucher" class="btn btn_primary text-uppercase">Cek
                                    Voucher</button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="container mt-4">
            <ul class="carttable_footer ul_li_right wow fadeInUp" data-wow-delay=".1s">
                @if ($discount)
                    @if ($discount->tipe == 1)
                        <li>
                            <div class="total_price text-uppercase">
                                <span>Diskon</span>
                                <span>{{ $discount->jumlah }}%</span>
                            </div>
                        </li>
                    @elseif ($discount->tipe == 2)
                        <li>
                            <div class="total_price text-uppercase">
                                <span>Diskon</span>
                                <span>{{ Currency_IDR($discount->jumlah) }}</span>
                            </div>
                        </li>
                    @endif
                @endif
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
                                @if ($discount)
                                    @if ($discount->tipe == 1)
                                        @php
                                            $discount1 = $total - ($discount->jumlah / 100) * $total;
                                        @endphp
                                        <span>{{ Currency_IDR($discount1 * ($tax->jumlah / 100) + $discount1) }}</span>
                                    @elseif ($discount->tipe == 2)
                                        @php
                                            $discount1 = $total - $discount->jumlah;
                                        @endphp
                                        <span>{{ Currency_IDR($discount1 * ($tax->jumlah / 100) + $discount1) }}</span>
                                    @endif
                                @else
                                    <span>{{ Currency_IDR($total + ($tax->jumlah / 100) * $total) }}</span>
                                @endif
                            @elseif($tax->aktif == 0)
                                @if ($discount)
                                    @if ($discount->tipe == 1)
                                        @php
                                            $discount1 = $total - ($discount->jumlah / 100) * $total;
                                        @endphp
                                        <span>{{ Currency_IDR($discount1 * ($tax->jumlah / 100) + $discount1) }}</span>
                                    @elseif ($discount->tipe == 2)
                                        @php
                                            $discount1 = $total - $discount->jumlah;
                                        @endphp
                                        <span>{{ Currency_IDR($discount1 * ($tax->jumlah / 100) + $discount1) }}</span>
                                    @endif
                                @else
                                    <span>{{ Currency_IDR($total) }}</span>
                                @endif
                            @endif
                        @endif
                    </div>
                </li>
                <li>
                    @if ($billing)
                        <button type="submit" wire:click="submit" class="btn btn_primary text-uppercase">Place
                            Order</button>
                    @else
                        <button type="submit" class="btn btn_primary text-uppercase" disabled>Place
                            Order</button>
                    @endif
                </li>
            </ul>
        </div>
    </section>
</div>
