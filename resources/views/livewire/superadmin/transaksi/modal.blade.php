<div>
    <div wire:ignore.self class="modal fade" id="view" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Billing - {{ $detail->catatan ?? '' }}</h5>
                    <button type="button" class="btn-close" wire:click="close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="submit">
                        <input type="number" oninput="this.value =
                            !!this.value && Math.abs(this.value) >= 1 ? Math.abs(this.value) : null"
                            wire:model="nominal" class="form-control" placeholder="Masukan Nominal">
                        @error('nominal')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <button type="submit" class="btn btn-primary mt-2">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
