<div>
    <div wire:ignore.self class="modal fade" id="variant" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Topping </h5>
                    <button type="button" wire:click="close({{ $top_id }})" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="submit_topping({{ $top_id }})">
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9">
                                <span class="btn btn-primary w-100"
                                    wire:click.debounce.300ms="add({{ $i }})">Tambah
                                    Topping</span>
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
                        <button id="submit" type="submit" class="btn btn-primary w-100">
                            <i class="mr-1 fa fa-plus"></i>
                            Tambah
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="edit_topping" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Topping </h5>
                    <button type="button" class="btn-close" wire:click='close({{ $edit }})'
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Edit Topping</h3>
                        </div>
                        <div class="block-content block-content-full">
                            <form wire:submit.prevent="update_topping">
                                    <div class="mb-4 form-group">
                                        <label class="form-label">Isi Topping <span
                                                class="text-danger">*</span></label>
                                        <input type="text" placeholder="Isi Topping"
                                            class="form-control @error('isi_topping') is-invalid @enderror"
                                            wire:model="isi_topping" placeholder="Isi Topping...">
                                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                            Isi Topping</span>
                                        @error('isi_topping')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                <div class="mb-4 form-group">
                                    <label class="form-label">Harga <span class="text-danger">*</span></label>
                                    <input type="number" placeholder="Harga"
                                        class="form-control @error('harga_topping') is-invalid @enderror"
                                        wire:model="harga_topping" placeholder="Harga...">
                                    <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                        Harga</span>
                                    @error('harga_topping')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button class="btn rounded-pill btn-hero btn-primary btn-sm w-100" type="submit">
                                    <i class="fa-solid fa-plus me-2"></i> Update
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
