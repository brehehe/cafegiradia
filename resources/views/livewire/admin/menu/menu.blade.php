<div>
    @include('livewire.admin.menu.modal')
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
                            <a href="/admin/menu/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @else
                            <a href="/admin/menu/data" class="btn rounded-pill btn-hero btn-dark"><i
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
                                        {{ $result->nama_kategori ?? '-' }}
                                    </td>
                                    <td class="text-center font-size-sm">
                                        <button type="button" class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                            data-bs-toggle="modal" data-bs-target="#view"
                                            wire:click="view({{ $result->id_menu }})"><i class="fa fa-eye"></i>
                                        </button>
                                        <a href="/admin/menu/{{ $result->id_menu }}"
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
                    <h3 class="block-title">Form Menu</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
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
                            <label class="col-sm-3 col-form-label">Kode</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('kode') is-invalid @enderror" type="text"
                                    placeholder="Kode..." wire:model="kode" disabled>
                                @error('kode')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Upload Foto</label>
                            <div class="col-sm-9">
                                <div x-data="{ isUploading: false, progress: 0 }"
                                    x-on:livewire-upload-start="isUploading = true"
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
                                            <br><a href="javascript:void(0)"
                                                wire:click="delete_foto({{ $data_id }})"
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
                            <label class="col-sm-3 col-form-label">Supplier</label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <select wire:model="supplier_id"
                                        class="form-select @error('supplier_id') is-invalid @enderror">
                                        <option value=" ">Supplier</option>
                                        @foreach ($supplier1 as $item)
                                            <option value="{{ $item->id }}">
                                                {{ ucwords(strtolower($item->nama_lengkap)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#supplier" wire:click="supplier()"><i
                                            class="fa fa-plus"></i>
                                        Supplier</button>
                                    @error('supplier_id')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror

                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Harga Beli</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('harga_beli') is-invalid @enderror" type="number"
                                    placeholder="Harga Beli..." wire:model="harga_beli" oninput="this.value =
                                    !!this.value && Math.abs(this.value) >= 1 ? Math.abs(this.value) : null">
                                @error('harga_beli')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Harga Jual</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('harga_jual') is-invalid @enderror" type="number"
                                    placeholder="Harga Jual..." wire:model="harga_jual" oninput="this.value =
                                    !!this.value && Math.abs(this.value) >= 1 ? Math.abs(this.value) : null">
                                @error('harga_jual')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Deskripsi</label>
                            <div class="col-sm-9">
                                <textarea wire:model="deskripsi" class="form-control"
                                    placeholder="Deskripsi..."></textarea>
                                @error('deskripsi')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Stok</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('stok') is-invalid @enderror" type="number"
                                    placeholder="Stok..." wire:model="stok" oninput="this.value =
                                    !!this.value && Math.abs(this.value) >= 1 ? Math.abs(this.value) : null">
                                @error('stok')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Satuan</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('satuan') is-invalid @enderror" type="text"
                                    placeholder="Satuan..." wire:model="satuan">
                                @error('satuan')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Berat (dalam gram)</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('berat') is-invalid @enderror" type="text"
                                    placeholder="Berat..." wire:model="berat">
                                @error('berat')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Diskon</label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <input type="text" wire:model="diskon"
                                        class="form-control @error('diskon') is-invalid @enderror">
                                    <select class="form-control-sm" wire:model="tipe_diskon" id="tipeDiskon">
                                        <option value="0" selected>%</option>
                                    </select>
                                    @error('diskon')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary w-100" type="submit" id="submit"><i
                                class="fa-solid fa-check me-2"></i> Submit</button>
                    </form>
                </div>
            @endif
        </div>
        @if (is_numeric($type))
            @include('livewire.admin.menu.modal')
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
