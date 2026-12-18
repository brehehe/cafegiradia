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
                                            <p class="fw-semibold mb-1">{{ $item->menu->nama_menu }}</p>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill bg-primary">{{ $item->jumlah }}</span>
                                        </td>
                                        <td class="text-end">
                                            {{ Currency_IDR($item->harga_beli) }}
                                        </td>
                                        <td class="text-end">{{ Currency_IDR($item->pengeluran) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
