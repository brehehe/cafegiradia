<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Laporan Penjualan Barang</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        {{-- <a href="/superadmin/penjualan-barang"
                            class="btn rounded-pill btn-hero btn-dark"><i class="fa-solid fa-arrow-left me-2"></i>
                            Kembali</a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Laporan Penjualan Barang</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr class="text-center">
                            <th>#</th>
                            <th>Nama</th>
                            <th>Jumlah</th>
                            <th>Total Pendapatan</th>
                            <th>Keuntungan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billing as $result)
                            <tr class="text-center">
                                <td class="text-center font-size-sm">
                                    <strong>{{ $billing->currentPage() * 10 - 10 + $loop->iteration }}</strong>
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->menu->nama_menu }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->total }}
                                </td>
                                <td class="font-size-sm">
                                    {{ Currency_IDR($result->pendapatan) }}
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ Currency_IDR($result->pendapatan - $result->keuntungan) }}
                                </td>
                                <td class="font-size-sm">
                                    <a href="/superadmin/penjualan-barang/{{ $result->menu->id }}" class="btn btn-pill btn-sm btn-primary btn-air-primary"><i class="fa fa-eye"></i></a>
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
@push('scripts')
    <script>
        $(function() {
            $('#testDateRange').daterangepicker({
                opens: 'left'
            }, function(start, end, label) {
                console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end
                    .format('YYYY-MM-DD'));
            });
        });
    </script>
@endpush
