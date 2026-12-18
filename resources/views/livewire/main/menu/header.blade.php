<div>
    {{-- If you look to others for fulfillment, you will never truly be fulfilled. --}}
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
</div>
