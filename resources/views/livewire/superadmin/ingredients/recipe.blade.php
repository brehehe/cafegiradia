<div>
    @include('livewire.superadmin.ingredients.modalrecipe')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Resep</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($type == 'data')
                            <a href="javascript:void(0)" wire:click="changemount('tambah')"
                                class="btn rounded-pill btn-hero btn-primary" style="margin-left: 10px;">
                                <i class="fa-solid fa-arrow-left me-2"></i>
                                Tambah
                            </a>
                        @elseif ($type == 'tambah' || is_numeric($type))
                            <span wire:click="changemount('data')" class="btn rounded-pill btn-hero btn-primary"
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
    <div class="content content-full">
        @if ($type == 'data')
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Data Resep</h3>
                </div>
                <div class="block-content">
                    @include('livewire.superadmin.components.show-search')
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Nama Menu</th>
                                <th>Nama Variant</th>
                                <th>Ingredients</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recipe as $item)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        <strong>{{ $recipe->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                    </td>
                                    <td>
                                        {{ $item->menu->nama_menu }}
                                    </td>
                                    <td>
                                        {{ $item->submenu->nama_varian ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $item->DetailRecipe->count() }} Ingredients
                                    </td>
                                    <td>
                                        <a href="javascript:void(0)" wire:click="changemount({{ $item->id }})"
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button
                                            onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                            wire:click="delete_recipe({{ $item->id }})"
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
                            Showing {{ $recipe->firstItem() }} to {{ $recipe->lastItem() }} out of
                            {{ $recipe->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $recipe->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($type == 'tambah')
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Tambah Resep
                    </h3>
                </div>
                <div class="block-content block-content-full">
                    @if (!$edit)
                        <form wire:submit.prevent="submit">
                    @endif
                    <div class="mb-4">
                        <label class="form-label">Nama Menu</label>
                        <div class="input-group">
                            <select wire:model="menu_id" placeholder="Nama Menu"
                                @if ($edit) disabled @endif
                                class="form-select @error('menu_id') is-invalid @enderror">
                                <option value=" ">Pilih Menu</option>
                                @foreach ($menu as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_menu }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('menu_id')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm">
                            <i class="fa-solid fa-circle-info fa-fw"></i>
                            Nama Menu
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Pilih Varian</label>
                        <select style="width: 100%"
                            @if ($edit) disabled @elseif ($opsi_variant == 0) disabled @endif
                            class="form-select @error('submenu_id') is-invalid @enderror" wire:model="submenu_id"
                            tabindex="-1" aria-hidden="true">
                            <option value=" ">Select Option</option>
                            @foreach ($submenu1->where('opsi_variant', 1) as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_varian }}</option>
                            @endforeach
                        </select>
                        @error('submenu_id')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                            Pilih Varian</span>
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
                </div>
            </div>
        @elseif (is_numeric($type))
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Edit Resep
                    </h3>
                </div>
                <div class="block-content block-content-full">
                    @if (!$edit)
                        <form wire:submit.prevent="submit">
                    @endif
                    <div class="mb-4">
                        <label class="form-label">Nama Menu</label>
                        <div class="input-group">
                            <select wire:model="menu_id" disabled placeholder="Nama Menu"
                                @if ($edit) disabled @endif
                                class="form-select @error('menu_id') is-invalid @enderror">
                                <option value=" ">Pilih Menu</option>
                                @foreach ($menu as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_menu }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Pilih Varian</label>
                        <select style="width: 100%"
                            @if ($edit) disabled @elseif ($opsi_variant == 0) disabled @endif
                            disabled class="form-select @error('submenu_id') is-invalid @enderror"
                            wire:model="submenu_id" tabindex="-1" aria-hidden="true">
                            <option value=" ">Select Option</option>
                            @foreach ($submenu1->where('opsi_variant', 1) as $item)
                                <option value="{{ $item->id }}">{{ $item->nama_varian }}</option>
                            @endforeach
                        </select>
                        @error('submenu_id')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                            Pilih Varian</span>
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
                                        {{ Currency_IDR($sum_detail ?? '') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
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
                </div>
            </div>
        @endif
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.select2').select2();
                $('.select2').on('change', function(e) {
                    let data = $(this).val();
                    window.livewire.find('4M3pPhFpbZE5NZkvnNsI').set('product.categories', data);
                });
                Livewire.on('setCategoriesSelect', values => {
                    $('.select2').val(values).trigger('change.select2');
                })
            });
        </script>
    @endpush
</div>
