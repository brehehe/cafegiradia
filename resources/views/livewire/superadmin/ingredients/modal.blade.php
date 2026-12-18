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
                                                placeholder="Kategori" autofocus wire:model="name_kategori">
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
                                    @foreach ($ingredients_category as $result)
                                        <tr>
                                            <td class="text-center font-size-sm">
                                                <strong>{{ $ingredients_category->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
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
                                    Showing {{ $ingredients_category->firstItem() }} to {{ $ingredients_category->lastItem() }} out of
                                    {{ $ingredients_category->total() }} results
                                </div>
                                <div class="col-6 text-end float-end pull-end">
                                    {{ $ingredients_category->links('vendor.livewire.bootstrap') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @section('style')
        <style>
            .lingkaran1 {
                width: 50px;
                height: 50px;
                background: #6c6b68;
                border-radius: 100%;
            }

        </style>
    @endsection
    <div wire:ignore.self class="modal fade" id="resep" tabindex="-1" role="dialog"
        aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Pilih Bahan</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-bs-dismiss="modal" wire:click="close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @if (empty($submenu))
                        <div class="modal-body">
                            <div class="mb-4">
                                <input type="search" placeholder="Cari Bahan" wire:model="search" class="form-control"
                                    id="">
                            </div>
                            @foreach ($ingredients_raw as $item)
                                <a href="javascript:void(0)" wire:click="sub_id({{ $item->id }})"
                                    class="btn">
                                    <div class="lingkaran1"></div>
                                </a>
                                {{ $item->ingredients_name }}
                                <br>
                            @endforeach
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <a href="javascript:void(0)" data-bs-dismiss="modal" class="btn btn-warning">
                                    <i class="mr-1 bi bi-arrow-left"></i> Tutup
                                </a>
                            </div>
                        </div>
                    @elseif ($submenu)
                        <form wire:submit.prevent='save'>
                            <div class="modal-body">
                                <table class="table text-center table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Nama Bahan</th>
                                            <th>QTY</th>
                                            <th>Unit</th>
                                            <th>Avg Cost</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $submenu->ingredients_name }}</td>
                                            <td>
                                                <input type="number" wire:model="qty"
                                                    class="form-control @error('qty') is-invalid @enderror"
                                                    placeholder="0" value="0" step="any">
                                                @error('qty')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </td>
                                            <td>
                                                @if (!empty($submenu->unit->satuan))
                                                    {{ $submenu->unit->name_unit }}
                                                    ({{ $submenu->unit->satuan }})
                                                @else
                                                    {{ $submenu->unit->name_unit }}
                                                @endif
                                            </td>
                                            <td>
                                                @if (is_numeric($qty))
                                                    {{ Currency_IDR($qty * $avg_cost) ?? 0 }}
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <div class="btn-group" role="group">
                                    <span class="btn btn-warning" wire:click="back">
                                        <i class="mr-1 bi bi-arrow-left"></i> Kembali
                                    </span>
                                    <button type="submit" class="btn btn-primary">
                                        Simpan
                                        <i class="ml-1 bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
