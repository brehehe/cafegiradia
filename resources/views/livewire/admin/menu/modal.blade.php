<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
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
                                            @error('name_kategori')<span
                                                class="invalid-feedback d-block">{{ $message }}</span> @enderror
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
                            @include('livewire.admin.components.show-search')
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-vcenter">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            #
                                        </th>
                                        <th>Kategori</th>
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
                                            @if ($result->slug == 'uncategorized')
                                                <td class="text-center font-size-sm">
                                                    <button href="javascript:void(0)" style="color: white"
                                                        class="btn btn-pill btn-sm btn-warning btn-air-warning"
                                                        title="Edit" wire:click="edit({{ $result->id }})" disabled>
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <button
                                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                        wire:click="delete_kategori({{ $result->id }})"
                                                        class="btn btn-pill btn-sm btn-danger btn-air-danger"
                                                        data-toggle="tooltip" title="Hapus" disabled>
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </td>
                                            @else
                                                <td class="text-center font-size-sm">
                                                    <a href="javascript:void(0)"
                                                        class="btn btn-pill btn-sm btn-warning btn-air-warning"
                                                        title="Edit" wire:click="edit({{ $result->id }})">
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
                                            @endif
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
    <div wire:ignore.self class="modal fade" id="view" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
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
                                    <img src="{{ asset('assets/admin/images/no-image.png') }}" class="img-fluid"
                                        style="height: 400px;object-fit: contain;">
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
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Deskripsi</label>
                            <div class="col-sm-9">
                                <textarea wire:model.defer="deskripsi" class="form-control" disabled
                                    placeholder="Deskripsi..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="supplier" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Supplier </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Form Menu</h3>
                        </div>
                        <div class="block-content block-content-full">
                            <form wire:submit.prevent="submit_supplier">
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Email</label>
                                    <div class="col-sm-9">
                                        <input class="form-control @error('email') is-invalid @enderror" type="email"
                                            placeholder="Email..." wire:model.defer="email">
                                        @error('email')<span
                                                class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Nama</label>
                                    <div class="col-sm-9">
                                        <input class="form-control @error('nama_lengkap') is-invalid @enderror"
                                            type="text" placeholder="Nama..." wire:model.defer="nama_lengkap">
                                        @error('nama_lengkap')<span
                                                class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Alamat</label>
                                    <div class="col-sm-9">
                                        <textarea wire:model.defer="alamat"
                                            class="form-control @error('alamat') is-invalid @enderror"
                                            placeholder="Alamat..."></textarea>
                                        @error('alamat')<span
                                                class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">No Telepon</label>
                                    <div class="col-sm-9">
                                        <input class="form-control @error('no_hp') is-invalid @enderror" type="number"
                                            placeholder="No Telepon..." wire:model.defer="no_hp">
                                        @error('no_hp')<span
                                                class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                @if (!$supplier_id)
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
                            <h3 class="block-title">Table Supplier</h3>
                        </div>
                        <div class="block-content">
                            @include('livewire.admin.components.show-search')
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-vcenter">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            #
                                        </th>
                                        <th>Email</th>
                                        <th>Nama Lengkap</th>
                                        <th>Alamat</th>
                                        <th>No Telepon</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($supplier as $result)
                                        <tr>
                                            <td class="text-center font-size-sm">
                                                <strong>{{ $supplier->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                            </td>
                                            <td class="font-size-sm">
                                                {{ $result->email }}
                                            </td>
                                            <td class="font-size-sm">
                                                {{ $result->nama_lengkap }}
                                            </td>
                                            <td class="font-size-sm">
                                                {{ $result->alamat }}
                                            </td>
                                            <td class="font-size-sm">
                                                {{ $result->no_hp }}
                                            </td>
                                            <td class="text-center font-size-sm">
                                                <a href="javascript:void(0)"
                                                    class="btn btn-pill btn-sm btn-warning btn-air-warning"
                                                    title="Edit" wire:click="edit_supplier({{ $result->id }})">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <button
                                                    onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                    wire:click="delete_supplier({{ $result->id }})"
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
                        <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                            <div class="row">
                                <div class="col-6 d-flex align-item-center">
                                    Showing {{ $supplier->firstItem() }} to {{ $supplier->lastItem() }} out of
                                    {{ $supplier->total() }} results
                                </div>
                                <div class="col-6 text-end float-end pull-end">
                                    {{ $supplier->links('vendor.livewire.bootstrap') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
