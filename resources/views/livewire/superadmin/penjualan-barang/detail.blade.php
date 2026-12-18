<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Laporan Detail Penjualan Barang</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        <a href="/superadmin/penjualan-barang"
                        class="btn rounded-pill btn-hero btn-dark"><i class="fa-solid fa-arrow-left me-2"></i>
                        Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Laporan Detail Penjualan Barang</h3>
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
        </div>
    </div>
    <div class="content content-full">
        <div class="row">
            <div class="col-lg-4">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <div class="row">
                                <div class="col-6">
                                    Grafik Transaksi
                                </div>
                                <div class="col-6 text-end" style="font-size: 13px">
                                    Per Menu
                                </div>
                            </div>
                        </h3>
                    </div>
                    <div class="block-content">
                        <div style="height: 20rem;">
                            <livewire:livewire-line-chart key="{{ $chart->reactiveKey() }}"
                                :line-chart-model="$chart" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <div class="row">
                                <div class="col-6">
                                    Grafik Pendapatan
                                </div>
                                <div class="col-6 text-end" style="font-size: 13px">
                                    Per Menu
                                </div>
                            </div>
                        </h3>
                    </div>
                    <div class="block-content">
                        <div style="height: 20rem;">
                            <livewire:livewire-line-chart key="{{ $hasil->reactiveKey() }}"
                                :line-chart-model="$hasil" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <div class="row">
                                <div class="col-6">
                                    Grafik Keuntungan
                                </div>
                                <div class="col-6 text-end" style="font-size: 13px">
                                    Per Menu
                                </div>
                            </div>
                        </h3>
                    </div>
                    <div class="block-content">
                        <div style="height: 20rem;">
                            <livewire:livewire-line-chart key="{{ $sum->reactiveKey() }}" :line-chart-model="$sum" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Laporan Penjualan Menu</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr class="text-center">
                            <th>Tanggal</th>
                            <th>Jumlah Transaksi</th>
                            <th>Pendapatan</th>
                            <th>Keuntungan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billing as $result)
                            <tr class="text-center">
                                <td class="text-center font-size-sm">
                                    {{ $result->tanggal }}
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->jumlah }}
                                </td>
                                <td class="font-size-sm">
                                    {{ Currency_IDR($result->total) }}
                                </td>
                                <td class="font-size-sm">
                                    {{ Currency_IDR($result->hpp) }}
                                </td>
                                <td class="font-size-sm">
                                    <a href="javascript:void(0)" wire:click='export_tanggal({{ preg_replace("/[^0-9]/", "", $result->tanggal) }})'
                                        class="btn btn-pill btn-sm btn-secondary btn-air-secondary" title="Edit">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="text-center">
                            <td><b>Total</b></td>
                            <td>{{ $jumlah }}</td>
                            <td>{{ Currency_IDR($total) }}</td>
                            <td>{{ Currency_IDR($hpp) }}</td>
                        </tr>
                    </tfoot>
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
