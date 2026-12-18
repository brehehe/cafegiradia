<div>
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
                            <a href="/superadmin/topping/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @elseif ($type == 'tambah' || is_numeric($type))
                            <a href="/superadmin/topping/data" class="btn rounded-pill btn-hero btn-dark"><i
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
                <div class="mb-4 block-content">
                    @include('livewire.superadmin.components.show-search')
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th>Modifier</th>
                                <th>Options</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topping as $item)
                                <tr>
                                    <td>{{ $item->nama_topping }}</td>
                                    <td>
                                        @foreach ($item->detail as $result)
                                            {{ $result->isi_topping }},
                                        @endforeach
                                    </td>
                                    <td>
                                        <a href="/superadmin/topping/{{ $item->id }}"
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button
                                            onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                            wire:click="delete({{ $item->id }})"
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
                            Showing {{ $topping->firstItem() }} to {{ $topping->lastItem() }} out of
                            {{ $topping->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $topping->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            @elseif($type == 'tambah' || is_numeric($type))
                <div class="block-header block-header-default">
                    <h3 class="block-title">Form Menu</h3>
                </div>
                <div class="block-content block-content-full">
                    @if (!$edit)
                        <form wire:submit.prevent="submit()">
                    @endif
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama</label>
                        <div class="col-sm-9">
                            <input class="form-control @error('nama_topping') is-invalid @enderror" type="text"
                                placeholder="Nama..." wire:model="nama_topping">
                            @error('nama_topping')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    @if (is_numeric($type))
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9">
                                <span class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#variant"
                                    wire:click="topping({{ $type }})">Tambah
                                    Varian</span>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Inventory</label>
                            <div class="col-sm-9">
                                @foreach ($detail->where('topping_id', $topping_id) as $item)
                                    <div class="input-group">
                                        <input type="text" placeholder="Nama Varian"
                                            class="form-control form-control-sm @error('varian_edit') is-invalid @enderror"
                                            value="{{ $item->isi_topping }}" disabled placeholder="Nama Varian..."
                                            style="width: 100px;">
                                        <input type="number" placeholder="Harga Jual"
                                            class="form-control form-control-sm @error('harga_edit') is-invalid @enderror"
                                            value="{{ $item->harga_topping }}" disabled autofocus
                                            placeholder="Harga Jual..." style="width: 100px;">
                                        <a href="javascript:void(0)" wire:click="edit_topping({{ $item->id }})"
                                            data-bs-toggle="modal" data-bs-target="#edit_topping"
                                            class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil-alt"></i>
                                        </a>
                                        <a href="javascript:void(0)"
                                            wire:click="delete_varian({{ $item->id }})"
                                            class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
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
                                            <input type="text" placeholder="Isi Topping" wire:model="isi_topping.0"
                                                class="form-control @error('isi_topping.0') is-invalid @enderror">
                                            @error('isi_topping.0')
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
                                                <input type="text" placeholder="Isi Topping"
                                                    wire:model="isi_topping.{{ $value }}"
                                                    class="form-control @error('isi_topping.' . $value) is-invalid @enderror"
                                                    @if (empty($isi_topping[$value])) required @endif>
                                                @error('isi_topping.' . $value)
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
                    @endif
                    <button class="btn btn-primary w-100" type="submit" id="submit"><i
                            class="fa-solid fa-check me-2"></i>
                        Submit
                    </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
    @if (is_numeric($type))
        @include('livewire.superadmin.topping.modal')
    @endif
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
