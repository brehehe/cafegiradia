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
                            <a href="/superadmin/supplier/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @elseif($type == 'tambah' || is_numeric($type))
                            <a href="/superadmin/supplier/data" class="btn rounded-pill btn-hero btn-dark"><i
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
                    @include('livewire.superadmin.components.show-search')
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    <a wire:click.prevent="sortBy('id')" role="button" href="javascript:void(0)">
                                        #
                                        @if ($sortField == 'id')
                                            @if ($sortAsc == 'asc')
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
                                    <a wire:click.prevent="sortBy('email')" role="button" href="javascript:void(0)">
                                        Email
                                        @if ($sortField == 'email')
                                            @if ($sortAsc == 'asc')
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
                                    <a wire:click.prevent="sortBy('nama_lengkap')" role="button"
                                        href="javascript:void(0)">
                                        Nama Lengkap
                                        @if ($sortField == 'nama_lengkap')
                                            @if ($sortAsc == 'asc')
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
                                    <a wire:click.prevent="sortBy('no_hp')" role="button" href="javascript:void(0)">
                                        No Telepon
                                        @if ($sortField == 'no_hp')
                                            @if ($sortAsc == 'asc')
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
                                        <strong>{{ $supplier->currentPage() * $perPage -    $perPage + $loop->iteration }}</strong>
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
                                        <a href="/superadmin/supplier/{{ $result->id_menu }}"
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
            @elseif ($type == 'all')
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Supplier</h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-6">
                            <div class="row">
                                <div class="mb-3 col-8 d-flex">
                                    <select class="form-select" wire:model="member_id">
                                        <option value="0">All</option>
                                        @foreach ($user as $item)
                                            @if ($item->role == 'super_admin')
                                                <option value="{{ $item->akun_id }}">{{ $item->nama_cafe }}
                                                    (Giradia
                                                    Admin)
                                                </option>
                                            @endif
                                            @if ($item->role == 'admin')
                                                <option value="{{ $item->akun_id }}">
                                                    {{ $item->nama_cafe }} </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-2">
                            <select class="form-select" wire:model="perPage">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-magnifying-glass"></i></span>
                                <input class="form-control" type="text" placeholder="Cari Sesuatu.."
                                    wire:model="search">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    <a wire:click.prevent="sortBy('id')" role="button" href="javascript:void(0)">
                                        #
                                        @if ($sortField == 'id')
                                            @if ($sortAsc == 'asc')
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
                                    <a wire:click.prevent="sortBy('email')" role="button" href="javascript:void(0)">
                                        Email
                                        @if ($sortField == 'email')
                                            @if ($sortAsc == 'asc')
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
                                    <a wire:click.prevent="sortBy('nama_lengkap')" role="button"
                                        href="javascript:void(0)">
                                        Nama Lengkap
                                        @if ($sortField == 'nama_lengkap')
                                            @if ($sortAsc == 'asc')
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
                                    <a wire:click.prevent="sortBy('alamat')" role="button"
                                        href="javascript:void(0)">
                                        Alamat
                                        @if ($sortField == 'alamat')
                                            @if ($sortAsc == 'asc')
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
                                    <a wire:click.prevent="sortBy('no_hp')" role="button" href="javascript:void(0)">
                                        No Telepon
                                        @if ($sortField == 'no_hp')
                                            @if ($sortAsc == 'asc')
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
                                    <a wire:click.prevent="sortBy('akun_id')" role="button" href="javascript:void(0)">
                                        Member ID
                                        @if ($sortField == 'akun_id')
                                            @if ($sortAsc == 'asc')
                                                <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>
                                            @else
                                                <i class="fa fa-sort-alpha-desc" aria-hidden="true"></i>
                                            @endif
                                        @else
                                            <i class="fa fa-sort" aria-hidden="true"></i>
                                        @endif
                                    </a>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($supplier_a as $result)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        <strong>{{ $supplier_a->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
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
                                    <td class="font-size-sm">
                                        {{ $result->user->nama_cafe }}

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                    <div class="row">
                        <div class="col-6 d-flex align-item-center">
                            Showing {{ $supplier_a->firstItem() }} to {{ $supplier_a->lastItem() }} out of
                            {{ $supplier_a->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $supplier_a->links('vendor.livewire.bootstrap') }}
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
                                @error('email')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nama</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('nama_lengkap') is-invalid @enderror" type="text"
                                    placeholder="Nama..." wire:model.defer="nama_lengkap">
                                @error('nama_lengkap')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <textarea wire:model.defer="alamat"
                                    class="form-control @error('alamat') is-invalid @enderror"
                                    placeholder="Alamat..."></textarea>
                                @error('alamat')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">No Telepon</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('no_hp') is-invalid @enderror" type="number"
                                    placeholder="No Telepon..." wire:model.defer="no_hp">
                                @error('no_hp')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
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
            @include('livewire.superadmin.supplier.modal')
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
