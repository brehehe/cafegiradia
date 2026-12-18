<div>
    @section('style')
        <style>
            .lingkaran1 {
                width: 50px;
                height: 50px;
                background: #6c6b68;
                border-radius: 100%;
            }

        </style>
    @endsection
    <div wire:ignore.self class="modal fade" id="resep" tabindex="-1" role="dialog"
        aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Pilih Bahan</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-bs-dismiss="modal" wire:click="close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @if (empty($submenu))
                        <div class="modal-body">
                            <div class="mb-4">
                                <input type="search" placeholder="Cari Bahan" wire:model="search" class="form-control"
                                    id="">
                            </div>
                            @foreach ($ingredients as $item)
                                <a href="javascript:void(0)" wire:click="sub_id({{ $item->id }})"
                                    class="btn">
                                    <div class="lingkaran1"></div>
                                </a>
                                @if ($item->raw_ingredients == 1)
                                    <i class="fa fa-check-double"></i>
                                @endif
                                {{ $item->ingredients_name }}
                                <br>
                            @endforeach
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <a href="javascript:void(0)" data-bs-dismiss="modal" class="btn btn-warning">
                                    <i class="mr-1 bi bi-arrow-left"></i> Tutup
                                </a>
                            </div>
                        </div>
                    @elseif ($submenu)
                        <form wire:submit.prevent='save'>
                            <div class="modal-body">
                                <table class="table text-center table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Nama Bahan</th>
                                            <th>QTY</th>
                                            <th>Unit</th>
                                            <th>Avg Cost</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $submenu->ingredients_name }}</td>
                                            <td>
                                                <input type="number" wire:model="qty"
                                                    class="form-control @error('qty') is-invalid @enderror"
                                                    placeholder="0" value="0" step="any">
                                                @error('qty')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </td>
                                            <td>
                                                @if (!empty($submenu->unit->satuan))
                                                    {{ $submenu->unit->name_unit }}
                                                    ({{ $submenu->unit->satuan }})
                                                @else
                                                    {{ $submenu->unit->name_unit }}
                                                @endif
                                            </td>
                                            <td>
                                                @if (is_numeric($qty))
                                                    {{ Currency_IDR($qty * $avg_cost) ?? 0 }}
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <div class="btn-group" role="group">
                                    <span class="btn btn-warning" wire:click="back">
                                        <i class="mr-1 bi bi-arrow-left"></i> Kembali
                                    </span>
                                    <button type="submit" class="btn btn-primary">
                                        Simpan
                                        <i class="ml-1 bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
