<div>
    @include('livewire.superadmin.menu.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Menu</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($type == 'data')
                            <a href="/superadmin/menu/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @elseif ($type == 'tambah' || is_numeric($type))
                            <a href="/superadmin/menu/data" class="btn rounded-pill btn-hero btn-dark"><i
                                    class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            @if ($type == 'data')
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Menu</h3>
                </div>
                <div class="mb-4 block-content">
                    <div class="row">
                        <div class="col-2">
                            <select class="form-select" wire:model="perPage">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div class="col-2">
                            <select class="form-select" wire:model="name_category">
                                <option value="0">All</option>
                                @foreach ($kategori1 as $item)
                                    <option value="{{ $item->nama_kategori }}">{{ $item->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-magnifying-glass"></i></span>
                                <input class="form-control" type="text" placeholder="Cari Sesuatu.."
                                    wire:model="search">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th>
                                    <a wire:click.prevent="sortBy('nama_menu')" role="button" href="javascript:void(0)">
                                        Nama Menu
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
                                    <a wire:click.prevent="sortBy('nama_kategori')" role="button"
                                        href="javascript:void(0)">
                                        Kategori
                                        @if ($sortField == 'nama_kategori')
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
                                    Pricing
                                </th>
                                <th>
                                    In Stock
                                </th>
                                <th>
                                    Alert At
                                </th>
                                <th>
                                    Opsi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menu as $result)
                                <tr>
                                    <td class="font-size-sm">
                                        {{ $result->nama_menu }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->nama_kategori }}
                                    </td>
                                    <td class="font-size-sm">
                                        @if ($result->opsi_variant == 1)
                                            @php
                                                $sub_menu = \App\Models\Submenu::where('opsi_variant', $result->opsi_variant)
                                                    ->where('menu_id', $result->id)
                                                    ->get();
                                            @endphp
                                            @if ($sub_menu->count() == 1)
                                                {{ Currency_IDR($sub_menu->first()->harga) }}
                                            @else
                                                {{ $sub_menu->count() }} Price
                                            @endif
                                        @elseif ($result->opsi_variant == 0)
                                            @php
                                                $sub_menu = \App\Models\Submenu::where('opsi_variant', $result->opsi_variant)
                                                    ->where('menu_id', $result->id)
                                                    ->first();
                                            @endphp
                                            {{ Currency_IDR($sub_menu->harga) }}
                                        @endif
                                    </td>
                                    <td class="font-size-sm">
                                        @php
                                            $sub_menu = \App\Models\Submenu::where('opsi_variant', $result->opsi_variant)
                                                ->where('menu_id', $result->id)
                                                ->get();
                                        @endphp
                                        {{ $sub_menu->sum('in_stock') }} Stok
                                    </td>
                                    <td class="font-size-sm">
                                        @if ($result->opsi_variant == 1)
                                            @php
                                                $sub_menu = \App\Models\Submenu::where('opsi_variant', $result->opsi_variant)
                                                    ->where('menu_id', $result->id)
                                                    ->get();
                                            @endphp
                                            <table>
                                                <tbody>
                                                    @foreach ($sub_menu as $item)
                                                        @if ($item->in_stock <= $item->alert_at)
                                                            @if ($item->in_stock >= '1')
                                                                <tr>
                                                                    <td>{{ $item->nama_varian }} - Low Stock </td>
                                                                </tr>
                                                            @elseif($item->in_stock == '0')
                                                                <tr>
                                                                    <td>{{ $item->nama_varian }} - Out Of Stock </td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @elseif ($result->opsi_variant == 0)
                                            @php
                                                $sub_menu = \App\Models\Submenu::where('opsi_variant', $result->opsi_variant)
                                                    ->where('menu_id', $result->id)
                                                    ->first();
                                            @endphp
                                            <table>
                                                <tbody>
                                                    @if ($sub_menu->in_stock <= $sub_menu->alert_at)
                                                        @if ($sub_menu->in_stock >= '1')
                                                            <tr>
                                                                <td>Low Stock </td>
                                                            </tr>
                                                        @elseif($sub_menu->in_stock == '0')
                                                            <tr>
                                                                <td>Out Of Stock </td>
                                                            </tr>
                                                        @endif
                                                    @endif
                                                </tbody>
                                            </table>
                                        @endif
                                    </td>
                                    <td class="text-center font-size-sm">
                                        <button type="button" class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                            data-bs-toggle="modal" data-bs-target="#view"
                                            wire:click="view({{ $result->id }})"><i class="fa fa-eye"></i>
                                        </button>
                                        <a href="/superadmin/menu/{{ $result->id }}"
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        @php
                                            $data = App\Models\Menu::where('akun_id', auth()->user()->akun_id)
                                                ->where('delete', '1')
                                                ->find($result->id);
                                            $submenu = App\Models\Submenu::where('akun_id', Auth::user()->akun_id)
                                                ->where('menu_id', $result->id)
                                                ->first();
                                        @endphp
                                        <button
                                            onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                            wire:click="delete({{ $result->id }})"
                                            @if ($submenu->avg_cost_ingridients) disabled @endif
                                            class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip"
                                            title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                    <div class="row">
                        <div class="col-6 d-flex align-item-center">
                            Showing {{ $menu->firstItem() }} to {{ $menu->lastItem() }} out of
                            {{ $menu->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $menu->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            @elseif ($type == 'all')
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Menu</h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-6">
                            <div class="row">
                                <div class="mb-3 col-8 d-flex">
                                    <select class="form-select" wire:model="member_id">
                                        <option value="0">All</option>
                                        @foreach ($user as $item)
                                            @if ($item->role == 'super_admin')
                                                <option value="{{ $item->akun_id }}">{{ $item->nama_cafe }}
                                                    (Giradia
                                                    Admin)
                                                </option>
                                            @endif
                                            @if ($item->role == 'admin')
                                                <option value="{{ $item->akun_id }}">
                                                    {{ $item->nama_cafe }} </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-2">
                            <select class="form-select" wire:model="perPage">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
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
                                        Nama Menu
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
                                    <a wire:click.prevent="sortBy('nama_kategori')" role="button"
                                        href="javascript:void(0)">
                                        Kategori
                                        @if ($sortField == 'nama_kategori')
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
                                    <a wire:click.prevent="sortBy('harga_jual')" role="button"
                                        href="javascript:void(0)">
                                        Harga Jual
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
                                <th>
                                    <a wire:click.prevent="sortBy('akun_id')" role="button" href="javascript:void(0)">
                                        Member ID
                                        @if ($sortField == 'akun_id')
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
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menus as $result)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        <strong>{{ $menus->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->nama_menu }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->nama_kategori }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ Currency_IDR($result->harga_jual) }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->user_1->nama_cafe }}
                                    </td>
                                    <td class="text-center font-size-sm">
                                        <button type="button" class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                            data-bs-toggle="modal" data-bs-target="#view"
                                            wire:click="view({{ $result->id_menu }})"><i class="fa fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                    <div class="row">
                        <div class="col-6 d-flex align-item-center">
                            Showing {{ $menus->firstItem() }} to {{ $menus->lastItem() }} out of
                            {{ $menus->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $menus->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            @elseif($type == 'tambah' || is_numeric($type))
                <div class="block-header block-header-default">
                    <h3 class="block-title">Form Menu</h3>
                </div>
                <div class="block-content block-content-full">
                    @if (!$edit)
                        <form wire:submit.prevent="submit()">
                    @endif
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Upload Foto</label>
                        <div class="col-sm-9">
                            <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                x-on:livewire-upload-finish="isUploading = false"
                                x-on:livewire-upload-error="isUploading = false"
                                x-on:livewire-upload-progress="progress = $event.detail.progress">
                                <input wire:model="foto" type="file"
                                    class="form-control @error('foto') is-invalid @enderror">
                                <div x-show="isUploading">
                                    <progress max="100" x-bind:value="progress"></progress>
                                </div>
                            </div>
                            @error('foto')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Preview Foto</label>
                        <div class="col-sm-9">
                            @if ($foto)
                                <img src="{{ $foto->temporaryUrl() }}" class="img-fluid"
                                    style="height: 400px;object-fit: contain;">
                            @else
                                @if (is_numeric($type))
                                    @if (!empty($foto_preview))
                                        <img src="{{ asset('storage/' . $foto_preview) }}" class="img-fluid"
                                            style="height: 400px;object-fit: contain;">
                                        <br><a href="javascript:void(0)" wire:click="delete_foto({{ $data_id }})"
                                            class="btn btn-primary">Hapus Foto</a>
                                    @elseif (empty($foto_preview))
                                        <img src="{{ asset('assets/admin/images/no-image.png') }}"
                                            class="img-fluid" style="height: 400px;object-fit: contain;">
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama</label>
                        <div class="col-sm-9">
                            <input class="form-control @error('nama_menu') is-invalid @enderror" type="text"
                                placeholder="Nama..." wire:model="nama_menu">
                            @error('nama_menu')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kategori</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <select wire:model="nama_kategori"
                                    class="form-select @error('nama_kategori') is-invalid @enderror">
                                    @foreach ($kategori1 as $item)
                                        <option value="{{ $item->nama_kategori }}">
                                            {{ ucwords(strtolower($item->nama_kategori)) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#modal" wire:click="modal()"><i class="fa fa-plus"></i>
                                    Kategori</button>
                                @error('nama_kategori')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror

                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Deskripsi</label>
                        <div class="col-sm-9">
                            <textarea wire:model="deskripsi" class="form-control" placeholder="Deskripsi..."></textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    @if (is_numeric($type))
                        @php
                            $cek_menu = App\Models\Menu::where('akun_id', auth()->user()->akun_id)
                                ->where('delete', '1')
                                ->find($type);
                        @endphp
                        @if ($cek_menu->opsi_variant == 0)
                            @php
                                $cek_submenu = App\Models\Submenu::where('akun_id', Auth::user()->akun_id)
                                    ->where('menu_id', $type)
                                    ->first();
                            @endphp
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Opsi Varian</label>
                                <div class="col-sm-9">
                                    <div class="form-check form-switch form-check-inline">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="example-switch-inline1" wire:model="opsi_variant"
                                            @if (!empty($cek_submenu->avg_cost_ingridients)) disabled @endif>
                                        <label class="form-check-label" for="example-switch-inline1">Add
                                            Variant</label>
                                    </div>
                                </div>
                            </div>
                        @else
                            @php
                                $cek_submenu = App\Models\Submenu::where('akun_id', Auth::user()->akun_id)
                                    ->where('menu_id', $type)
                                    ->sum('avg_cost_ingridients');
                            @endphp
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Opsi Varian</label>
                                <div class="col-sm-9">
                                    <div class="form-check form-switch form-check-inline">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="example-switch-inline1" wire:model="opsi_variant"
                                            @if ($cek_submenu) disabled @endif>
                                        <label class="form-check-label" for="example-switch-inline1">Add
                                            Variant</label>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($opsi_variant == 1)
                            <hr>
                            <div class="mb-5 row">
                                <label class="col-sm-3 col-form-label">Price</label>
                                <div class="col-sm-9">
                                    <a href="javascript:void(0)" wire:click="variant({{ $type }})"
                                        data-bs-toggle="modal" data-bs-target="#variant"
                                        class="mb-3 btn btn-primary w-100">
                                        Add Varian
                                    </a>
                                    <div class="row">
                                        @foreach ($submenu as $item)
                                            <div class="input-group">
                                                <input type="text" placeholder="Nama Varian"
                                                    class="form-control form-control-sm @error('varian_edit') is-invalid @enderror"
                                                    value="{{ $item->nama_varian }}" disabled
                                                    placeholder="Nama Varian..." style="width: 100px;">
                                                <input type="number" placeholder="Harga Jual"
                                                    class="form-control form-control-sm @error('harga_edit') is-invalid @enderror"
                                                    value="{{ $item->harga }}" disabled autofocus
                                                    placeholder="Harga Jual..." style="width: 100px;">
                                                <a href="javascript:void(0)"
                                                    wire:click="edit_varian({{ $item->id }})"
                                                    data-bs-toggle="modal" data-bs-target="#edit_varian"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fa fa-pencil-alt"></i>
                                                </a>
                                                <button href="javascript:void(0)"
                                                    wire:click="delete_varian({{ $item->id }})"
                                                    @if (!empty($item->avg_cost_ingridients)) disabled @endif
                                                    class="btn btn-sm btn-danger">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Inventory</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Nama Varian</th>
                                                    <th>In Stock</th>
                                                    <th>Alert At</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($submenu as $item)
                                                    <tr>
                                                        <td>{{ $item->nama_varian }}</td>
                                                        <td>
                                                            <center>
                                                                <input type="number" value="{{ $item->in_stock }}"
                                                                    class="form-control form-control-sm w-50"
                                                                    placeholder="0" disabled>
                                                            </center>
                                                        </td>
                                                        <td>
                                                            <center>
                                                                <input type="number" value="{{ $item->alert_at }}"
                                                                    class="form-control form-control-sm w-50"
                                                                    placeholder="0" disabled>
                                                            </center>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <center>
                                        <span class="text-secondary fs-sm">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            Stok barang tidak dapat diubah setelah menyimpan
                                            barang, jadi pastikan
                                            bahwa itu benar!
                                        </span>
                                    </center>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Harga Beli</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Nama Varian</th>
                                                    <th>Harga Beli</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($submenu as $item)
                                                    <tr>
                                                        <td>{{ $item->nama_varian }}</td>
                                                        <td>
                                                            <center>
                                                                <input type="number"
                                                                    class="form-control form-control-sm w-50"
                                                                    value="{{ $item->avg_cost }}" placeholder="0"
                                                                    disabled>
                                                            </center>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @elseif ($opsi_variant == 0)
                            <hr>
                            <div class="mb-5 row">
                                <label class="col-sm-3 col-form-label">Harga</label>
                                <div class="col-sm-9">
                                    <div class="row">
                                        <div class="input-group">
                                            <input type="number" placeholder="Harga Jual"
                                                class="form-control form-control-sm @error('harga') is-invalid @enderror"
                                                wire:model="harga" @if ($avg_cost_ingridients) disabled @endif
                                                autofocus placeholder="Harga Jual...">
                                            @error('harga')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Inventory</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>In Stock</th>
                                                    <th>Alert At</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <center>
                                                            <input type="number" wire:model="in_stock"
                                                                @if ($avg_cost_ingridients) disabled @endif
                                                                class="form-control form-control-sm w-50"
                                                                placeholder="0">
                                                        </center>
                                                    </td>
                                                    <td>
                                                        <center>
                                                            <input type="number" wire:model="alert_at"
                                                                @if ($avg_cost_ingridients) disabled @endif
                                                                class="form-control form-control-sm w-50"
                                                                placeholder="0">
                                                        </center>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <center>
                                        <span class="text-secondary fs-sm">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            Stok barang tidak dapat diubah setelah menyimpan
                                            barang, jadi pastikan
                                            bahwa itu benar!
                                        </span>
                                    </center>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Harga Beli</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Harga Beli</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <center>
                                                            <input type="number"
                                                                class="form-control form-control-sm w-50"
                                                                @if ($avg_cost_ingridients) disabled @endif
                                                                wire:model="harga_beli" placeholder="0">
                                                        </center>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Opsi Varian</label>
                            <div class="col-sm-9">
                                <div class="form-check form-switch form-check-inline">
                                    <input class="form-check-input" type="checkbox" value=""
                                        id="example-switch-inline1" wire:model="opsi_variant">
                                    <label class="form-check-label" for="example-switch-inline1">Add
                                        Variant</label>
                                </div>
                            </div>
                        </div>
                        @if ($opsi_variant == 1)
                            <hr>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label"></label>
                                <div class="col-sm-9">
                                    <span class="btn btn-primary w-100"
                                        wire:click.debounce.300ms="add({{ $i }})">Tambah
                                        Varian</span>
                                </div>
                            </div>
                            <div class="mb-5 row">
                                <label class="col-sm-3 col-form-label">Price</label>
                                <div class="col-sm-9">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <input type="text" placeholder="Nama Varian" wire:model="nama_varian.0"
                                                    class="form-control form-control-sm @error('nama_varian.0') is-invalid @enderror">
                                                @error('nama_varian.0')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <input type="number" placeholder="Harga Jual" wire:model="harga.0"
                                                    class="form-control form-control-sm @error('harga.0') is-invalid @enderror">
                                                @error('harga.0')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @foreach ($inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <input type="text" placeholder="Nama Varian"
                                                        wire:model="nama_varian.{{ $value }}"
                                                        class="form-control form-control-sm @error('nama_varian.' . $value) is-invalid @enderror"
                                                        @if (empty($nama_varian[$value])) required @endif>
                                                    @error('nama_varian.' . $value)
                                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-5">
                                                <div class="form-group">
                                                    <input type="number" placeholder="Harga Jual"
                                                        wire:model="harga.{{ $value }}"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-1">
                                                <div class="form-group">
                                                    <span wire:click.prevent="remove({{ $key }})"
                                                        class="btn btn-danger fa fa-close"></span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Inventory</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Nama Varian</th>
                                                    <th>In Stock</th>
                                                    <th>Alert At</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ $nama_varian[0] ?? '' }}</td>
                                                    <td>
                                                        <center>
                                                            <input type="number" wire:model="in_stock.0"
                                                                class="form-control form-control-sm w-50"
                                                                placeholder="0" value="0">
                                                        </center>
                                                    </td>
                                                    <td>
                                                        <center>
                                                            <input type="number" wire:model="alert_at.0"
                                                                class="form-control form-control-sm w-50"
                                                                placeholder="0">
                                                        </center>
                                                    </td>
                                                </tr>
                                                @foreach ($inputs as $key => $value)
                                                    <tr>
                                                        <td>{{ $nama_varian[$value] ?? '' }}</td>
                                                        <td>
                                                            <center>
                                                                <input type="number"
                                                                    wire:model="in_stock.{{ $value }}"
                                                                    class="form-control form-control-sm w-50"
                                                                    placeholder="0">
                                                            </center>
                                                        </td>
                                                        <td>
                                                            <center>
                                                                <input type="number"
                                                                    wire:model="alert_at.{{ $value }}"
                                                                    class="form-control form-control-sm w-50"
                                                                    placeholder="0">
                                                            </center>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <center>
                                        <span class="text-secondary fs-sm">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            Stok barang tidak dapat diubah setelah menyimpan
                                            barang, jadi pastikan
                                            bahwa itu benar!
                                        </span>
                                    </center>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Harga Beli</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Nama Varian</th>
                                                    <th>Harga Beli</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ $nama_varian[0] ?? '' }}</td>
                                                    <td>
                                                        <center>
                                                            <input type="number" wire:model="harga_beli.0"
                                                                class="form-control form-control-sm w-50"
                                                                placeholder="0" value="0">
                                                        </center>
                                                    </td>
                                                </tr>
                                                @foreach ($inputs as $key => $value)
                                                    <tr>
                                                        <td>{{ $nama_varian[$value] ?? '' }}</td>
                                                        <td>
                                                            <center>
                                                                <input type="number"
                                                                    wire:model="harga_beli.{{ $value }}"
                                                                    class="form-control form-control-sm w-50"
                                                                    placeholder="0">
                                                            </center>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @else
                            <hr>
                            <div class="mb-5 row">
                                <label class="col-sm-3 col-form-label">Price</label>
                                <div class="col-sm-9">
                                    <div class="row">
                                        <div class="form-group">
                                            <input type="number" placeholder="Harga Jual" wire:model="harga"
                                                class="form-control form-control-sm @error('harga') is-invalid @enderror">
                                            @error('harga')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Inventory</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>In Stock</th>
                                                    <th>Alert At</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <center>
                                                            <input type="number" wire:model="in_stock"
                                                                class="form-control form-control-sm w-50"
                                                                placeholder="0" value="0">
                                                        </center>
                                                    </td>
                                                    <td>
                                                        <center>
                                                            <input type="number" wire:model="alert_at"
                                                                class="form-control form-control-sm w-50"
                                                                placeholder="0">
                                                        </center>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <center>
                                        <span class="text-secondary fs-sm">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            Stok barang tidak dapat diubah setelah menyimpan
                                            barang, jadi pastikan
                                            bahwa itu benar!
                                        </span>
                                    </center>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Harga Beli</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Harga Beli</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <center>
                                                            <input type="number" wire:model="harga_beli"
                                                                class="form-control form-control-sm w-50"
                                                                placeholder="0" value="0">
                                                        </center>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                    @if (count($topping) > 0)
                        <hr>
                        <div class="mb-4 row">
                            <label class="col-sm-3 col-form-label">Modifier</label>
                            <div class="col-sm-9">
                                <div class="space-y-2">
                                    @foreach ($topping as $item)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                value="{{ $item->id }}" id="example-checkbox-default1"
                                                name="example-checkbox-default1" wire:model="selectTopping">
                                            <label class="form-check-label"
                                                for="example-checkbox-default1">{{ $item->nama_topping }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                    <button class="btn btn-primary w-100" type="submit" id="submit"><i
                            class="fa-solid fa-check me-2"></i>
                        Submit
                    </button>
                    </form>
                </div>
            @endif
        </div>
        @if (is_numeric($type))
            @include('livewire.superadmin.menu.modal')
        @endif
    </div>
    @push('scripts')
        <script type="text/javascript">
            ClassicEditor
                .create(document.querySelector('#editor'))
                .then(editor => {
                    document.querySelector('#submit').addEventListener('click', () => {
                        let note = $('#editor').data('note');
                        eval(note).set('deskripsi', editor.getData());
                    });
                })
                .catch(error => {});

            $('.profile').initial();
        </script>
    @endpush
</div>
