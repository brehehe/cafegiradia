<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Kategori </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Form Kategori</h3>
                        </div>
                        <div class="block-content block-content-full">
                            <form wire:submit.prevent="submit_kategori">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-4">
                                            <label class="form-label">Kategori <span
                                                    class="text-danger">*</span></label>
                                            <input type="text"
                                                class="form-control @error('name_kategori') is-invalid @enderror"
                                                placeholder="Kategori" wire:model.defer="name_kategori">
                                            <span class="text-secondary fs-sm"><i
                                                    class="fa-solid fa-circle-info fa-fw"></i> Kategori</span>
                                            @error('name_kategori')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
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
                    </div>
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Table Kategori</h3>
                        </div>
                        <div class="block-content">
                            @include(
                                'livewire.superadmin.components.show-search'
                            )
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-vcenter">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            <a wire:click.prevent="sortBy_kat('id')" role="button"
                                                href="javascript:void(0)">
                                                #
                                                @if ($sortField_kat == 'id')
                                                    @if ($sortAsc_kat == 'asc')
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
                                            <a wire:click.prevent="sortBy_kat('nama_kategori')" role="button"
                                                href="javascript:void(0)">
                                                Nama Kategori
                                                @if ($sortField_kat == 'nama_kategori')
                                                    @if ($sortAsc_kat == 'asc')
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
                                    @foreach ($kategori as $result)
                                        <tr>
                                            <td class="text-center font-size-sm">
                                                <strong>{{ $kategori->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                            </td>
                                            <td class="font-size-sm">
                                                {{ $result->nama_kategori }}
                                            </td>
                                            <td class="text-center font-size-sm">
                                                <a href="javascript:void(0)"
                                                    class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit"
                                                    wire:click="edit_kategori({{ $result->id }})">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <button
                                                    onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                    wire:click="delete_kategori({{ $result->id }})"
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
                        <!-- Footer -->
                        <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                            <div class="row">
                                <div class="col-6 d-flex align-item-center">
                                    Showing {{ $kategori->firstItem() }} to {{ $kategori->lastItem() }} out of
                                    {{ $kategori->total() }} results
                                </div>
                                <div class="col-6 text-end float-end pull-end">
                                    {{ $kategori->links('vendor.livewire.bootstrap') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="edit_varian" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Varian </h5>
                    <button type="button" class="btn-close" wire:click='close({{ $edit }})'
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Edit Varian</h3>
                        </div>
                        <div class="block-content block-content-full">
                            <form wire:submit.prevent="update_varian">
                                @if ($o_variant == 1)
                                    <div class="form-group mb-4">
                                        <label class="form-label">Nama Varian <span
                                                class="text-danger">*</span></label>
                                        <input type="text" placeholder="Nama Varian"
                                            class="form-control @error('varian_edit') is-invalid @enderror"
                                            wire:model="varian_edit" placeholder="Nama Varian...">
                                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                            Nama Varian</span>
                                        @error('varian_edit')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                                <div class="form-group mb-4">
                                    <label class="form-label">Harga <span class="text-danger">*</span></label>
                                    <input type="number" placeholder="Harga"
                                        class="form-control @error('harga_edit') is-invalid @enderror"
                                        wire:model="harga_edit" placeholder="Harga...">
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        Harga</span>
                                    @error('harga_edit')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label">In Stock <span class="text-danger">*</span></label>
                                    <input type="number" placeholder="In Stock"
                                        class="form-control @error('stock_edit') is-invalid @enderror"
                                        wire:model="stock_edit" disabled placeholder="In Stock...">
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        In Stock</span>
                                    @error('stock_edit')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label">Alert At <span class="text-danger">*</span></label>
                                    <input type="number" placeholder="Alert At"
                                        class="form-control @error('alert_edit') is-invalid @enderror"
                                        wire:model="alert_edit" placeholder="Alert At...">
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        Alert At</span>
                                    @error('alert_edit')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label">Harga Beli <span class="text-danger">*</span></label>
                                    <input type="number" placeholder="Harga Beli"
                                        class="form-control @error('harga_beli_edit') is-invalid @enderror"
                                        wire:model="harga_beli_edit" placeholder="Harga Beli...">
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        Harga Beli</span>
                                    @error('harga_beli_edit')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button class="btn rounded-pill btn-hero btn-primary btn-sm w-100" type="submit">
                                    <i class="fa-solid fa-plus me-2"></i> Update
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="variant" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Kategori </h5>
                    <button type="button" wire:click="close({{ $var_id }})" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="submit_varian({{ $var_id }})">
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
                                                class="form-control @error('nama_varian.0') is-invalid @enderror">
                                            @error('nama_varian.0')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <input type="number" placeholder="Harga Jual" wire:model="harga.0"
                                                class="form-control @error('harga.0') is-invalid @enderror">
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
                                                    class="form-control @error('nama_varian.' . $value) is-invalid @enderror"
                                                    @if (empty($nama_varian[$value])) required @endif>
                                                @error('nama_varian.' . $value)
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-5">
                                            <div class="form-group">
                                                <input type="number" placeholder="Harga Jual"
                                                    wire:model="harga.{{ $value }}" class="form-control"
                                                    required>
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
                                                            class="form-control w-50" placeholder="0" value="0">
                                                    </center>
                                                </td>
                                                <td>
                                                    <center>
                                                        <input type="number" wire:model="alert_at.0"
                                                            class="form-control w-50" placeholder="0">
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
                                                                class="form-control w-50" placeholder="0">
                                                        </center>
                                                    </td>
                                                    <td>
                                                        <center>
                                                            <input type="number"
                                                                wire:model="alert_at.{{ $value }}"
                                                                class="form-control w-50" placeholder="0">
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
                                                            class="form-control w-50" placeholder="0" value="0">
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
                                                                class="form-control w-50" placeholder="0">
                                                        </center>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <button id="submit" type="submit" class="btn btn-primary w-100">
                            <i class="mr-1 fa fa-plus"></i>
                            Tambah
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="view" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Menu </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="block-content block-content-full">
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nama</label>
                            <div class="col-sm-9">
                                <input class="form-control" disabled type="text" placeholder="Nama..."
                                    wire:model.defer="nama_menu">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Kode</label>
                            <div class="col-sm-9">
                                <input class="form-control" disabled type="text" placeholder="Kode..."
                                    wire:model.defer="kode">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Preview Foto</label>
                            <div class="col-sm-9">
                                @if (!empty($foto_preview))
                                    <img src="{{ asset('storage/' . $foto_preview) }}" class="img-fluid"
                                        style="height: 400px;object-fit: contain;">
                                @elseif (empty($foto_preview))
                                    <img src="{{ asset('assets/admin/images/no-image.png') }}"
                                        class="img-fluid" style="height: 400px;object-fit: contain;">
                                @endif
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Kategori</label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <input class="form-control" disabled type="text" placeholder="Kategori..."
                                        wire:model.defer="nama_kategori">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Harga Beli</label>
                            <div class="col-sm-9">
                                <input class="form-control" disabled type="number" placeholder="Harga Beli..."
                                    wire:model.defer="harga_beli">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Harga Jual</label>
                            <div class="col-sm-9">
                                <input class="form-control" disabled type="number" placeholder="Harga Jual..."
                                    wire:model.defer="harga_jual">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Stok</label>
                            <div class="col-sm-9">
                                <input class="form-control" disabled type="number" placeholder="Stok..."
                                    wire:model.defer="stok">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Satuan</label>
                            <div class="col-sm-9">
                                <input class="form-control" disabled type="text" placeholder="Satuan..."
                                    wire:model.defer="satuan">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Berat (dalam gram)</label>
                            <div class="col-sm-9">
                                <input class="form-control" disabled type="text" placeholder="Berat..."
                                    wire:model.defer="berat">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
