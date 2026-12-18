<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">
                        Laporan Transaksi Per Hari

                    </div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        <a href="/superadmin/laporan/{{ $tahun }}" class="btn rounded-pill btn-hero btn-dark"><i
                                class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="row">
            <div class="col-lg-12">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <div class="row">
                                <div class="col-6">
                                    Grafik Transaksi
                                </div>
                                <div class="col-6 text-end" style="font-size: 13px">
                                    Per Hari
                                </div>
                            </div>
                        </h3>
                    </div>
                    <div class="block-content">
                        <div style="height: 20rem;">
                            <livewire:livewire-column-chart key="{{ $chart->reactiveKey() }}"
                                :column-chart-model="$chart" />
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
                                    Grafik Keuntungan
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
            <div class="col-lg-6">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            <div class="row">
                                <div class="col-6">
                                    Grafik Pendapatan
                                </div>
                                <div class="col-6 text-end" style="font-size: 13px">
                                    Per Hari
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
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Laporan Transaksi Per Hari</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr class="text-center">
                            <th>Tanggal</th>
                            <th>Jumlah Penjualan</th>
                            <th>Pendapatan</th>
                            <th>Keuntungan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billing as $result)
                            <tr class="text-center">
                                <td class="text-center font-size-sm">
                                    @if ($bulan == '1')
                                        {{ $result->year }} - Januari - {{ $tahun }}
                                    @elseif ($bulan == '2')
                                        {{ $result->year }} - Februari - {{ $tahun }}
                                    @elseif ($bulan == '3')
                                        {{ $result->year }} - Maret - {{ $tahun }}
                                    @elseif ($bulan == '4')
                                        {{ $result->year }} - April - {{ $tahun }}
                                    @elseif ($bulan == '5')
                                        {{ $result->year }} - Mei - {{ $tahun }}
                                    @elseif ($bulan == '6')
                                        {{ $result->year }} - Juni - {{ $tahun }}
                                    @elseif ($bulan == '7')
                                        {{ $result->year }} - Juli - {{ $tahun }}
                                    @elseif ($bulan == '8')
                                        {{ $result->year }} - Agustus - {{ $tahun }}
                                    @elseif ($bulan == '9')
                                        {{ $result->year }} - Septembet - {{ $tahun }}
                                    @elseif ($bulan == '10')
                                        {{ $result->year }} - Oktober - {{ $tahun }}
                                    @elseif ($bulan == '11')
                                        {{ $result->year }} - November - {{ $tahun }}
                                    @elseif ($bulan == '12')
                                        {{ $result->year }} - Desember - {{ $tahun }}
                                    @endif
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->tahun }}
                                </td>
                                <td class="font-size-sm">
                                    {{ Currency_IDR($result->hasil) }}
                                </td>
                                <td class="font-size-sm">
                                    {{ Currency_IDR($result->total) }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <a href="/superadmin/laporan/{{ $tahun }}/{{ $bulan }}/{{ $result->year }}"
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
