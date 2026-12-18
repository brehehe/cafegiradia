<div>
    @include('livewire.superadmin.pembelian.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Pembelian</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="row">
            <div class="col-lg-8">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Cart</h3>
                    </div>
                    <div class="block-content">
                        @if (empty($pembayaran1->id))
                        @elseif (!empty($pembayaran1->id))
                            <a href="javascript:void(0)" wire:click="hapus()"
                                class="mb-2 btn btn-sm btn-primary">Hapus</a>
                        @endif
                    </div>
                    <div class="block-content">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="bg-white">
                                    <tr>
                                        <th class="font-weight-bold" style="width: 5%">No</th>
                                        <th class="font-weight-bold" style="width: 30%">Name</th>
                                        <th class="font-weight-bold">Qty</th>
                                        <th class="font-weight-bold">Harga Beli</th>
                                        <th class="font-weight-bold">Total</th>
                                        <th class="text-center font-weight-bold" style="width: 5%"><i
                                                class="fa fa-cog"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pembayaran as $item)
                                        <tr>
                                            <td>
                                                {{ $loop->iteration }}
                                            </td>
                                            <td>{{ $item->menu->nama_menu }}</td>
                                            <td>
                                                {{ $item->jumlah }}
                                            </td>
                                            <td>
                                                {{ Currency_IDR($item->harga_beli) }}
                                            </td>
                                            <td>{{ Currency_IDR($item->total) }}</td>
                                            <td class="text-center" style="width: 15%">
                                                <button type="button" class="btn btn-primary btn-sm btn-air-primary"
                                                    data-bs-toggle="modal" data-bs-target="#edit"
                                                    wire:click="edit({{ $item->id }},{{ $item->menu_id }},'2')"><i
                                                        class="fa fa-plus"></i></button>
                                                <button wire:click="delete({{ $item->id }})"
                                                    class="btn btn-pill btn-sm btn-danger btn-air-danger"
                                                    data-toggle="tooltip" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="block-content">
                        Total Harga :
                        <b>
                            @if (!empty($tax_id))
                                @if (is_numeric($tax_id))
                                    @if (!empty($diskon1))
                                        @if ($diskon1->tipe == 1)
                                            @php
                                                $sum1 = $sum - ($diskon1->jumlah / 100) * $sum;
                                            @endphp
                                            {{ Currency_IDR($sum1 * ($tax_id / 100) + $sum1) }}
                                        @elseif ($diskon1->tipe == 2)
                                            @php
                                                $sum1 = $sum - $diskon1->jumlah;
                                            @endphp
                                            {{ Currency_IDR($sum1 * ($tax_id / 100) + $sum1) }}
                                        @endif
                                    @elseif (empty($diskon1))
                                        <b>{{ Currency_IDR($sum * ($tax_id / 100) + $sum) }}</b>
                                    @endif
                                @endif
                            @elseif (empty($tax_id))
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
                        @if (!empty($tax_id))
                            @if (is_numeric($tax_id))
                                @if (!empty($diskon1))
                                    @if ($diskon1->tipe == 1)
                                        @php
                                            $sum1 = $sum - ($diskon1->jumlah / 100) * $sum;
                                            $sum2 = $sum1 * ($tax_id / 100) + $sum1;
                                        @endphp
                                        @if (is_numeric($nominal))
                                            @if ($nominal == 0)
                                                (Bayar Tidak Boleh Kosong)
                                            @elseif ($nominal > 0)
                                                @if ($nominal < $sum2)
                                                    <b>{{ Currency_IDR($sum2 - $nominal) }}
                                                        (kurang)</b>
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
                                            $sum2 = $sum1 * ($tax_id / 100) + $sum1;
                                        @endphp
                                        @if (is_numeric($nominal))
                                            @if ($nominal == 0)
                                                (Bayar Tidak Boleh Kosong)
                                            @elseif ($nominal > 0)
                                                @if ($nominal < $sum2)
                                                    <b>{{ Currency_IDR($sum2 - $nominal) }}
                                                        (kurang)</b>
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
                                                    $sum1 = $sum * ($tax_id / 100) + $sum;
                                                @endphp
                                                <b>{{ Currency_IDR($sum1 - $nominal) }} (kurang)</b>
                                            @elseif ($nominal > $sum)
                                                @php
                                                    $sum1 = $sum * ($tax_id / 100) + $sum;
                                                @endphp
                                                <b>{{ Currency_IDR($nominal - $sum1) }}</b>
                                            @elseif ($nominal == $sum)
                                                @php
                                                    $sum1 = $sum * ($tax_id / 100) + $sum;
                                                @endphp
                                                <b>{{ Currency_IDR($nominal - $sum1) }}</b>
                                            @endif
                                        @endif
                                    @elseif (!is_numeric($nominal))
                                        (Bayar Tidak Boleh Kosong)
                                    @endif
                                @endif
                            @endif
                        @elseif(empty($tax_id))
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
                                                <b>{{ Currency_IDR($sum1 - $nominal) }} (kurang)</b>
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
                                                <b>{{ Currency_IDR($sum1 - $nominal) }} (kurang)</b>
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
                                            <b>{{ Currency_IDR($sum - $nominal) }} (kurang)</b>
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

                        @if (!empty($tax_id))
                            @if (is_numeric($tax_id))
                                @if (!empty($diskon1))
                                    @if ($diskon1->tipe == 1)
                                        @php
                                            $sum1 = $sum - ($diskon1->jumlah / 100) * $sum;
                                            $sum2 = $sum1 * ($tax_id / 100) + $sum1;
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
                                            $sum2 = $sum1 * ($tax_id / 100) + $sum1;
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
                                        @if ($nominal == 0)
                                            <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                disabled>Bayar</button>
                                        @elseif ($nominal > 0)
                                            @if ($nominal < $sum)
                                                @php
                                                    $sum1 = $sum * ($tax_id / 100) + $sum;
                                                @endphp
                                                <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                    disabed>Bayar</button>
                                            @elseif ($nominal > $sum)
                                                @php
                                                    $sum1 = $sum * ($tax_id / 100) + $sum;
                                                @endphp
                                                <button wire:click="bayar()"
                                                    class="btn btn-primary btn-sm">Bayar</button>
                                            @elseif ($nominal == $sum)
                                                @php
                                                    $sum1 = $sum * ($tax_id / 100) + $sum;
                                                @endphp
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
                        @elseif(empty($tax_id))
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
                                                disabled>bayar</button>
                                        @elseif ($nominal > 0)
                                            @if ($nominal < $sum1)
                                                <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                                    disabled>bayar</button>
                                            @elseif ($nominal > $sum1)
                                                <button wire:click="bayar()"
                                                    class="btn btn-primary btn-sm">bayar</button>
                                            @elseif ($nominal == $sum1)
                                                <button wire:click="bayar()"
                                                    class="btn btn-primary btn-sm">bayar</button>
                                            @endif
                                        @endif
                                    @elseif (!is_numeric($nominal))
                                        <button wire:click="bayar()" class="btn btn-primary btn-sm"
                                            disabled>bayar</button>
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
                                            <button wire:click="bayar()" class="btn btn-primary btn-sm">Bayar</button>
                                        @elseif ($nominal == $sum)
                                            <button wire:click="bayar()" class="btn btn-primary btn-sm">Bayar</button>
                                        @endif
                                    @endif
                                @elseif (!is_numeric($nominal))
                                    <button wire:click="bayar()" class="btn btn-primary btn-sm" disabled>Bayar</button>
                                @endif
                            @endif
                        @endif
                        <br>
                        <br>
                    </div>
                </div>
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
                                            <option value="">All</option>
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
                                    <span class="input-group-text"><i class="fa-regular fa-magnifying-glass"></i></span>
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
                                            <a wire:click.prevent="sortBy('id')" role="button" href="javascript:void(0)">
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
                                            <a wire:click.prevent="sortBy('nama_menu')" role="button" href="javascript:void(0)">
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
                                        <th>
                                            <a wire:click.prevent="sortBy('harga_jual')" role="button" href="javascript:void(0)">
                                                Harga
                                                @if ($sortField == 'harga_jual')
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
                                                {{ Currency_IDR($item->harga_jual) }}
                                            </td>
                                            <td class="font-size-sm text-center">
                                                <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                                                    wire:click="addToCart({{ $item->id }},'1')">Pilih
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
            <div class="col-lg-4 d-flex flex-column">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Bayar</h3>
                    </div>
                    <div class="block-content">
                        Sub Total : <input type="text" value="{{ Currency_IDR($sum) }}" class="form-control"
                            disabled>
                        <br>
                        Bayar : <input type="number" wire:model="nominal" class="form-control">
                        <br>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3 row">
                                    <div class="col-sm-12">
                                        <label class="col-sm-3 col-form-label">Supplier</label>
                                        <div class="input-group">
                                            <select wire:model.lazy="supplier_id"
                                                class="form-select @error('supplier_id') is-invalid @enderror">
                                                <option value=" ">Supplier</option>
                                                @foreach ($supplier1 as $item)
                                                    <option value="{{ $item->id }}">
                                                        {{ ucwords(strtolower($item->nama_lengkap)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#supplier" wire:click="supplier()"><i
                                                    class="fa fa-plus"></i>
                                                Supplier</button>
                                            @error('supplier_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        {{-- <div class="row">
                            <div class="col-6">
                                <Label>Diskon</Label>
                                <select wire:model="discount_id" class="form-select">
                                    <option value=" ">Pilih Diskon</option>
                                    @foreach ($diskon as $item)
                                        <option value="{{ $item->id }}">
                                            @if ($item->tipe == 1)
                                                {{ $item->jumlah }} %
                                            @elseif ($item->tipe == 2)
                                                {{ Currency_IDR($item->jumlah) }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal"
                                    wire:click="modal()">Tambah Diskon</a>
                            </div>
                            <div class="col-6">
                                <label>Pajak <span>%</span></label>
                                <input type="text" wire:model="tax_id" class="form-control">
                            </div>
                        </div> --}}
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
