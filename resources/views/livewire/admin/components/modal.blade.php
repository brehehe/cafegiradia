<div>
    <div wire:ignore.self class="modal fade" id="supplier" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Password </h5>
                    <button type="button" class="btn-close" wire:click="close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Password</label>
                        <div class="col-sm-9">
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" wire:model.defer="password"
                                placeholder="Password">
                            @error('password')<span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Konfirmasi Password</label>
                        <div class="col-sm-9">
                            <input class="form-control @error('password_confirmation') is-invalid @enderror"
                                type="password" placeholder="Konfirmasi Password..." wire:model="password_confirmation">
                            @error('password_confirmation')<span
                                    class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="button" wire:click="updatePassword" class="btn btn-sm btn-primary">Rubah</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
