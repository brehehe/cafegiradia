<div>
    <div class="row">
        <div class="col-8">
            <div class="row">
                <div class="col-4 mb-3 d-flex">
                    <div class="col-form-label pe-2">Show</div>
                    <select class="form-select" wire:model="perPage">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <div class="col-form-label ps-2">entries</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="input-group">
                <span class="input-group-text"><i class="fa-regular fa-magnifying-glass"></i></span>
                <input class="form-control" type="text" placeholder="Cari Sesuatu.." wire:model="search">
            </div>
        </div>
    </div>
</div>
