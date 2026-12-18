<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Supplier</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($type == 'data')
                            <a href="/admin/supplier/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @else
                            <a href="/admin/supplier/data" class="btn rounded-pill btn-hero btn-dark"><i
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
                                        <a href="/admin/supplier/{{ $result->id_menu }}"
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button
                                            onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                            wire:click="delete({{ $result->id_menu }})"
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
                            Showing {{ $supplier->firstItem() }} to {{ $supplier->lastItem() }} out of
                            {{ $supplier->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $supplier->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            @elseif($type == 'tambah' || is_numeric($type))
                <div class="block-header block-header-default">
                    <h3 class="block-title">Form Supplier</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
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
                                <input class="form-control @error('nama_lengkap') is-invalid @enderror" type="text"
                                    placeholder="Nama..." wire:model.defer="nama_lengkap">
                                @error('nama_lengkap')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <textarea wire:model.defer="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                    placeholder="Alamat..."></textarea>
                                @error('alamat')<span class="invalid-feedback d-block">{{ $message }}</span>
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
                        <button class="btn btn-primary w-100" type="submit" id="submit"><i
                                class="fa-solid fa-check me-2"></i> Submit</button>
                    </form>
                </div>
            @endif
        </div>
        @if (is_numeric($type))
            @include('livewire.admin.supplier.modal')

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
