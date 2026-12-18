<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Diskon</div>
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
    @if ($type == 'data')
        <div class="content content-full">
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Form Diskon</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="form-label">Tipe Diskon</label>
                                    <div class="space-x-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="tipe" type="radio"
                                                id="example-radios-inline1" wire:model.lazy="tipe" value="1">
                                            <label class="form-check-label" for="example-radios-inline1">Persen
                                                (%)</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="tipe" type="radio"
                                                id="example-radios-inline2" wire:model.lazy="tipe" value="2">
                                            <label class="form-check-label" for="example-radios-inline2">Rupiah
                                                (Rp)</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-4">
                                            <label class="form-label">Nama Diskon <span
                                                    class="text-danger">*</span></label>
                                            <input type="text"
                                                class="form-control @error('nama_diskon') is-invalid @enderror"
                                                placeholder="Nama Diskon" wire:model.defer="nama_diskon">
                                            <span class="text-secondary fs-sm"><i
                                                    class="fa-solid fa-circle-info fa-fw"></i>
                                                Nama Diskon</span>
                                            @error('nama_diskon')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-4">
                                            <label class="form-label">Jumlah @if ($this->tipe == 1)
                                                    Persen (%)
                                                @elseif ($this->tipe == 2)
                                                    Rupiah (Rp)
                                                    @endif <span class="text-danger">*</span></label>
                                            <input type="number"
                                                class="form-control @error('jumlah') is-invalid @enderror"
                                                placeholder="Jumlah" wire:model.defer="jumlah">
                                            <span class="text-secondary fs-sm"><i
                                                    class="fa-solid fa-circle-info fa-fw"></i>
                                                Jumlah</span>
                                            @error('jumlah')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Kode Random</label>
                                    <div class="space-x-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="random" type="radio"
                                                id="example-radios-inline2" wire:model.lazy="random" value="1">
                                            <label class="form-check-label" for="example-radios-inline2">Kode
                                                Manual</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="random" type="radio"
                                                id="example-radios-inline1" wire:model.lazy="random" value="2">
                                            <label class="form-check-label" for="example-radios-inline1">Kode
                                                Random</label>
                                        </div>
                                    </div>
                                </div>
                                @if ($random == '1')
                                    <div class="mb-4">
                                        <label class="form-label">Kode Manual <span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('kode_manual') is-invalid @enderror"
                                            placeholder="Kode Manual" wire:model="kode_manual">
                                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                            Kode Manual</span>
                                        @error('kode_manual')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @elseif ($random == '2')
                                    <div class="mb-4">
                                        <label class="form-label">Kode Random <span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('kode_random') is-invalid @enderror"
                                            placeholder="Kode Random" wire:model="kode_random" disabled>
                                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                            Kode Random</span>
                                        @error('kode_random')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                                <div class="mb-4">
                                    <label class="form-label">Pilih Tanggal dan Waktu Expired <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text"
                                            class="js-flatpickr form-control @error('from') is-invalid @enderror"
                                            id="example-flatpickr-datetime-24" name="example-flatpickr-datetime-24"
                                            data-enable-time="true" data-time_24hr="true" wire:model="from"
                                            placeholder="From">
                                        <span class="input-group-text fw-semibold">
                                            <i class="fa fa-fw fa-arrow-right"></i>
                                        </span>
                                        <input type="text"
                                            class="js-flatpickr form-control @error('to') is-invalid @enderror"
                                            id="example-flatpickr-datetime-24" name="example-flatpickr-datetime-24"
                                            data-enable-time="true" data-time_24hr="true" wire:model="to"
                                            placeholder="To">
                                    </div>
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        Pilih Tanggal dan Waktu Expired</span>
                                </div>
                                <div class="mb-4">
                                    <label for="">Deskripsi <span class="text-danger">*</span></label>
                                    <textarea wire:model="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                                        placeholder="Deskripsi"></textarea>
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        Deskripsi</span>
                                    @error('deskripsi')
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
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Nama Diskon</h3>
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
                                <th><a wire:click.prevent="sortBy('nama_diskon')" role="button"
                                        href="javascript:void(0)">
                                        Nama Diskon
                                        @if ($sortField == 'nama_diskon')
                                            @if ($sortAsc == 'asc')
                                                <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>
                                            @else
                                                <i class="fa fa-sort-alpha-desc" aria-hidden="true"></i>
                                            @endif
                                        @else
                                            <i class="fa fa-sort" aria-hidden="true"></i>
                                        @endif
                                    </a></th>
                                <th>
                                    <a wire:click.prevent="sortBy('jumlah')" role="button" href="javascript:void(0)">
                                        Jumlah
                                        @if ($sortField == 'jumlah')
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
                                        Tipe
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
                                    <a wire:click.prevent="sortBy('kode')" role="button" href="javascript:void(0)">
                                        Kode
                                        @if ($sortField == 'kode')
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
                                    <td class="font-size-sm">
                                        {{ $result->kode }}
                                    </td>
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
    @else
        <div class="content content-full">
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Nama Diskon</h3>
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
                                <th><a wire:click.prevent="sortBy('nama_diskon')" role="button"
                                        href="javascript:void(0)">
                                        Nama Diskon
                                        @if ($sortField == 'nama_diskon')
                                            @if ($sortAsc == 'asc')
                                                <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>
                                            @else
                                                <i class="fa fa-sort-alpha-desc" aria-hidden="true"></i>
                                            @endif
                                        @else
                                            <i class="fa fa-sort" aria-hidden="true"></i>
                                        @endif
                                    </a></th>
                                <th>
                                    <a wire:click.prevent="sortBy('jumlah')" role="button" href="javascript:void(0)">
                                        Jumlah
                                        @if ($sortField == 'jumlah')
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
                                        Tipe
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
                                    <a wire:click.prevent="sortBy('kode')" role="button" href="javascript:void(0)">
                                        Kode
                                        @if ($sortField == 'kode')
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
                            @foreach ($diskon_a as $result)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        <strong>{{ $diskon_a->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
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
                                    <td class="font-size-sm">
                                        {{ $result->kode }}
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
                            Showing {{ $diskon_a->firstItem() }} to {{ $diskon_a->lastItem() }} out of
                            {{ $diskon_a->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $diskon_a->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
