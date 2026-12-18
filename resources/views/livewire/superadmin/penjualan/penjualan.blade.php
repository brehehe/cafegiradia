<div>
    @include('livewire.superadmin.penjualan.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Penjualan</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($cekpesanan == 0)
                            <button wire:click="cekpesanan(1)" class="btn btn-alt-secondary btn-sm"
                                id="page-header-notifications-dropdown">
                                <i class="fa fa-fw fa-cart-shopping"></i>
                                {{ $count ?? 0 }}
                            </button>
                        @else
                            <button wire:click="cekpesanan(0)" class="btn btn-alt-secondary btn-sm"
                                id="page-header-notifications-dropdown">
                                <i class="fa fa-fw fa-cart-plus"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="row">
            @if ($cekpesanan == 1)
                <div class="col-lg-8">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Cart</h3>
                        </div>
                        @if (!empty($pembayaran1))
                            <div class="block-content">
                                Total Harga :
                                <b>
                                    @if (!empty($tax))
                                        @if (is_numeric($tax))
                                            @if (!empty($diskon1))
                                                @if ($diskon1->tipe == 1)
                                                    @php
                                                        $sum1 = $sum - ($diskon1->jumlah / 100) * $sum;
                                                    @endphp
                                                    {{ Currency_IDR($sum1 * ($tax / 100) + $sum1) }}
                                                @elseif ($diskon1->tipe == 2)
                                                    @php
                                                        $sum1 = $sum - $diskon1->jumlah;
                                                    @endphp
                                                    {{ Currency_IDR($sum1 + ($tax / 100) * $sum1) }}
                                                @endif
                                            @elseif (empty($diskon1))
                                                <b>{{ Currency_IDR($sum * ($tax / 100) + $sum) }}</b>
                                            @endif
                                        @endif
                                    @elseif (empty($tax))
                                        @if (!empty($diskon1))
                                            @if ($diskon1->tipe == 1)
                                                {{ Currency_IDR($sum - ($diskon1->jumlah / 100) * $sum) }}
                                            @elseif ($diskon1->tipe == 2)
                                                {{ Currency_IDR($sum - $diskon1->jumlah) }}
                                            @endif
                                        @elseif (empty($diskon1))
                                            <b>{{ Currency_IDR($sum) }}</b>
                                        @endif
                                    @endif
                                </b>
                                <br>
                                Kembalian :
                                @if (!empty($tax))
                                    @if (is_numeric($tax))
                                        @if (!empty($diskon1))
                                            @if ($diskon1->tipe == 1)
                                                @php
                                                    $sum1 = $sum - ($diskon1->jumlah / 100) * $sum;
                                                    $sum2 = $sum1 * ($tax / 100) + $sum1;
                                                @endphp
                                                @if (is_numeric($nominal))
                                                    @if ($nominal == 0)
                                                        (Bayar Tidak Boleh Kosong)
                                                    @elseif ($nominal > 0)
                                                        @if ($nominal < $sum2)
                                                            <span style="color:red;">
                                                                <b>{{ Currency_IDR($sum2 - $nominal) }}
                                                                    (kurang)</b>
                                                            </span>
                                                        @elseif ($nominal > $sum2)
                                                            <b>{{ Currency_IDR($nominal - $sum2) }}</b>
                                                        @elseif ($nominal == $sum2)
                                                            <b>{{ Currency_IDR($nominal - $sum2) }}</b>
                                                        @endif
                                                    @endif
                                                @elseif (!is_numeric($nominal))
                                                    (Bayar Tidak Boleh Kosong)
                                                @endif
                                            @elseif ($diskon1->tipe == 2)
                                                @php
                                                    $sum1 = $sum - $diskon1->jumlah;
                                                    $sum2 = $sum1 * ($tax / 100) + $sum1;
                                                @endphp
                                                @if (is_numeric($nominal))
                                                    @if ($nominal == 0)
                                                        (Bayar Tidak Boleh Kosong)
                                                    @elseif ($nominal > 0)
                                                        @if ($nominal < $sum2)
                                                            <span style="color:red;">
                                                                <b>{{ Currency_IDR($sum2 - $nominal) }}
                                                                    (kurang)</b>
                                                            </span>
                                                        @elseif ($nominal > $sum2)
                                                            <b>{{ Currency_IDR($nominal - $sum2) }}</b>
                                                        @elseif ($nominal == $sum2)
                                                            <b>{{ Currency_IDR($nominal - $sum2) }}</b>
                                                        @endif
                                                    @endif
                                                @elseif (!is_numeric($nominal))
                                                    (Bayar Tidak Boleh Kosong)
                                                @endif
                                            @endif
                                        @elseif (empty($diskon1))
                                            @if (is_numeric($nominal))
                                                @if ($nominal == 0)
                                                    (Bayar Tidak Boleh Kosong)
                                                @elseif ($nominal > 0)
                                                    @if ($nominal < $sum)
                                                        @php
                                                            $sum1 = $sum * ($tax / 100) + $sum;
                                                        @endphp
                                                        <span style="color:red;">
                                                            <b>{{ Currency_IDR($sum - $nominal) }}
                                                                (kurang)</b>
                                                        </span>
                                                    @elseif ($nominal > $sum)
                                                        @php
                                                            $sum1 = $sum * ($tax / 100) + $sum;
                                                        @endphp
                                                        <b>{{ Currency_IDR($nominal - $sum1) }}</b>
                                                    @elseif ($nominal == $sum)
                                                        @php
                                                            $sum1 = $sum * ($tax / 100) + $sum;
                                                        @endphp
                                                        <b>{{ Currency_IDR($nominal - $sum1) }}</b>
                                                    @endif
                                                @endif
                                            @elseif (!is_numeric($nominal))
                                                (Bayar Tidak Boleh Kosong)
                                            @endif
                                        @endif
                                    @endif
                                @elseif(empty($tax))
                                    @if (!empty($diskon1))
                                        @if ($diskon1->tipe == 1)
                                            @php
                                                $sum1 = $sum - ($diskon1->jumlah / 100) * $sum;
                                            @endphp
                                            @if (is_numeric($nominal))
                                                @if ($nominal == 0)
                                                    (Bayar Tidak Boleh Kosong)
                                                @elseif ($nominal > 0)
                                                    @if ($nominal < $sum1)
                                                        <span style="color:red;">
                                                            <b>{{ Currency_IDR($sum1 - $nominal) }}
                                                                (kurang)</b>
                                                        </span>
                                                    @elseif ($nominal > $sum1)
                                                        <b>{{ Currency_IDR($nominal - $sum1) }}</b>
                                                    @elseif ($nominal == $sum1)
                                                        <b>{{ Currency_IDR($nominal - $sum1) }}</b>
                                                    @endif
                                                @endif
                                            @elseif (!is_numeric($nominal))
                                                (Bayar Tidak Boleh Kosong)
                                            @endif
                                        @elseif ($diskon1->tipe == 2)
                                            @php
                                                $sum1 = $sum - $diskon1->jumlah;
                                            @endphp
                                            @if (is_numeric($nominal))
                                                @if ($nominal == 0)
                                                    (Bayar Tidak Boleh Kosong)
                                                @elseif ($nominal > 0)
                                                    @if ($nominal < $sum1)
                                                        <span style="color:red;">
                                                            <b>{{ Currency_IDR($sum1 - $nominal) }}
                                                                (kurang)</b>
                                                        </span>
                                                    @elseif ($nominal > $sum1)
                                                        <b>{{ Currency_IDR($nominal - $sum1) }}</b>
                                                    @elseif ($nominal == $sum1)
                                                        <b>{{ Currency_IDR($nominal - $sum1) }}</b>
                                                    @endif
                                                @endif
                                            @elseif (!is_numeric($nominal))
                                                (Bayar Tidak Boleh Kosong)
                                            @endif
                                        @endif
                                    @elseif (empty($diskon1))
                                        @if (is_numeric($nominal))
                                            @if ($nominal == 0)
                                                (Bayar Tidak Boleh Kosong)
                                            @elseif ($nominal > 0)
                                                @if ($nominal < $sum)
                                                    <span style="color:red;">
                                                        <b>{{ Currency_IDR($sum - $nominal) }}
                                                            (kurang)</b>
                                                    </span>
                                                @elseif ($nominal > $sum)
                                                    <b>{{ Currency_IDR($nominal - $sum) }}</b>
                                                @elseif ($nominal == $sum)
                                                    <b>{{ Currency_IDR($nominal - $sum) }}</b>
                                                @endif
                                            @endif
                                        @elseif (!is_numeric($nominal))
                                            (Bayar Tidak Boleh Kosong)
                                        @endif
                                    @endif
                                @endif
                                <br>

                                @if (!empty($tax))
                                    @if (is_numeric($tax))
                                        @if (!empty($diskon1))
                                            @if ($diskon1->tipe == 1)
                                                @php
                                                    $sum1 = $sum - ($diskon1->jumlah / 100) * $sum;
                                                    $sum2 = $sum1 * ($tax / 100) + $sum1;
                                                @endphp
                                                @if (is_numeric($nominal))
                                                    @if ($nominal == 0)
                                                        <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                            disabled>Bayar</button>
                                                    @elseif ($nominal > 0)
                                                        @if ($nominal < $sum2)
                                                            <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                                disabled>Bayar</button>
                                                        @elseif ($nominal > $sum2)
                                                            <button wire:click="bayar()"
                                                                class="btn btn-primary btn-sm">Bayar</button>
                                                        @elseif ($nominal == $sum2)
                                                            <button wire:click="bayar()"
                                                                class="btn btn-primary btn-sm">Bayar</button>
                                                        @endif
                                                    @endif
                                                @elseif (!is_numeric($nominal))
                                                    <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                        disabled>Bayar</button>
                                                @endif
                                            @elseif ($diskon1->tipe == 2)
                                                @php
                                                    $sum1 = $sum - $diskon1->jumlah;
                                                    $sum2 = $sum1 * ($tax / 100) + $sum1;
                                                @endphp
                                                @if (is_numeric($nominal))
                                                    @if ($nominal == 0)
                                                        <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                            disabled>Bayar</button>
                                                    @elseif ($nominal > 0)
                                                        @if ($nominal < $sum2)
                                                            <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                                disabled>Bayar</button>
                                                        @elseif ($nominal > $sum2)
                                                            <button wire:click="bayar()"
                                                                class="btn btn-primary btn-sm">Bayar</button>
                                                        @elseif ($nominal == $sum2)
                                                            <button wire:click="bayar()"
                                                                class="btn btn-primary btn-sm">Bayar</button>
                                                        @endif
                                                    @endif
                                                @elseif (!is_numeric($nominal))
                                                    <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                        disabled>Bayar</button>
                                                @endif
                                            @endif
                                        @elseif (empty($diskon1))
                                            @if (is_numeric($nominal))
                                                @php
                                                    $sum1 = $sum * ($tax / 100) + $sum;
                                                @endphp
                                                @if ($nominal == 0)
                                                    <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                        disabled>Bayar</button>
                                                @elseif ($nominal > 0)
                                                    @if ($nominal < $sum1)
                                                        <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                            disabled>Bayar</button>
                                                    @elseif ($nominal > $sum1)
                                                        <button wire:click="bayar()"
                                                            class="btn btn-primary btn-sm">Bayar</button>
                                                    @elseif ($nominal == $sum1)
                                                        <button wire:click="bayar()"
                                                            class="btn btn-primary btn-sm">Bayar</button>
                                                    @endif
                                                @endif
                                            @elseif (!is_numeric($nominal))
                                                <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                    disabled>Bayar</button>
                                            @endif
                                        @endif
                                    @endif
                                @elseif(empty($tax))
                                    @if (!empty($diskon1))
                                        @if ($diskon1->tipe == 1)
                                            @php
                                                $sum1 = $sum - ($diskon1->jumlah / 100) * $sum;
                                            @endphp
                                            @if (is_numeric($nominal))
                                                @if ($nominal == 0)
                                                    <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                        disabled>Bayar</button>
                                                @elseif ($nominal > 0)
                                                    @if ($nominal < $sum1)
                                                        <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                            disabled>Bayar</button>
                                                    @elseif ($nominal > $sum1)
                                                        <button wire:click="bayar()"
                                                            class="btn btn-primary btn-sm">Bayar</button>
                                                    @elseif ($nominal == $sum1)
                                                        <button wire:click="bayar()"
                                                            class="btn btn-primary btn-sm">Bayar</button>
                                                    @endif
                                                @endif
                                            @elseif (!is_numeric($nominal))
                                                <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                    disabled>Bayar</button>
                                            @endif
                                        @elseif ($diskon1->tipe == 2)
                                            @php
                                                $sum1 = $sum - $diskon1->jumlah;
                                            @endphp
                                            @if (is_numeric($nominal))
                                                @if ($nominal == 0)
                                                    <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                        disabled>Bayar</button>
                                                @elseif ($nominal > 0)
                                                    @if ($nominal < $sum1)
                                                        <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                            disabled>Bayar</button>
                                                    @elseif ($nominal > $sum1)
                                                        <button wire:click="bayar()"
                                                            class="btn btn-primary btn-sm">Bayar</button>
                                                    @elseif ($nominal == $sum1)
                                                        <button wire:click="bayar()"
                                                            class="btn btn-primary btn-sm">Bayar</button>
                                                    @endif
                                                @endif
                                            @elseif (!is_numeric($nominal))
                                                <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                    disabled>Bayar</button>
                                            @endif
                                        @endif
                                    @elseif (empty($diskon1))
                                        @if (is_numeric($nominal))
                                            @if ($nominal == 0)
                                                <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                    disabled>Bayar</button>
                                            @elseif ($nominal > 0)
                                                @if ($nominal < $sum)
                                                    <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                        disabled>Bayar</button>
                                                @elseif ($nominal > $sum)
                                                    <button wire:click="bayar()"
                                                        class="btn btn-primary btn-sm">Bayar</button>
                                                @elseif ($nominal == $sum)
                                                    <button wire:click="bayar()"
                                                        class="btn btn-primary btn-sm">Bayar</button>
                                                @endif
                                            @endif
                                        @elseif (!is_numeric($nominal))
                                            <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                disabled>Bayar</button>
                                        @endif
                                    @endif
                                @endif
                                @if (empty($pembayaran1->id))
                                @elseif (!empty($pembayaran1->id))
                                    <a href="javascript:void(0)" wire:click="hapus()" class="btn btn-sm btn-primary"
                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()">Kosongkan
                                        Keranjang</a>
                                @endif
                            </div>
                        @endif
                        <div class="block-content">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover">
                                    <thead class="bg-white">
                                        <tr>
                                            <th class="font-weight-bold" style="width: 5%">No</th>
                                            <th class="font-weight-bold">Name</th>
                                            <th class="font-weight-bold text-center">Qty</th>
                                            <th class="font-weight-bold">Price</th>
                                            <th class="text-center font-weight-bold" style="width: 10%"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pembayaran as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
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
                                                </td>
                                                <td style="width: 10%" class="text-center">
                                                    {{ $item->jumlah }} x
                                                </td>
                                                <td>
                                                    {{ Currency_IDR($item->total) }}
                                                    <a href="javascript:void(0)"
                                                        wire:click="edit_cart({{ $item->id }})"
                                                        data-bs-toggle="modal" data-bs-target="#cek">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>
                                                </td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0)"
                                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                        wire:click="delete({{ $item->id }})" data-toggle="tooltip"
                                                        title="Hapus">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 d-flex flex-column">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Bayar</h3>
                        </div>
                        <div class="block-content">
                            Sub Total : <input type="text" value="{{ Currency_IDR($sum) }}" class="form-control"
                                disabled>
                            <br>
                            Bayar : <input type="number" oninput="this.value =
                            !!this.value && Math.abs(this.value) >= 1 ? Math.abs(this.value) : null" wire:model="nominal" class="form-control">
                            <br>
                            Nama Pembeli : <input type="text" wire:model="nama_pembeli"
                                class="form-control @error('nama_pembeli') is-invalid @enderror"
                                placeholder="Masukan Nama Pembeli">
                            @error('nama_pembeli')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <br>
                            Nomor Hp : <input type="number" wire:model="no_hp"
                                class="form-control @error('no_hp') is-invalid @enderror"
                                placeholder="Masukan Nomor Hp">
                            @error('no_hp')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <br>
                            Email : <input type="email" wire:model.lazy="email"
                                class="form-control @error('email') is-invalid @enderror" placeholder="Masukan Email">
                            @error('email')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <br>
                            Pilih Meja :
                            <select wire:model.lazy="table_id"
                                class="form-select @error('table_id') is-invalid @enderror" id="">
                                <option value="0">Pilih Meja</option>
                                @foreach ($meja as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_meja }}</option>
                                @endforeach
                            </select>
                            @error('table_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <br>
                            <div class="row">
                                <div class="col-6">
                                    <Label>Diskon</Label>
                                    <select wire:model="discount_id" class="form-select">
                                        <option value=" ">Pilih Diskon</option>
                                        @foreach ($diskon_menu as $item)
                                            <option value="{{ $item->id }}">
                                                @if ($item->tipe == 1)
                                                    {{ $item->jumlah }} %
                                                @elseif ($item->tipe == 2)
                                                    {{ Currency_IDR($item->jumlah) }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label>Pajak <span>%</span></label>
                                    <input type="text" wire:model="tax" disabled class="form-control">
                                </div>
                            </div>
                            <br>
                        </div>
                    </div>
                </div>
            @else
                <div class="col-lg-12">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Pilih Menu</h3>
                        </div>
                        <div class="block-content">
                            <div class="row">
                                <div class="col-8">
                                    <div class="row">
                                        <div class="mb-3 col-4 d-flex">
                                            <select class="form-select" wire:model="category_id">
                                                <option value="0">All</option>
                                                @foreach ($kategori as $item)
                                                    <option value="{{ $item->nama_kategori }}">
                                                        {{ $item->nama_kategori }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="input-group">
                                        <span class="input-group-text"><i
                                                class="fa-regular fa-magnifying-glass"></i></span>
                                        <input class="form-control" type="text" placeholder="Cari Sesuatu.."
                                            wire:model="search">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="block-content">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-vcenter">
                                    <thead>
                                        <tr>
                                            <th class="text-center">
                                                <a wire:click.prevent="sortBy('id')" role="button"
                                                    href="javascript:void(0)">
                                                    #
                                                    @if ($sortField == 'id')
                                                        @if ($sortAsc == 'asc')
                                                            <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>
                                                        @else
                                                            <i class="fa fa-sort-alpha-desc" aria-hidden="true"></i>
                                                        @endif
                                                    @else
                                                        <i class="fa fa-sort" aria-hidden="true"></i>
                                                    @endif
                                                </a>
                                            </th>
                                            <th>
                                                <a wire:click.prevent="sortBy('nama_menu')" role="button"
                                                    href="javascript:void(0)">
                                                    Name Menu
                                                    @if ($sortField == 'nama_menu')
                                                        @if ($sortAsc == 'asc')
                                                            <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>
                                                        @else
                                                            <i class="fa fa-sort-alpha-desc" aria-hidden="true"></i>
                                                        @endif
                                                    @else
                                                        <i class="fa fa-sort" aria-hidden="true"></i>
                                                    @endif
                                                </a>
                                            </th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($menu as $item)
                                            <tr>
                                                <td class="text-center font-size-sm">
                                                    {{ $loop->iteration }}
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $item->nama_menu }}
                                                </td>
                                                <td class="font-size-sm">
                                                    <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                                                        wire:click="cek({{ $item->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#cek">Pilih
                                                        Pesanan</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4">
                                                    <div class="mt-5 col-sm-12">
                                                        <h2 class="text-center font-weight-bold text-primary">No
                                                            Products Found
                                                        </h2>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                                <div class="row">
                                    <div class="col-6 text-end float-end pull-end">
                                        {{ $menu->links('vendor.livewire.bootstrap') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@push('scripts')
    <script>
        Livewire.emit('pembelianUpdated');
    </script>
@endpush
