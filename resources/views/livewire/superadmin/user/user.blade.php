<div>
    @include('livewire.superadmin.user.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">User</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($type == 'data')
                            <a href="/superadmin/user/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @else
                            <a href="/superadmin/user/data" class="btn rounded-pill btn-hero btn-dark"><i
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
                    <h3 class="block-title">Table User</h3>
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
                                <th>
                                    <a wire:click.prevent="sortBy('name')" role="button" href="javascript:void(0)">
                                        Nama Pemilik
                                        @if ($sortField == 'name')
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
                                    <a wire:click.prevent="sortBy('nama_cafe')" role="button" href="javascript:void(0)">
                                        Nama Cafe
                                        @if ($sortField == 'nama_cafe')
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
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user as $result)
                                @if ($result->role == 'super_admin')
                                    <tr>
                                        <td class="text-center font-size-sm">
                                            <strong>{{ $user->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->name }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->nama_cafe }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->email }}
                                        </td>
                                        <td class="font-size-sm">
                                            <a href="/{{ $result->akun_id }}"
                                                target="_blank">{{ $result->akun_id }}</a>
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <button hidden type="button"
                                                class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                                data-bs-toggle="modal" data-bs-target="#view"
                                                wire:click="view({{ $result->id }})"><i class="fa fa-eye"></i>
                                            </button>
                                            <a hidden href="/superadmin/user/{{ $result->id }}"
                                                class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button hidden type="button" data-bs-toggle="modal"
                                                wire:click="user({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-success btn-air-success"
                                                data-bs-target="#view">
                                                <i class="fa-solid fa-lock-alt"></i>
                                            </button>
                                            <a hidden href="javascript:void(0)"
                                                onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-danger btn-air-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @elseif ($result->role == 'admin')
                                    <tr>
                                        <td class="text-center font-size-sm">
                                            <strong>{{ $user->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->name }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->nama_cafe ?? '-' }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->email }}
                                        </td>
                                        <td class="font-size-sm">
                                            <a href="/{{ $result->akun_id }}"
                                                target="_blank">{{ $result->akun_id }}</a>
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <button type="button"
                                                class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                                data-bs-toggle="modal" data-bs-target="#view"
                                                wire:click="view({{ $result->id }})"><i class="fa fa-eye"></i>
                                            </button>
                                            <a href="/superadmin/user/{{ $result->id }}"
                                                class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button type="button" data-bs-toggle="modal"
                                                wire:click="user({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-success btn-air-success"
                                                data-bs-target="#view">
                                                <i class="fa-solid fa-lock-alt"></i>
                                            </button>
                                            <a href="javascript:void(0)"
                                                onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-danger btn-air-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                    <div class="row">
                        <div class="col-6 d-flex align-item-center">
                            Showing {{ $user->firstItem() }} to {{ $user->lastItem() }} out of
                            {{ $user->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $user->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            @elseif ($type == 'all')
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table User</h3>
                </div>
                <div class="block-content">
                    @include('livewire.superadmin.components.show-search')
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    #
                                </th>
                                <th>Nama Pemilik</th>
                                <th>Nama Cafe</th>
                                <th>Email</th>
                                <th>Member ID</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user as $result)
                                @if ($result->role == 'super_admin')
                                    <tr>
                                        <td class="text-center font-size-sm">
                                            <strong>{{ $user->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->name }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->nama_cafe }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->email }}
                                        </td>
                                        <td class="font-size-sm">
                                            <a href="/{{ $result->akun_id }}"
                                                target="_blank">{{ $result->akun_id }}</a>
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <button hidden type="button"
                                                class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                                data-bs-toggle="modal" data-bs-target="#view"
                                                wire:click="view({{ $result->id }})"><i class="fa fa-eye"></i>
                                            </button>
                                            <a hidden href="/superadmin/user/{{ $result->id }}"
                                                class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button hidden type="button" data-bs-toggle="modal"
                                                wire:click="user({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-success btn-air-success"
                                                data-bs-target="#view">
                                                <i class="fa-solid fa-lock-alt"></i>
                                            </button>
                                            <a hidden href="javascript:void(0)"
                                                onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-danger btn-air-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @elseif ($result->role == 'admin')
                                    <tr>
                                        <td class="text-center font-size-sm">
                                            <strong>{{ $user->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->name }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->nama_cafe ?? '-' }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $result->email }}
                                        </td>
                                        <td class="font-size-sm">
                                            <a href="/{{ $result->akun_id }}"
                                                target="_blank">{{ $result->akun_id }}</a>
                                        </td>
                                        <td class="text-center font-size-sm">
                                            <button type="button"
                                                class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                                data-bs-toggle="modal" data-bs-target="#view"
                                                wire:click="view({{ $result->id }})"><i class="fa fa-eye"></i>
                                            </button>
                                            <a href="/superadmin/user/{{ $result->id }}"
                                                class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button type="button" data-bs-toggle="modal"
                                                wire:click="user({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-success btn-air-success"
                                                data-bs-target="#view">
                                                <i class="fa-solid fa-lock-alt"></i>
                                            </button>
                                            <a href="javascript:void(0)"
                                                onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-danger btn-air-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                    <div class="row">
                        <div class="col-6 d-flex align-item-center">
                            Showing {{ $user->firstItem() }} to {{ $user->lastItem() }} out of
                            {{ $user->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $user->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            @elseif($type == 'tambah' || is_numeric($type))
                <div class="block-header block-header-default">
                    <h3 class="block-title">Form User</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nama</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('name') is-invalid @enderror" type="text"
                                    placeholder="Nama..." wire:model="name">
                                @error('name')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nama Cafe</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('nama_cafe') is-invalid @enderror" type="text"
                                    placeholder="Nama Cafe..." wire:model="nama_cafe">
                                @error('nama_cafe')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Email</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('email') is-invalid @enderror" type="text"
                                    placeholder="Email..." wire:model="email">
                                @error('email')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('alamat') is-invalid @enderror" type="text"
                                    placeholder="Alamat..." wire:model="alamat">
                                @error('alamat')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">No Hp</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('no_hp') is-invalid @enderror" type="number"
                                    placeholder="No Hp..." wire:model="no_hp">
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
