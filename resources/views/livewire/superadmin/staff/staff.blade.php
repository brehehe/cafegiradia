<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Manajemen Staff</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($type == 'data')
                            <a href="/superadmin/staff/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @else
                            <a href="/superadmin/staff/data" class="btn rounded-pill btn-hero btn-dark"><i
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
                    <h3 class="block-title">Table Staff</h3>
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
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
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
                                        {{ $result->name }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->email }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->role }}
                                    </td>
                                    @if ($result->role == 'superadmin')
                                    @else
                                        <td class="text-center font-size-sm">
                                            <a href="/superadmin/staff/{{ $result->id }}"
                                                class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button
                                                onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $result->id }})"
                                                class="btn btn-pill btn-sm btn-danger btn-air-danger"
                                                data-toggle="tooltip" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    @endif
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
                    <h3 class="block-title">Form Staff</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Email</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('email') is-invalid @enderror" type="text"
                                    placeholder="Email..." wire:model.defer="email">
                                @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Password</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('password') is-invalid @enderror" type="password"
                                    placeholder="Password..." wire:model.defer="password">
                                @error('password')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nama Lengkap</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('nama_lengkap') is-invalid @enderror" type="text"
                                    placeholder="Nama Lengkap..." wire:model.defer="nama_lengkap">
                                @error('nama_lengkap')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nomor Hp</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('no_hp') is-invalid @enderror" type="number"
                                    placeholder="Nomor Hp..." wire:model.defer="no_hp">
                                @error('no_hp')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('alamat') is-invalid @enderror" type="text"
                                    placeholder="Alamat..." wire:model.defer="alamat">
                                @error('alamat')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Role</label>
                            <div class="col-sm-9">
                                <select wire:model="role" class="form-control @error('role') is-invalid @enderror">
                                    <option value=" ">Pilih Role</option>
                                    <option value="superadmin">Admin</option>
                                    <option value="kasir">Kasir</option>
                                    <option value="waiter">Waiter</option>
                                    <option value="manajer">Manajer</option>
                                    <option value="kitchen">Kitchen</option>
                                </select>
                                @error('role')<span class="invalid-feedback d-block">{{ $message }}</span>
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
</div>
