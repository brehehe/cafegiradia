<div>
    <div wire:ignore.self class="modal fade" id="import" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <form wire:submit.prevent="simpan">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white">Detail Supplier </h5>
                        <button type="button" class="btn-close" wire:click="close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="block block-rounded block-fx-shadow">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <div class="mb-1">
                            <label class="form-label">File Excel</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror"
                                wire:model="file">
                            <small>Note<b class="text-danger">*</b> : Type File xlsl, xls</small>
                            @error('file')<span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="close"
                            data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
