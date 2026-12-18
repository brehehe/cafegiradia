<div>
    <div wire:ignore.self class="modal fade" id="supplier" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Supplier </h5>
                    <button type="button" class="btn-close" wire:click="close" data-bs-dismiss="modal"></button>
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
                                        @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>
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
                                        @error('no_hp')<span class="invalid-feedback d-block">{{ $message }}</span>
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
                            @include('livewire.superadmin.components.show-search')
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-vcenter">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            <a wire:click.prevent="sortBy_sub('id')" role="button" href="javascript:void(0)">
                                                #
                                                @if ($sortField_sub == 'id')
                                                    @if ($sortAsc_sub == 'asc')
                                                        <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>
                                                    @else
                                                        <i class="fa fa-sort-alpha-desc" aria-hidden="true"></i>
                                                    @endif
                                                @else
                                                    <i class="fa fa-sort" aria-hidden="true"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th class="text-center">
                                            <a wire:click.prevent="sortBy_sub('email')" role="button" href="javascript:void(0)">
                                                Email
                                                @if ($sortField_sub == 'email')
                                                    @if ($sortAsc_sub == 'asc')
                                                        <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>
                                                    @else
                                                        <i class="fa fa-sort-alpha-desc" aria-hidden="true"></i>
                                                    @endif
                                                @else
                                                    <i class="fa fa-sort" aria-hidden="true"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th class="text-center">
                                            <a wire:click.prevent="sortBy_sub('nama_lengkap')" role="button"
                                                href="javascript:void(0)">
                                                Nama Lengkap
                                                @if ($sortField_sub == 'nama_lengkap')
                                                    @if ($sortAsc_sub == 'asc')
                                                        <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>
                                                    @else
                                                        <i class="fa fa-sort-alpha-desc" aria-hidden="true"></i>
                                                    @endif
                                                @else
                                                    <i class="fa fa-sort" aria-hidden="true"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th class="text-center">
                                            <a wire:click.prevent="sortBy_sub('no_hp')" role="button" href="javascript:void(0)">
                                                No Telepon
                                                @if ($sortField_sub == 'no_hp')
                                                    @if ($sortAsc_sub == 'asc')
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
                                                    class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit"
                                                    wire:click="edit_supplier({{ $result->id }})">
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
    <div wire:ignore.self class="modal fade" id="edit" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pembelian </h5>
                    <button type="button" class="btn-close" wire:click="close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Form Menu</h3>
                        </div>
                        <div class="block-content block-content-full">
                            <form wire:submit.prevent="submit_buy({{ $data_id }}, {{ $menu_id }})">
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Jumlah</label>
                                    <div class="col-sm-9">
                                        <input class="form-control @error('jumlah') is-invalid @enderror"
                                            type="text" placeholder="Jumlah..." wire:model="jumlah">
                                        @error('jumlah')<span
                                                class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Harga Beli</label>
                                    <div class="col-sm-9">
                                        <input type='number' wire:model='harga_beli' class="form-control">
                                    </div>
                                </div>
                                <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                                    <i class="fa-solid fa-plus me-2"></i> Edit
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
