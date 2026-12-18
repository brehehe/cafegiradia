<div>
    @include('livewire.admin.manajemen-stok.modal')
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

                        @else
                            <a href="/admin/manajemen-stok/data" class="btn rounded-pill btn-hero btn-dark"><i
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
                                    #
                                </th>
                                <th>Nama Menu</th>
                                <th>Foto</th>
                                <th>Kategori</th>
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
                                        @if (!empty($result->foto))
                                            <a data-fancybox="galeri"
                                                data-src="{{ asset('storage/' . $result->foto) }}"
                                                href="javascript:void(0)">Lihat Foto</a>
                                        @elseif (empty($result->foto))
                                            <a data-fancybox="galeri"
                                                data-src="{{ asset('assets/admin/images/no-image.png') }}"
                                                href="javascript:void(0)">Lihat Foto</a>
                                        @endif
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->category->nama_kategori ?? '-' }}
                                    </td>
                                    <td class="text-center font-size-sm">
                                        <a href="/admin/manajemen-stok/{{ $result->id }}/log"
                                            class="btn btn-pill btn-sm btn-primary btn-air-primary" title="Edit">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="/admin/manajemen-stok/{{ $result->id }}"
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
            @elseif($type == 'tambah' || is_numeric($type))
                <div class="block-header block-header-default">
                    <h3 class="block-title"> Form Manajemen Qty</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
                        <div class="row items-push">
                            <div class="col-12 text-center">
                            </div>
                            <div class="col-sm-12 text-center">
                                <div class="btn-group" role="group" aria-label="Horizontal Primary">
                                    <button type="button" wire:click='tipe(1)'
                                        class="btn btn-outline-primary">Tambahkan</button>
                                    <button type="button" wire:click='tipe(2)'
                                        class="btn btn-outline-primary">Kurang</button>
                                </div>
                            </div>
                            <div class="row">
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
                                                    Anda Telah Melebihi Batas Maksimal Kemampuan Pengurangan :)
                                                </div>
                                                <div class="text-center">
                                                    Stok Asli : {{ $stok }}
                                                </div>
                                                <div class="text-center">
                                                    Kurangi Qty Menu : {{ $jumlah }}
                                                </div>
                                                <div class="text-center">
                                                    Stok Sudah min : ({{ $stok }} - {{ $jumlah }} = {{ $stok - $jumlah }})
                                                </div>
                                                    @elseif($stok - $jumlah> 0) Sisa
                                                        Qty Menu : {{ $stok - $jumlah }} @endif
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
                                            placeholder="Tanggal" readonly wire:model.defer="tanggal">
                                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                            Tanggal</span>
                                        @error('tanggal')<span
                                                class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-4">
                                        <label class="form-label"> @if ($this->tipe == 1) Tambahkan @elseif ($this->tipe == 2) Kurangi @endif Qty Menu <span
                                                class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                                            placeholder="Qty" wire:model="jumlah">
                                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                            Qty Menu</span>
                                        @error('jumlah')<span
                                                class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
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
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#supplier" wire:click="supplier()"><i
                                                            class="fa fa-plus"></i>
                                                        Supplier</button>
                                                    @error('supplier_id')<span
                                                            class="invalid-feedback d-block">{{ $message }}</span>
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
            @include('livewire.admin.manajemen-stok.modal')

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
