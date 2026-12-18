<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Laporan Pengunjung Per Tahun</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">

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
                                    Grafik Keuntungan
                                </div>
                                <div class="col-6 text-end" style="font-size: 13px">
                                    Per Tahun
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
                <h3 class="block-title">Laporan Pengunjung Per Tahun</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr class="text-center">
                            <th>Tahun</th>
                            <th>Jumlah Pengunjung</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billing as $result)
                            <tr class="text-center">
                                <td class="text-center font-size-sm">
                                    {{ $result->year }}
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->tahun }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <a href="/superadmin/pengunjung/{{ $result->year }}"
                                        class="btn btn-pill btn-sm btn-primary btn-air-primary" title="Edit">
                                        <i class="fa-solid fa-eye"></i>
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
