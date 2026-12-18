<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Kategori</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    {{-- <div class="my-2 btn-group">
                        <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-success"><i class="fa-solid fa-plus me-2"></i> Tambah</a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Form Kategori</h3>
            </div>
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-4">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror"
                                    placeholder="Kategori" wire:model.defer="nama_kategori">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                    Kategori</span>
                                @error('nama_kategori')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    @if (!$data_id)
                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                            <i class="fa-solid fa-plus me-2"></i> Tambah
                        </button>
                    @else
                        <div class="row">
                            <div class="col-6">
                                <button class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100" type="button"
                                    wire:click="clear">
                                    <i class="fa-solid fa-plus fa-x me-2"></i> Batal
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn rounded-pill btn-hero btn-warning btn-sm w-100" type="submit">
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
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit"
                                            wire:click="edit({{ $result->id }})" disabled>
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button
                                            onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                            wire:click="delete({{ $result->id }})"
                                            class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip"
                                            title="Hapus" disabled>
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                @else
                                    <td class="text-center font-size-sm">
                                        <a href="javascript:void(0)"
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit"
                                            wire:click="edit({{ $result->id }})">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button
                                            onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                            wire:click="delete({{ $result->id }})"
                                            class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip"
                                            title="Hapus">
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
