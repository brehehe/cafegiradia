<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    @include('livewire.superadmin.data-pembelian.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Laporan Data Transaksi</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    {{-- <div class="my-2 btn-group">
                        <a href="/superadmin/laporan/{{ $tahun }}/{{ $bulan }}"
                            class="btn rounded-pill btn-hero btn-dark"><i class="fa-solid fa-arrow-left me-2"></i>
                            Kembali</a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Laporan Data Transaksi</h3>
            </div>
            <div class="block-content">
                <div class="row">
                    <div class="col-8">
                        <div class="row">
                            <div class="mb-3 col-4 d-flex">
                                <input type="text" class="js-flatpickr form-control" id="example-flatpickr-default"
                                    name="example-flatpickr-default" wire:model="from" placeholder="From">
                            </div>
                            <div class="mb-3 col-4 d-flex">
                                <input type="text" class="js-flatpickr form-control" id="example-flatpickr-default"
                                    name="example-flatpickr-default" wire:model="to" placeholder="To">
                            </div>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <a href="javascript:void(0)" wire:click='export()'
                            class="btn btn-pill btn-sm btn-secondary btn-air-secondary" title="Edit">
                            <i class="fa-solid fa-download"></i> Export
                        </a>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Catatan</th>
                            <th>Tanggal</th>
                            <th>Tipe Pembayaran</th>
                            <th>Total Tagihan</th>
                            <th>Yang Dibayarkan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billing as $result)
                            <tr class="text-center">
                                <td class="text-center font-size-sm">
                                    <strong>{{ $billing->currentPage() * 10 - 10 + $loop->iteration }}</strong>
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->catatan }}
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->tanggal }}
                                </td>
                                <td class="font-size-sm">
                                    Tunai
                                </td>
                                <td class="font-size-sm">
                                    {{ Currency_IDR($result->nominal) }}
                                </td>
                                <td class="font-size-sm">
                                    {{ Currency_IDR($result->bayar) }}
                                </td>
                                <td class="font-size-sm">
                                    <button type="button" class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                        data-bs-toggle="modal" data-bs-target="#view"
                                        wire:click="view({{ $result->id }})"><i class="fa fa-eye"></i>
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
                        Showing {{ $billing->firstItem() }} to {{ $billing->lastItem() }} out of
                        {{ $billing->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $billing->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
