<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Diskon </h5>
                    <button type="button" class="btn-close" wire:click="close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="content content-full">
                        <div class="block block-rounded block-fx-shadow">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Form Diskon</h3>
                            </div>
                            <div class="block-content block-content-full">
                                <form wire:submit.prevent="submit_diskon">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-4">
                                                <label class="form-label">Tipe Diskon</label>
                                                <div class="space-x-2">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" name="type_diskon" type="radio"
                                                            id="example-radios-inline1" wire:model.lazy="type_diskon"
                                                            value="1">
                                                        <label class="form-check-label"
                                                            for="example-radios-inline1">Persen (%)</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" name="type_diskon" type="radio"
                                                            id="example-radios-inline2" wire:model.lazy="type_diskon"
                                                            value="2">
                                                        <label class="form-check-label"
                                                            for="example-radios-inline2">Rupiah (Rp)</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-4">
                                                <label class="form-label">Nama Diskon <span
                                                        class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('name_diskon') is-invalid @enderror"
                                                    placeholder="Nama Diskon" wire:model.defer="name_diskon">
                                                <span class="text-secondary fs-sm"><i
                                                        class="fa-solid fa-circle-info fa-fw"></i>
                                                    Nama Diskon</span>
                                                @error('name_diskon')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="mb-4">
                                                <label class="form-label">Jumlah @if ($this->type_diskon == 1)Persen (%) @elseif ($this->type_diskon == 2) Rupiah (Rp) @endif <span
                                                        class="text-danger">*</span></label>
                                                <input type="number"
                                                    class="form-control @error('jumlah_diskon') is-invalid @enderror"
                                                    placeholder="Jumlah" wire:model.defer="jumlah_diskon">
                                                <span class="text-secondary fs-sm"><i
                                                        class="fa-solid fa-circle-info fa-fw"></i>
                                                    Jumlah</span>
                                                @error('jumlah_diskon')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @if (!$discount_id)
                                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100"
                                            type="submit">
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
                                <h3 class="block-title">Table Nama Diskon</h3>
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
                                            <th>Nama Diskon</th>
                                            <th>Jumlah</th>
                                            <th>Tipe</th>
                                            <th>Opsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($diskon as $result)
                                            <tr>
                                                <td class="text-center font-size-sm">
                                                    <strong>{{ $diskon->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $result->nama_diskon }}
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $result->jumlah }}
                                                </td>
                                                <td class="font-size-sm">
                                                    @if ($result->tipe == 1)
                                                        Persen (%)
                                                    @elseif ($result->tipe == 2)
                                                        Rupiah (Rp)
                                                    @endif
                                                </td>
                                                <td class="text-center font-size-sm">
                                                    <a href="javascript:void(0)"
                                                        class="btn btn-pill btn-sm btn-warning btn-air-warning"
                                                        title="Edit" wire:click="edit_diskon({{ $result->id }})">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <button
                                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                        wire:click="delete_diskon({{ $result->id }})"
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
                                        Showing {{ $diskon->firstItem() }} to {{ $diskon->lastItem() }} out of
                                        {{ $diskon->total() }} results
                                    </div>
                                    <div class="col-6 text-end float-end pull-end">
                                        {{ $diskon->links('vendor.livewire.bootstrap') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
