<div>
    @include('livewire.superadmin.ingredients.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Ingredients</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($type == 'data')
                            <a href="javascript:void(0)"></a>
                            <div class="space-x-1">
                                <div class="dropdown d-inline-block">
                                    <button type="button" class="btn rounded-pill btn-hero btn-alt-info"
                                        id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <i class="fa fa-fw fa-user d-sm-none"></i>
                                        <span class="d-none d-sm-inline-block">Tambah Ingredients</span>
                                        <i class="fa fa-fw fa-angle-down opacity-50 ms-1 d-none d-sm-inline-block"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end p-0"
                                        aria-labelledby="page-header-user-dropdown">
                                        <div class="p-2">
                                            <a class="dropdown-item" href="javascript:void(0)"
                                                wire:click="changemount('semi_raw_ingredients')">
                                                Semi Raw Ingredients
                                            </a>
                                            <a class="dropdown-item" href="javascript:void(0)"
                                                wire:click="changemount('raw_ingredients')">
                                                Raw Ingredients
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($type == 'semi_raw_ingredients' || $type == 'raw_ingredients')
                            <div class="space-x-1">
                                <div class="dropdown d-inline-block">
                                    <button type="button" class="btn rounded-pill btn-hero btn-alt-info"
                                        id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <i class="fa fa-fw fa-user d-sm-none"></i>
                                        <span class="d-none d-sm-inline-block">Tambah Ingredients</span>
                                        <i class="fa fa-fw fa-angle-down opacity-50 ms-1 d-none d-sm-inline-block"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end p-0"
                                        aria-labelledby="page-header-user-dropdown">
                                        <div class="p-2">
                                            <a class="dropdown-item" href="javascript:void(0)"
                                                wire:click="changemount('semi_raw_ingredients')">
                                                Semi Raw Ingredients
                                            </a>
                                            <a class="dropdown-item" href="javascript:void(0)"
                                                wire:click="changemount('raw_ingredients')">
                                                Raw Ingredients
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0)" wire:click="changemount('data')"
                                class="btn rounded-pill btn-hero btn-alt-danger" style="margin-left: 10px;">
                                <i class="fa-solid fa-arrow-left me-2"></i>
                                Kembali
                            </a>
                        @elseif (is_numeric($type))
                            <span wire:click="changemount('data')" class="btn rounded-pill btn-hero btn-alt-danger"
                                style="margin-left: 10px;">
                                <i class="fa-solid fa-arrow-left me-2"></i>
                                Kembali
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($type == 'data')
        <div class="content content-full">
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Bahan - Bahan</h3>
                </div>
                <div class="block-content mb-4">
                    <div class="row">
                        <div class="col-8">
                            <div class="input-group">
                                <select class="form-select" wire:model="perPage">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                                <select class="form-select" wire:model="ingredients_ra">
                                    <option value="0">All Ingredients</option>
                                    <option value="2">Raw Ingredients</option>
                                    <option value="1">Semi Raw Ingredients</option>
                                </select>
                                <select class="form-select" wire:model="name_category">
                                    <option value="0">All Category</option>
                                    @foreach ($ingredients_category1 as $item)
                                        <option value="{{ $item->nama_kategori }}">{{ $item->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="input-group-text"><i class="fa-regular fa-magnifying-glass"></i></span>
                                <input class="form-control" type="search" placeholder="Cari Sesuatu.."
                                    wire:model="search">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th>Nama Bahan</th>
                                <th>Kategori Bahan</th>
                                <th>In Stock</th>
                                <th>Unit</th>
                                <th>Alert At</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ingredients as $item)
                                <tr>
                                    <td>
                                        @if ($item->raw_ingredients == 1)
                                            <i class="fa fa-check-double"></i>
                                        @endif
                                        {{ $item->ingredients_name }}
                                    </td>
                                    <td>{{ $item->nama_kategori }}</td>
                                    <td>{{ $item->in_stock }}</td>
                                    <td>{{ $item->unit->name_unit }}</td>
                                    <td>
                                        @if ($item->in_stock <= $item->alert_at)
                                            {{ $item->ingredients_name }} - Low Stock
                                        @endif
                                    </td>
                                    <td>
                                        <a href="javascript:void(0)" wire:click="changemount({{ $item->id }})"
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button
                                            onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                            wire:click="delete_ingredients({{ $item->id }})"
                                            class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip"
                                            title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                    <div class="row">
                        <div class="col-6 d-flex align-item-center">
                            Showing {{ $ingredients->firstItem() }} to {{ $ingredients->lastItem() }} out of
                            {{ $ingredients->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $ingredients->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif(is_numeric($type))
        <div class="content content-full">
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Table
                        Raw Ingredients
                    </h3>
                </div>
                <div class="block-content block-content-full">
                    @if (!$edit)
                        <form wire:submit.prevent="submit">
                    @endif
                    <div class="mb-4">
                        <label class="form-label">Nama Bahan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ingredients_name') is-invalid @enderror"
                            placeholder="Nama Bahan" wire:model="ingredients_name">
                        @error('ingredients_name')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                            Nama Bahan</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Kategori Bahan</label>
                        <div class="input-group">
                            <select wire:model="nama_kategori" placeholder="Kategori Bahan"
                                class="form-select @error('nama_kategori') is-invalid @enderror">
                                @foreach ($ingredients_category1 as $item)
                                    <option value="{{ $item->nama_kategori }}">
                                        {{ $item->nama_kategori }}</option>
                                @endforeach
                            </select>
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal"
                                class="btn btn-primary"><i class="fa fa-plus"></i> Kategori Bahan</a>
                        </div>
                        @error('nama_kategori')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm">
                            <i class="fa-solid fa-circle-info fa-fw"></i>
                            Kategori Bahan
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Unit Satuan <span class="text-danger">*</span></label>
                        <select style="width: 100%" class="form-select @error('unit_id') is-invalid @enderror"
                            wire:model="unit_id" tabindex="-1" aria-hidden="true">
                            <option value="">Select Option</option>
                            @foreach ($unit as $item)
                                <option value="{{ $item->id }}">
                                    @if (!empty($item->satuan))
                                        {{ $item->name_unit }} ({{ $item->satuan }})
                                    @else
                                        {{ $item->name_unit }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('unit_id')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                            Unit Satuan</span>
                    </div>
                    @if ($raw_ingredients == 1)
                        @if (!$edit)
                            <div class="mb-4 row">
                                <label class="col-sm-3 col-form-label">Pilih Ingredients</label>
                                <div class="col-sm-9">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#resep"
                                        class="mb-3 btn btn-primary w-100">
                                        Add Ingredients
                                    </a>
                                </div>
                            </div>
                        @endif
                        @if (count($detail_recipe) > 0)
                            <div class="mb-4 row">
                                <label class="col-sm-3 col-form-label">Resep</label>
                                <div class="col-sm-9">
                                    <div class="table-responsive">
                                        <table class="table text-center table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Nama Bahan</th>
                                                    <th style="width: 30%">QTY</th>
                                                    <th>Unit</th>
                                                    <th>Avg Cost</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($detail_recipe as $result)
                                                    <tr>
                                                        <td>{{ $result->ingredients->ingredients_name }}</td>
                                                        <td>
                                                            @if ($edit == $result->id)
                                                                <form wire:submit.prevent="update_resep">
                                                            @endif
                                                            <div class="input-group">
                                                                <input type="number"
                                                                    @if ($edit == $result->id) wire:model="qty_edit" @else value="{{ $result->qty }}" disabled @endif
                                                                    class="form-control-sm form-control w-50"
                                                                    placeholder="0" value="0" step="any">
                                                                @if ($edit == $result->id)
                                                                    <button type="submit"
                                                                        class="btn btn-primary btn-sm"><i
                                                                            class="fa fa-save"></i></button>
                                                                    <a href="javascript:void(0)"
                                                                        class="btn btn-danger btn-sm"
                                                                        wire:click="resetinField"><i
                                                                            class="fa fa-close"></i></a>
                                                                @else
                                                                    <a href="javascript:void(0)"
                                                                        wire:click="edit_resep({{ $result->id }})"
                                                                        class="btn btn-warning btn-sm"><i
                                                                            class="fa fa-pen"></i></a>
                                                                    <a href="javascript:void(0)"
                                                                        class="btn btn-danger btn-sm"
                                                                        wire:click="delete({{ $result->id }})"><i
                                                                            class="fa fa-close"></i></a>
                                                                @endif
                                                                @if ($edit == $result->id)
                                                                    @error('qty_edit')
                                                                        <span
                                                                            class="invalid-feedback d-block">{{ $message }}</span>
                                                                    @enderror
                                                                @endif
                                                            </div>
                                                            @if ($edit == $result->id)
                                                                </form>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (!empty($result->ingredients->unit->satuan))
                                                                {{ $result->ingredients->unit->name_unit }}
                                                                ({{ $result->ingredients->unit->satuan }})
                                                            @else
                                                                {{ $result->ingredients->unit->name_unit }}
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($edit == $result->id)
                                                                @if (is_numeric($qty_edit))
                                                                    {{ Currency_IDR($qty_edit * $avg_cost) ?? 0 }}
                                                                @endif
                                                            @else
                                                                {{ Currency_IDR($result->avg_cost) }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-9">
                                            TOTAL AVG COST
                                        </div>
                                        <div class="col-md-3">
                                            {{ Currency_IDR($sum_detail ?? '') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                    <div class="mb-4 row">
                        <label class="col-sm-3 col-form-label">Inventory</label>
                        <div class="col-sm-9">
                            <div class="table-responsive">
                                <table class="table text-center table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Unit Name</th>
                                            <th>In Stock</th>
                                            <th>Alert At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $unit_sat->name_unit ?? '' }}</td>
                                            <td>
                                                <center>
                                                    <input type="number" wire:model="in_stock" disabled
                                                        class="form-control w-50" placeholder="0" value="0">
                                                </center>
                                            </td>
                                            <td>
                                                <center>
                                                    <input type="number" wire:model="alert_at"
                                                        class="form-control w-50" placeholder="0">
                                                </center>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <center>
                                <span class="text-secondary fs-sm">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    Stok barang tidak dapat diubah setelah menyimpan
                                    barang, jadi pastikan
                                    bahwa itu benar!
                                </span>
                            </center>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Harga Beli</label>
                        <div class="col-sm-9">
                            <div class="table-responsive">
                                <table class="table text-center table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Unit Name</th>
                                            <th>Harga Beli</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Per ({{ $unit_sat->name_unit ?? '' }})</td>
                                            <td>
                                                @if ($raw_ingredients == 0)
                                                    <center>
                                                        <input type="number" wire:model="harga_beli"
                                                            class="form-control w-50" placeholder="0" value="0">
                                                    </center>
                                                @else
                                                    <center>
                                                        <input type="number" value="{{ $harga_beli }}" disabled
                                                            class="form-control w-50" placeholder="0" value="0">
                                                    </center>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @if (!$edit)
                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                            <i class="fa-solid fa-plus me-2"></i> Tambah
                        </button>
                    @else
                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" disabled type="submit">
                            <i class="fa-solid fa-plus me-2"></i> Tambah
                        </button>
                    @endif
                    @if (!$edit)
                        </form>
                    @else
                        </form>
                    @endif
                    </form>
                </div>
            </div>
        </div>
    @elseif ($type == 'semi_raw_ingredients')
        <div class="content content-full">
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Table
                        Raw Semi Raw Ingredients
                    </h3>
                </div>
                <div class="block-content block-content-full">
                    @if (!$edit)
                        <form wire:submit.prevent="submit">
                    @endif
                    <div class="mb-4">
                        <label class="form-label">Nama Bahan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ingredients_name') is-invalid @enderror"
                            placeholder="Nama Bahan" wire:model="ingredients_name">
                        @error('ingredients_name')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                            Nama Bahan</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Kategori Bahan</label>
                        <div class="input-group">
                            <select wire:model="nama_kategori" placeholder="Kategori Bahan"
                                class="form-select @error('nama_kategori') is-invalid @enderror">
                                @foreach ($ingredients_category1 as $item)
                                    <option value="{{ $item->nama_kategori }}">
                                        {{ $item->nama_kategori }}</option>
                                @endforeach
                            </select>
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal"
                                class="btn btn-primary"><i class="fa fa-plus"></i> Kategori Bahan</a>
                        </div>
                        @error('nama_kategori')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm">
                            <i class="fa-solid fa-circle-info fa-fw"></i>
                            Kategori Bahan
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Unit Satuan <span class="text-danger">*</span></label>
                        <select style="width: 100%" class="form-select @error('unit_id') is-invalid @enderror"
                            wire:model="unit_id" tabindex="-1" aria-hidden="true">
                            <option value="">Select Option</option>
                            @foreach ($unit as $item)
                                <option value="{{ $item->id }}">
                                    @if (!empty($item->satuan))
                                        {{ $item->name_unit }} ({{ $item->satuan }})
                                    @else
                                        {{ $item->name_unit }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('unit_id')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                            Unit Satuan</span>
                    </div>
                    @if (!$edit)
                        <div class="mb-4 row">
                            <label class="col-sm-3 col-form-label">Pilih Ingredients</label>
                            <div class="col-sm-9">
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#resep"
                                    class="mb-3 btn btn-primary w-100">
                                    Add Ingredients
                                </a>
                            </div>
                        </div>
                    @endif
                    @if (count($resep) > 0)
                        <div class="mb-4 row">
                            <label class="col-sm-3 col-form-label">Resep</label>
                            <div class="col-sm-9">
                                <div class="table-responsive">
                                    <table class="table text-center table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>Nama Bahan</th>
                                                <th style="width: 30%">QTY</th>
                                                <th>Unit</th>
                                                <th>Avg Cost</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($resep as $result)
                                                <tr>
                                                    <td>{{ $result->ingredients->ingredients_name }}</td>
                                                    <td>
                                                        @if ($edit == $result->id)
                                                            <form wire:submit.prevent="update_resep">
                                                        @endif
                                                        <div class="input-group">
                                                            <input type="number"
                                                                @if ($edit == $result->id) wire:model="qty_edit" @else value="{{ $result->qty }}" disabled @endif
                                                                class="form-control-sm form-control w-50"
                                                                placeholder="0" value="0" step="any">
                                                            @if ($edit == $result->id)
                                                                <button type="submit" class="btn btn-primary btn-sm"><i
                                                                        class="fa fa-save"></i></button>
                                                                <a href="javascript:void(0)"
                                                                    class="btn btn-danger btn-sm"
                                                                    wire:click="resetinField"><i
                                                                        class="fa fa-close"></i></a>
                                                            @else
                                                                <a href="javascript:void(0)"
                                                                    wire:click="edit_resep({{ $result->id }})"
                                                                    class="btn btn-warning btn-sm"><i
                                                                        class="fa fa-pen"></i></a>
                                                                <a href="javascript:void(0)"
                                                                    class="btn btn-danger btn-sm"
                                                                    wire:click="delete({{ $result->id }})"><i
                                                                        class="fa fa-close"></i></a>
                                                            @endif
                                                            @if ($edit == $result->id)
                                                                @error('qty_edit')
                                                                    <span
                                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                                @enderror
                                                            @endif
                                                        </div>
                                                        @if ($edit == $result->id)
                                                            </form>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (!empty($result->ingredients->unit->satuan))
                                                            {{ $result->ingredients->unit->name_unit }}
                                                            ({{ $result->ingredients->unit->satuan }})
                                                        @else
                                                            {{ $result->ingredients->unit->name_unit }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($edit == $result->id)
                                                            @if (is_numeric($qty_edit))
                                                                {{ Currency_IDR($qty_edit * $avg_cost) ?? 0 }}
                                                            @endif
                                                        @else
                                                            {{ Currency_IDR($result->avg_cost) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-md-9">
                                        TOTAL AVG COST
                                    </div>
                                    <div class="col-md-3">
                                        {{ Currency_IDR($sum ?? '') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($unit_id)
                        <div class="mb-4 row">
                            <label class="col-sm-3 col-form-label">Inventory</label>
                            <div class="col-sm-9">
                                <div class="table-responsive">
                                    <table class="table text-center table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>Unit Name</th>
                                                <th>In Stock</th>
                                                <th>Alert At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ $unit_sat->name_unit ?? '' }}</td>
                                                <td>
                                                    <center>
                                                        <input type="number" wire:model="in_stock"
                                                            class="form-control w-50" placeholder="0" value="0">
                                                    </center>
                                                </td>
                                                <td>
                                                    <center>
                                                        <input type="number" wire:model="alert_at"
                                                            class="form-control w-50" placeholder="0">
                                                    </center>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <center>
                                    <span class="text-secondary fs-sm">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        Stok barang tidak dapat diubah setelah menyimpan
                                        barang, jadi pastikan
                                        bahwa itu benar!
                                    </span>
                                </center>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Harga Beli</label>
                            <div class="col-sm-9">
                                <div class="table-responsive">
                                    <table class="table text-center table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>Unit Name</th>
                                                <th>Harga Beli</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Per ({{ $unit_sat->name_unit ?? '' }})</td>
                                                <td>
                                                    <center>
                                                        <input type="number" value="{{ $sum }}" disabled
                                                            class="form-control w-50" placeholder="0" value="0">
                                                    </center>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (!$edit)
                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                            <i class="fa-solid fa-plus me-2"></i> Tambah
                        </button>
                        </form>
                    @else
                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" disabled type="submit">
                            <i class="fa-solid fa-plus me-2"></i> Tambah
                        </button>
                        </form>
                    @endif
                    </form>
                </div>
            </div>
        </div>
    @elseif ($type == 'raw_ingredients')
        <div class="content content-full">
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Table
                        Raw Ingredients
                    </h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
                        <div class="mb-4">
                            <label class="form-label">Nama Bahan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('ingredients_name') is-invalid @enderror"
                                placeholder="Nama Bahan" wire:model="ingredients_name">
                            @error('ingredients_name')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                Nama Bahan</span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Kategori Bahan</label>
                            <div class="input-group">
                                <select wire:model="nama_kategori" placeholder="Kategori Bahan"
                                    class="form-select @error('nama_kategori') is-invalid @enderror">
                                    @foreach ($ingredients_category1 as $item)
                                        <option value="{{ $item->nama_kategori }}">
                                            {{ $item->nama_kategori }}</option>
                                    @endforeach
                                </select>
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal"
                                    class="btn btn-primary"><i class="fa fa-plus"></i> Kategori
                                    Bahan</a>
                            </div>
                            @error('nama_kategori')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <span class="text-secondary fs-sm">
                                <i class="fa-solid fa-circle-info fa-fw"></i>
                                Kategori Bahan
                            </span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Unit Satuan <span class="text-danger">*</span></label>
                            <select style="width: 100%" class="form-select @error('unit_id') is-invalid @enderror"
                                wire:model="unit_id" tabindex="-1" aria-hidden="true">
                                <option value="">Select Option</option>
                                @foreach ($unit as $item)
                                    <option value="{{ $item->id }}">
                                        @if (!empty($item->satuan))
                                            {{ $item->name_unit }} ({{ $item->satuan }})
                                        @else
                                            {{ $item->name_unit }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('unit_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                Unit Satuan</span>
                        </div>
                        <div class="mb-4 row">
                            <label class="col-sm-3 col-form-label">Inventory</label>
                            <div class="col-sm-9">
                                <div class="table-responsive">
                                    <table class="table text-center table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>Unit Name</th>
                                                <th>In Stock</th>
                                                <th>Alert At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ $unit_sat->name_unit ?? '' }}</td>
                                                <td>
                                                    <center>
                                                        <input type="number" wire:model="in_stock"
                                                            class="form-control w-50" placeholder="0" value="0">
                                                    </center>
                                                </td>
                                                <td>
                                                    <center>
                                                        <input type="number" wire:model="alert_at"
                                                            class="form-control w-50" placeholder="0">
                                                    </center>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <center>
                                    <span class="text-secondary fs-sm">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        Stok barang tidak dapat diubah setelah menyimpan
                                        barang, jadi pastikan
                                        bahwa itu benar!
                                    </span>
                                </center>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Harga Beli</label>
                            <div class="col-sm-9">
                                <div class="table-responsive">
                                    <table class="table text-center table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>Unit Name</th>
                                                <th>Harga Beli</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Per ({{ $unit_sat->name_unit ?? '' }})</td>
                                                <td>
                                                    <center>
                                                        <input type="number" wire:model="harga_beli"
                                                            class="form-control w-50" placeholder="0" value="0">
                                                    </center>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                            <i class="fa-solid fa-plus me-2"></i> Tambah
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
