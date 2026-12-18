<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Laporan Pembelian Per Hari</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        <div class="my-2 btn-group">
                            <a href="/superadmin/lap-pembelian/{{ $tahun }}" class="btn rounded-pill btn-hero btn-dark"><i
                                    class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="row">
            <div class="col-lg-6">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <div class="row">
                                <div class="col-6">
                                    Grafik Transaksi Pembelian
                                </div>
                                <div class="col-6 text-end" style="font-size: 13px">
                                    Per Hari
                                </div>
                            </div>
                        </h3>
                    </div>
                    <div class="block-content">
                        <div style="height: 20rem;">
                            <livewire:livewire-line-chart key="{{ $chart->reactiveKey() }}" :line-chart-model="$chart" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <div class="row">
                                <div class="col-6">
                                    Grafik Total Pengeluaran
                                </div>
                                <div class="col-6 text-end" style="font-size: 13px">
                                    Per Hari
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
                <h3 class="block-title">Laporan Pembelian Per Hari</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr class="text-center">
                            <th>Tanggal</th>
                            <th>Jumlah Pembelian</th>
                            <th>Pengeluaran</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billing as $result)
                            <tr class="text-center">
                                <td class="text-center font-size-sm">
                                    {{ $result->year }}/{{ $bulan }}/{{ $tahun }}
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->total }}
                                </td>
                                <td class="font-size-sm">
                                    {{ Currency_IDR($result->pengeluran) }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <a href="/superadmin/lap-pembelian/{{ $tahun }}/{{ $bulan }}/{{ $result->year }}"
                                        class="btn btn-pill btn-sm btn-primary btn-air-primary" title="Edit">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="javascript:void(0)" wire:click='export({{ $tahun }},{{ $bulan }},{{ $result->year }})'
                                        class="btn btn-pill btn-sm btn-secondary btn-air-secondary" title="Edit">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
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
