<div>
    <div wire:ignore.self class="modal fade" id="cek" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $cek->nama_menu ?? '' }} </h5>
                    <button type="button" class="btn-close" wire:click="close_menu"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($cek)
                        @if ($cek->opsi_variant == 1)
                            @foreach ($submenu->where('opsi_variant', 1)->where('menu_id', $cek->id) as $item)
                                <button type="button" wire:click="Submenu_id({{ $cek->id }},{{ $item->id }})"
                                    class="mb-2 btn rounded-pill @if ($this->submenus_id == $item->id) btn_primary @else btn_border border_black @endif btn-sm w-100">
                                    <div class="row">
                                        <div class="text-left col-2">
                                            {{ $item->nama_varian }}
                                        </div>
                                        <div class="col-6"></div>
                                        <div class="col-4 text-end">{{ Currency_IDR($item->harga) }}</div>
                                    </div>
                                </button>
                            @endforeach
                        @else
                            @foreach ($submenu->where('opsi_variant', 0)->where('menu_id', $cek->id) as $item)
                                <button type="button" wire:click="Submenu_id({{ $cek->id }},{{ $item->id }})"
                                    class="mb-2 btn rounded-pill @if ($this->submenus_id == $item->id) btn_primary @else btn_primary @endif btn-sm w-100">
                                    <div class="row">
                                        <div class="text-left col-2">{{ $cek->nama_menu }}</div>
                                        <div class="col-6"></div>
                                        <div class="col-4 text-end">{{ Currency_IDR($item->harga) }}</div>
                                    </div>
                                </button>
                            @endforeach
                        @endif
                        @if ($topping)
                            <div class="space-y-2">
                                @foreach ($topping as $item)
                                    @foreach ($toppings->where('id', $item) as $cek)
                                        <h5>{{ $cek->nama_topping }}</h5>
                                    @endforeach
                                    @foreach ($detailtopping->where('topping_id', $item) as $result)
                                        <div class="p-2 card">
                                            <div class="form-check">
                                                <input class="mb-2 ml-5 form-check-input" type="checkbox"
                                                    value="{{ $result->id }}" id="example-checkbox-default1"
                                                    name="example-checkbox-default1" wire:model="selectTopping">
                                                <label class="form-check-label"
                                                    for="example-checkbox-default1">{{ $result->isi_topping }} -
                                                    {{ Currency_IDR($result->harga_topping) }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        @endif
                    @endif
                    <div class="mt-4">
                        <div class="input-group">
                            <button wire:click="decrement" class="btn btn_border border_black"><i
                                    class="fa fa-minus"></i></button>
                            <input class="quantity form-control form-control-sm" min="1" wire:model="jumlah"
                                style="text-align: center" value="1" type="number" oninput="this.value =
                                !!this.value && Math.abs(this.value) >= 1 ? Math.abs(this.value) : null">
                            <button wire:click="increment" class="btn btn_border border_black"><i
                                    class="fa fa-plus"></i></button>
                            @error('jumlah')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="form-group">
                            <label for="Deskripsi">Catatan</label>
                            <textarea class="form-control" placeholder="Catatan" wire:model="catatan" style="resize: none"></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="text-left col-2">Total</div>
                        <div class="col-6"></div>
                        <div class="col-4 text-end">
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
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-8"></div>
                        <div class="col-4 text-end">
                            @if ($transaksi_id)
                                <button class="btn btn_border rounded-pill border_black"
                                    wire:click="edit">Rubah</button>
                            @else
                                <button class="btn btn_border rounded-pill border_black"
                                    wire:click="tambah">Tambah</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
