<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    <div class="shop_filter_bar">
        <div class="row">
            <div class="col-6">
                <div class="shop_filter_tags wow fadeInUp" data-wow-delay=".1s">
                    <h4 class="item_title text-uppercase">Kategori</h4>
                    <select wire:model="category_id" class="form-select">
                        <option value="0">All</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->slug }}">{{ $item->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="shop_filter_tags wow fadeInUp" data-wow-delay=".1s">
                    <h4 class="item_title text-uppercase">Sort By</h4>
                    <select wire:model="sort" class="form-select">
                        <option value=" ">Sort By</option>
                        <option value="desc">Harga Terendah Ke Tertinggi</option>
                        <option value="asc">Harga Tertinggi Ke Terendah</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="grid shop_filter_grid wow fadeInUp" data-wow-delay=".3s" wire:ignore.self>
        @foreach ($menu as $item)
            <div class="element-item {{ $item->slug }}" data-category="{{ $item->slug }}">
                <div class="shop_card">
                    <a class="item_image" href="/detail/{{ session()->get('type') }}/{{ $item->id }}">
                        @if (!empty($item->foto))
                            <img src="{{ asset('storage/' . $item->foto) }}" style="width: 300px; height:250px;"
                                alt="image_not_found">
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
                            <span class="item_price bg_default_brown">{{ Currency_IDR($item->harga_jual) }}</span>
                            <a class="btn btn_border border_black text-uppercase"
                                href="/detail/{{ session()->get('type') }}/{{ $item->id }}">Add To Cart</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {{ $menu->links('vendor.livewire.custom') }}
</div>
