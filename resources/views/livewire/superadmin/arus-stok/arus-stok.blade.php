<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Laporan Arus Stok</div>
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
                <h3 class="block-title">Laporan Arus Stok</h3>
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
                    <div class="col-4">
                        <div class="text-end">
                            <h3 class="mb-4 block-title">
                                <a href="javascript:void(0)" wire:click='export()'
                                    class="btn btn-pill btn-sm btn-secondary btn-air-secondary" title="Edit">
                                    <i class="fa-solid fa-download"></i> Export
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <div class="container">
                    @if (empty($tanggal1))
                        {{ \Carbon\Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y') }}
                    @elseif (!empty($tanggal1))
                        {{ \Carbon\Carbon::createFromTimestamp(strtotime($tanggal1))->isoFormat('dddd, DD MMMM Y') }}
                    @endif
                </div>
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kode Barang</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($detail as $result)
                            <tr class="text-center">
                                <td class="text-center font-size-sm">
                                    <strong>{{ $detail->currentPage() * 10 - 10 + $loop->iteration }}</strong>
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->menu->nama_menu }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->menu->kode }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->masuk ?? '0' }}
                                </td>
                                <td class="text-center font-size-sm">
                                    {{ $result->kurang ?? '0' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                <div class="row">
                    <div class="col-6 d-flex align-item-center">
                        Showing {{ $detail->firstItem() }} to {{ $detail->lastItem() }} out of
                        {{ $detail->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $detail->links('vendor.livewire.bootstrap') }}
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
