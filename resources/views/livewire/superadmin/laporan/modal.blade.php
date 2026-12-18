<div>
    <div wire:ignore.self class="modal fade" id="view" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pesanan - {{ $billing1->catatan ?? '' }} </h5>
                    <button type="button" class="btn-close" wire:click="close({{ $billing1->id ?? '' }})"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive push">
                        <table class="table table-bordered">
                            <thead class="bg-body">
                                <tr>
                                    <th class="text-center" style="width: 60px;"></th>
                                    <th>Product</th>
                                    <th class="text-center" style="width: 90px;">Qty</th>
                                    <th class="text-end" style="width: 120px;">Price</th>
                                    <th class="text-end" style="width: 120px;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detail as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <p class="mb-1 fw-semibold">
                                                @if ($item->menu->opsi_variant == 0)
                                                    {{ $item->menu->nama_menu }}
                                                @else
                                                    @if ($item->menu->opsi_variant == $item->submenu->opsi_variant)
                                                        {{ $item->menu->nama_menu }} -
                                                        {{ $item->submenu->nama_varian }}
                                                    @endif
                                                @endif
                                                @if (!empty(json_decode($item->selectTopping)))
                                                    <br>
                                                    <span class="text-secondary" style="font-size: 12.5px">
                                                        Topping :
                                                    </span>
                                                    @foreach (json_decode($item->selectTopping) as $result)
                                                        @foreach ($detailtopping->where('id', $result) as $data)
                                                            <br>
                                                            <span class="text-secondary" style="font-size: 12.5px">
                                                                {{ $data->isi_topping }} -
                                                                {{ Currency_IDR($data->harga_topping) }}
                                                            </span>
                                                        @endforeach
                                                    @endforeach
                                                @endif
                                                @if ($item->catatan)
                                                    <br>
                                                    <span class="text-secondary" style="font-size: 12.5px">
                                                        Catatan :
                                                    </span>
                                                    <br>
                                                    <span class="text-secondary" style="font-size: 12.5px">
                                                        {{ $item->catatan }}
                                                    </span>
                                                @endif
                                            </p>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill bg-primary">{{ $item->jumlah }}</span>
                                        </td>
                                        <td class="text-end">
                                            {{ Currency_IDR($item->total / $item->jumlah) }}
                                        </td>
                                        <td class="text-end">{{ Currency_IDR($item->total) }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4" class="fw-semibold text-end">Subtotal</td>
                                    <td class="text-end">{{ Currency_IDR($sum) }}</td>
                                </tr>
                                @if (!empty($billing1->discount_id))
                                    <tr>
                                        <td colspan="4" class="fw-semibold text-end">Diskon</td>
                                        @if ($billing1->discount->tipe == 1)
                                            <td class="text-end">{{ $billing1->discount->jumlah }}%</td>
                                        @else
                                            <td class="text-end">
                                                {{ Currency_IDR($billing1->discount->jumlah) }}
                                            </td>
                                        @endif
                                    </tr>
                                @endif
                                @if (!empty($billing1->tax_id))
                                    <tr>
                                        <td colspan="4" class="fw-semibold text-end">Pajak</td>
                                        <td class="text-end">{{ $billing1->tax_id }}%</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="4" class="fw-bold text-uppercase text-end bg-body-light">Total</td>
                                    <td class="fw-bold text-end bg-body-light">
                                        {{ Currency_IDR($billing1->nominal ?? '0') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
