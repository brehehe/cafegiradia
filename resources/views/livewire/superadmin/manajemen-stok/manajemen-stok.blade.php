<div>
    @include('livewire.superadmin.manajemen-stok.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Manajemen Qty</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($type == 'data')
                        @elseif($type == 'tambah' || is_numeric($type))
                            <a href="/superadmin/manajemen-stok/data" class="btn rounded-pill btn-hero btn-dark"><i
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
                    <h3 class="block-title">Table Manajemen Qty</h3>
                </div>
                <div class="block-content">
                    @include('livewire.admin.components.show-search')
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
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menu as $result)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        <strong>{{ $menu->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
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
                                    <td class="text-center font-size-sm">
                                        <a href="/superadmin/manajemen-stok/{{ $result->id }}/data"
                                            class="btn btn-pill btn-sm btn-primary btn-air-primary" title="Edit">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="/superadmin/manajemen-stok/{{ $result->id }}"
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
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
                    <h3 class="block-title">Table Manajemen Qty</h3>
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
                                        <a href="/superadmin/manajemen-stok-a/{{ $result->id }}/all"
                                            class="btn btn-pill btn-sm btn-primary btn-air-primary" title="Edit">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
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
                    <h3 class="block-title"> Form Manajemen Qty</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
                        <div class="row items-push">
                            <div class="text-center col-12">
                            </div>
                            <div class="text-center col-sm-12">
                                <div class="btn-group" role="group" aria-label="Horizontal Primary">
                                    <button type="button" wire:click='tipe(1)'
                                        class="btn btn-outline-primary">Tambahkan</button>
                                    <button type="button" wire:click='tipe(2)'
                                        class="btn btn-outline-primary">Kurang</button>
                                </div>
                            </div>
                            <div class="row">
                                @if ($opsi_variant == 1)
                                    <div class="col-12">
                                        <div class="mb-4">
                                            <label class="form-label">Nama Varian <span
                                                    class="text-danger">*</span></label>
                                            <select style="width: 100%"
                                                class="form-select @error('submenu_id') is-invalid @enderror"
                                                wire:model="submenu_id" tabindex="-1" aria-hidden="true">
                                                <option value=" ">Select Option</option>
                                                @foreach ($submenu->where('opsi_variant', $opsi_variant) as $item)
                                                    <option value="{{ $item->id }}">{{ $item->nama_varian }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('submenu_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                            <span class="text-secondary fs-sm"><i
                                                    class="fa-solid fa-circle-info fa-fw"></i>
                                                Nama Varian</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-12">
                                    <div class="mb-4">
                                        @if ($this->tipe == 1)
                                            @if (is_numeric($jumlah))
                                                Sisa Qty Menu : {{ $stok + $jumlah }}
                                            @else
                                                Sisa Qty Menu : {{ $stok }}
                                            @endif
                                        @elseif ($this->tipe == 2)
                                            @if (is_numeric($jumlah))
                                                @if ($stok - $jumlah == 0)
                                                    Qty Menu Telah Habis
                                                @elseif ($stok - $jumlah < 0)
                                                    <div class="text-center">
                                                        Stok Asli : {{ $stok }}
                                                    </div>
                                                    <div class="text-center">
                                                        Kurangi Qty Menu : {{ $jumlah }}
                                                    </div>
                                                    <div class="text-center">
                                                        Stok Sudah min : ({{ $stok }} - {{ $jumlah }} =
                                                        {{ $stok - $jumlah }})
                                                    </div>
                                                @elseif($stok - $jumlah > 0)
                                                    Sisa
                                                    Qty Menu : {{ $stok - $jumlah }}
                                                @endif
                                            @else
                                                Sisa Qty Menu : {{ $stok }}
                                            @endif
                                        @endif
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-4">
                                        <label class="form-label">Tanggal <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('tanggal') is-invalid @enderror"
                                            placeholder="Tanggal" wire:model.defer="tanggal">
                                        @error('tanggal')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                        <span class="text-secondary fs-sm"><i
                                                class="fa-solid fa-circle-info fa-fw"></i>
                                            Tanggal</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-4">
                                        <label class="form-label">
                                            @if ($this->tipe == 1)
                                                Tambahkan
                                            @elseif ($this->tipe == 2)
                                                Kurangi
                                                @endif Qty Menu <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                                            placeholder="Qty" wire:model="jumlah">
                                        @error('jumlah')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                        <span class="text-secondary fs-sm"><i
                                                class="fa-solid fa-circle-info fa-fw"></i>
                                            Qty Menu</span>
                                    </div>
                                </div>
                                @if ($this->tipe == 1)
                                    <div class="col-12">
                                        <div class="mb-3 row">
                                            <div class="col-sm-12">
                                                <label class="col-sm-3 col-form-label">Supplier</label>
                                                <div class="input-group">
                                                    <select wire:model.lazy="supplier_id"
                                                        class="form-select @error('supplier_id') is-invalid @enderror">
                                                        <option value=" ">Supplier</option>
                                                        @foreach ($supplier as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ ucwords(strtolower($item->nama_lengkap)) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="button" class="btn btn-primary"
                                                        data-bs-toggle="modal" data-bs-target="#supplier"
                                                        wire:click="supplier()"><i class="fa fa-plus"></i>
                                                        Supplier</button>
                                                    @error('supplier_id')
                                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                                    @enderror

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                @endif
                            </div>
                            @if (!$kategori_id)
                                <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                                    <i class="fa-solid fa-plus me-2"></i> Tambah
                                </button>
                            @else
                                <div class="row">
                                    <div class="col-6">
                                        <button class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100"
                                            type="button" wire:click="clear">
                                            <i class="fa-solid fa-plus fa-x me-2"></i> Batal
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn rounded-pill btn-hero btn-warning btn-sm w-100"
                                            type="submit">
                                            <i class="fa-solid fa-plus fa-pencil-alt me-2"></i> Perbarui
                                        </button>
                                    </div>
                                </div>
                            @endif
                    </form>
                </div>
            @endif
        </div>
        @if (is_numeric($type))
            @include('livewire.superadmin.manajemen-stok.modal')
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
