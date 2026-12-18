<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Reset Semua Data</div>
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
                <h3 class="block-title">Reset Data</h3>
            </div>
            <div class="block-content block-content-full">
                <p>
                    Data akan dihapus Semua
                </p>
                <a href="javascript:void(0)" wire:click="hapus" class="btn btn-primary btn-sm" onclick="confirm('Apakah Anda Yakin Ingin Menghapus Semua Data?') || event.stopImmediatePropagation()">Hapus Semua Data</a>
            </div>
        </div>
    </div>
</div>
