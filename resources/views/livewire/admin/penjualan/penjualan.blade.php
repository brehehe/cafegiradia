<div>
    @include('livewire.admin.penjualan.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Penjualan</div>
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
                                        <th class="font-weight-bold">Price</th>
                                        <th class="text-center font-weight-bold" style="width: 5%"><i
                                                class="fa fa-cog"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pembayaran as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->menu->nama_menu }}</td>
                                            <td style="width: 10%">
                                                <a href="javascript:void(0)"
                                                    wire:click="kurang('1',{{ $item->menu->id }})">
                                                    <i class="fa fa-minus"></i>
                                                </a href="javascript:void(0)">
                                                {{ $item->jumlah }}
                                                <a href="javascript:void(0)"
                                                    wire:click="tambah('1',{{ $item->menu->id }})">
                                                    <i class="fa fa-plus"></i>
                                                </a href="javascript:void(0)">
                                            </td>
                                            <td>{{ Currency_IDR($item->total) }}</td>
                                            <td class="text-center"><button wire:click="delete({{ $item->id }})"
                                                    class="btn btn-pill btn-sm btn-danger btn-air-danger"
                                                    data-toggle="tooltip" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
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
                                                <option value="{{ $item->id }}">{{ $item->nama_kategori }}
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
                                            #
                                        </th>
                                        <th>Name</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($category_id))
                                        @forelse ($menu->where('category_id', $category_id) as $item)
                                            <tr>
                                                <td class="text-center font-size-sm">
                                                    {{ $loop->iteration }}
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $item->nama_menu }}
                                                </td>
                                                <td class="font-size-sm">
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
                                    @elseif (empty($category_id))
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
                                    @endif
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
                        Nama Pembeli : <input type="text" wire:model="nama_pembeli"
                            class="form-control @error('nama_pembeli') is-invalid @enderror"
                            placeholder="Masukan Nama Pembeli">
                        @error('nama_pembeli')<span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <br>
                        Nomor Hp : <input type="number" wire:model="no_hp"
                            class="form-control @error('no_hp') is-invalid @enderror" placeholder="Masukan Nomor Hp">
                        @error('no_hp')<span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <br>
                        Email : <input type="email" wire:model.lazy="email"
                            class="form-control @error('email') is-invalid @enderror" placeholder="Masukan Email">
                        @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <br>
                        Pilih Meja :
                        <select wire:model.lazy="table_id" class="form-select @error('table_id') is-invalid @enderror"
                            id="">
                            <option value="0">Pilih Meja</option>
                            @foreach ($meja as $item)
                                <option value="{{ $item->id }}">{{ $item->nama_meja }}</option>
                            @endforeach
                        </select>
                        @error('table_id')<span class="invalid-feedback d-block">{{ $message }}</span>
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
        </div>
    </div>
</div>
@push('scripts')
    <script>
        Livewire.emit('pembelianUpdated')
    </script>
@endpush
