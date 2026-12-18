<div>
    <!-- Page Content -->
    <div class="content content-full content-boxed">
        <div class="block block-rounded">
            <div class="block-content">
                <form wire:submit.prevent="submit">
                    <!-- User Profile -->
                    <h2 class="content-heading pt-0">
                        <i class="fa fa-fw fa-user-circle text-muted me-1"></i> Profile Pemilik {{ '('.$nama_lengkap.')' }}
                    </h2>
                    <div class="row push">
                        <div class="col-lg-8 col-xl-12">
                            <div class="mb-4">
                                <label class="form-label" for="dm-profile-edit-username">Email</label>
                                <input type="text"
                                    class="form-control @error('email')
                                    is-invalid
                                @enderror"
                                    wire:model="email" placeholder="Email..">
                                @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="dm-profile-edit-name">Nama Lengkap</label>
                                <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                    id="dm-profile-edit-name" wire:model="nama_lengkap" placeholder="Nama Lengkap..">
                                @error('nama_lengkap')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Alamat</label>
                                <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                                    wire:model="alamat" placeholder="Alamat..">
                                @error('alamat')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label">No Telepon</label>
                                <input type="number" class="form-control @error('no_hp') is-invalid @enderror"
                                    wire:model='no_hp' placeholder="No Telepon..">
                                @error('no_hp')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="row push">
                        <div class="col-lg-8 col-xl-5 offset-lg-4">
                            <div class="mb-4">
                                <button type="submit" class="btn btn-alt-primary">
                                    <i class="fa fa-check-circle opacity-50 me-1"></i> Update Profile
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- END Submit -->
                </form>
            </div>
        </div>
    </div>
</div>
