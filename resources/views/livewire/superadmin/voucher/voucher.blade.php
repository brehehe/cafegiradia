<div>
    @include('livewire.superadmin.voucher.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Voucher</div>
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
        @if ($type == 'data')
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Form Voucher</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('login') is-invalid @enderror"
                                        placeholder="Username" wire:model.defer="login">
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        Username</span>
                                    @error('login')
                                        <span class="invalid-feedback d-block">{{ $message }} </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Password" wire:model.defer="password">
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        Password</span>
                                    @error('password')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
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
                                    <button class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100"
                                        type="button" wire:click="clear">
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
        @endif
        @if ($type == 'data')
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Nama Voucher</h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-2">
                            <div class="row">
                                <div class="mb-3 col-12 d-flex">
                                    <div class="col-form-label pe-2">Show</div>
                                    <select class="form-select" wire:model="perPage">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-4"></div>
                        <div class="col-2">
                            <button class="btn btn-primary btm-sm" data-bs-toggle="modal" data-bs-target="#import"
                                wire:click="import()">Import Voucher</button>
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
                                <th>
                                    <a wire:click.prevent="sortBy('login')" role="button" href="javascript:void(0)">
                                        Username
                                        @if ($sortField == 'login')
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
                                    <a wire:click.prevent="sortBy('password')" role="button" href="javascript:void(0)">
                                        Password
                                        @if ($sortField == 'password')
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
                                    <a wire:click.prevent="sortBy('tipe')" role="button" href="javascript:void(0)">
                                        <i class="fa fa-cogs"></i>
                                        @if ($sortField == 'tipe')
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
                            @foreach ($detail as $result)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        <strong>{{ $detail->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->login }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->password ?? '-' }}
                                    </td>
                                    <td class="font-size-sm">
                                        @if ($result->tipe == 1)
                                            Belum Terpakai
                                        @elseif ($result->tipe == 2)
                                            Telah Terpakai
                                        @endif
                                    </td>
                                    <td class="text-center font-size-sm">
                                        <button
                                            onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                            wire:click="delete({{ $result->id }})"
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
                <!-- Footer -->
                <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                    <div class="row">
                        <div class="col-6 d-flex align-item-center">
                            Showing {{ $detail->firstItem() }} to {{ $detail->lastItem() }} out of
                            {{ $detail->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $detail->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Nama Voucher</h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-4">
                            <div class="row">
                                <div class="mb-3 col-12 d-flex">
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
                        <div class="col-4">
                            <div class="row">
                                <div class="mb-3 col-12 d-flex">
                                    <div class="col-form-label pe-2">Show</div>
                                    <select class="form-select" wire:model="perPage">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>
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
                                <th>
                                    <a wire:click.prevent="sortBy('login')" role="button" href="javascript:void(0)">
                                        Username
                                        @if ($sortField == 'login')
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
                                    <a wire:click.prevent="sortBy('password')" role="button" href="javascript:void(0)">
                                        Password
                                        @if ($sortField == 'password')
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
                                    <a wire:click.prevent="sortBy('tipe')" role="button" href="javascript:void(0)">
                                        <i class="fa fa-cogs"></i>
                                        @if ($sortField == 'tipe')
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
                                        Cafe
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
                            @foreach ($detail_a as $result)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        <strong>{{ $detail_a->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->login }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->password ?? '-' }}
                                    </td>
                                    <td class="font-size-sm">
                                        @if ($result->tipe == 1)
                                            Belum Terpakai
                                        @elseif ($result->tipe == 2)
                                            Telah Terpakai
                                        @endif
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->user->nama_cafe }}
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
                            Showing {{ $detail_a->firstItem() }} to {{ $detail_a->lastItem() }} out of
                            {{ $detail_a->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $detail_a->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
