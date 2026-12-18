<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Toko</div>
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
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Form Toko</h3>
            </div>
            <div class="block-content block-content-full">
                <div class="row">
                    <div class="col-lg-4">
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
                            @if (empty($toko->foto))
                                <img id="logo" src="{{ asset('assets/images/aaa.png') }}"
                                    style="width: 300px; height: 100px;" title="Koice" alt="Koice">
                                <p>Default Logo</p>
                            @elseif (!empty($toko->foto))
                                <img id="logo" src="{{ asset('storage/' . $toko->foto) }}"
                                    style="width: 300px; height: 100px;" title="Koice" alt="Koice">
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <form wire:submit.prevent='submit'>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Nama Toko</label>
                                <div class="col-sm-9">
                                    <input class="form-control @error('nama_toko') is-invalid @enderror" type="text"
                                        placeholder="Nama Toko..." wire:model="nama_toko">
                                    @error('nama_toko')<span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label">Pemilik Toko</label>
                                <div class="col-sm-9">
                                    <input class="form-control @error('pemilik_toko') is-invalid @enderror" type="text"
                                        placeholder="Pemilik Toko..." wire:model="pemilik_toko">
                                    @error('pemilik_toko')<span
                                            class="invalid-feedback d-block">{{ $message }}</span>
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
                                </label>
                                <div class="col-sm-9">
                                    <input class="form-control @error('no_hp') is-invalid @enderror" type="number"
                                        placeholder="No Telp..." wire:model.lazy="no_hp">
                                    @error('no_hp')<span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-sm-3 col-form-label">
                                    Kode Store
                                </label>
                                <div class="col-sm-9">
                                    Kode Store Ini Untuk Masuk Ke Menu Landing Page <a href="/{{ $akun_id }}" target="_blank">Masuk</a>
                                    <input class="form-control @error('akun_id') is-invalid @enderror" type="text"
                                        disabled placeholder="Kode Store..." wire:model.lazy="akun_id">
                                    @error('akun_id')<span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <label class="col-form-label">Provinsi</label>
                                    <select wire:model='province_id'
                                        class="form-select @error('province_id') is-invalid @enderror">
                                        <option value=" ">Pilih Provinsi</option>
                                        @foreach ($provinsi as $item)
                                            <option value="{{ $item->id }}">
                                                {{ ucwords(strtolower($item->name)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('province_id')<span
                                            class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label class="col-form-label">Kota / Kabupaten</label>
                                    <select wire:model='regency_id'
                                        class="form-select @error('regency_id') is-invalid @enderror">
                                        <option value=" ">Pilih Kota / Kabupaten</option>
                                        @foreach ($kota as $item)
                                            <option value="{{ $item->id }}">
                                                {{ ucwords(strtolower($item->name)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('regency_id')<span
                                            class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label class="col-form-label">Kecamatan</label>
                                    <select wire:model='district_id'
                                        class="form-select @error('district_id') is-invalid @enderror">
                                        <option value=" ">Pilih Kecamatan</option>
                                        @foreach ($kecamatan as $item)
                                            <option value="{{ $item->id }}">
                                                {{ ucwords(strtolower($item->name)) }}</option>
                                        @endforeach
                                    </select>
                                    @error('district_id')<span
                                            class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label class="col-form-label">Kelurahan</label>
                                    <select wire:model='village_id'
                                        class="form-select @error('village_id') is-invalid @enderror">
                                        <option value=" ">Pilih Kelurahan</option>
                                        @foreach ($kelurahan as $item)
                                            <option value="{{ $item->id }}">
                                                {{ ucwords(strtolower($item->name)) }}</option>
                                        @endforeach
                                    </select>
                                    @error('village_id')<span
                                            class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-3 col-lg-12 text-end">
                                    <button type="submit" wire:click="submit" class="btn btn-primary btn-sm text-end">Simpan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
