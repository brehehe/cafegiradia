<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Konfigurasi</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="row">
            <div class="col-lg-6">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Form Konfigurasi</h3>
                    </div>
                    <div class="block-content block-content-full">
                        <div class="row push">
                            <label class="col-lg-3 col-form-label">Upload Logo </label>
                            <div class="col-lg-9">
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
                                @error('foto')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('alamat') is-invalid @enderror" type="text"
                                    placeholder="Alamat..." wire:model="alamat">
                                @error('alamat')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">
                                No. Telp
                                <span class="text-secondary fs-sm d-block">*Gunakan Awalan Kode Negara</span>
                                <span class="text-secondary fs-sm d-block">Contoh : 62xxx</span>
                            </label>
                            <div class="col-sm-9">
                                <input class="form-control @error('no_telp') is-invalid @enderror" type="number"
                                    placeholder="No Telp..." wire:model="no_telp">
                                @error('no_telp')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">
                                Fax
                            </label>
                            <div class="col-sm-9">
                                <input class="form-control @error('fax') is-invalid @enderror" type="number"
                                    placeholder="Fax..." wire:model="fax">
                                @error('fax')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">E-Mail</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('email') is-invalid @enderror" type="email"
                                    placeholder="E-Mail..." wire:model="email">
                                @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Deskripsi</label>
                            <div class="col-sm-9">
                                <textarea wire:model="deskripsi" style="height: 200px" placeholder="Deskripsi"
                                    class="form-control @error('deskripsi') is-invalid @enderror"></textarea>
                                @error('deskripsi')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Detail Konfigurasi</h3>
                    </div>
                    <div class="block-content block-content-full">
                        <div class="row push">
                            <label class="col-lg-3 col-form-label">Logo </label>
                            @if (empty($data->foto))
                                <img id="logo" src="{{ asset('assets/images/aaa.png') }}"
                                    style="width: 132px; height: 30px;" title="Koice" alt="Koice">
                                <p>Default Logo</p>
                            @elseif (!empty($data->foto))
                                <img id="logo" src="{{ asset('storage/' . $data->foto) }}"
                                    style="width: 132px; height: 30px;" title="Koice" alt="Koice">
                            @endif
                        </div>
                        <div class="mb-3 row push">
                            <label class="col-lg-12 col-form-label">Alamat</label>
                            <div class="col-lg-12">
                                <textarea class="form-control" disabled>{{ $data->alamat ?? '-' }}</textarea>
                            </div>
                        </div>
                        <div class="mb-3 row push">
                            <label class="col-lg-12 col-form-label">
                                No. Telp
                            </label>
                            <div class="col-lg-12">
                                <input type="text" value="{{ $data->no_hp ?? '-' }}" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="mb-3 row push">
                            <label class="col-lg-12 col-form-label">
                                FAX
                            </label>
                            <div class="col-lg-12">
                                <input type="text" value="{{ $data->fax ?? '-' }}" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="mb-3 row push">
                            <label class="col-lg-12 col-form-label">E-Mail</label>
                            <div class="col-lg-12">
                                <input type="text" value="{{ $data->email ?? '-' }}" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="mb-3 row push">
                            <label class="col-lg-12 col-form-label">Deskripsi</label>
                            <div class="col-lg-12">
                                <textarea class="form-control" style="height: 200px"
                                    disabled>{{ $data->deskripsi ?? '-' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
