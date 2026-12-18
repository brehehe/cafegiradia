<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Laporan Laba Rugi</div>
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
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Tanggal Laporan</h3>
            </div>
            <div class="block-content block-content-full">
                <div class="row">
                    <div class="col-4 mb-3 d-flex">
                        <input type="text" class="js-flatpickr form-control" id="example-flatpickr-default"
                            name="example-flatpickr-default" wire:model="from" placeholder="From">
                    </div>
                    <div class="col-4 mb-3 d-flex">
                        <input type="text" class="js-flatpickr form-control" id="example-flatpickr-default"
                            name="example-flatpickr-default" wire:model="to" placeholder="To">
                    </div>
                </div>
            </div>
        </div>
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Detail Laba Rugi</h3>
            </div>
            <div class="block-content block-content-full">
                <p class="font-14 font-black medium">
                    <span class="statusFilter">
                        {{ \Carbon\Carbon::createFromTimestamp(strtotime($from))->isoFormat('dddd, DD MMMM Y') }} - {{ \Carbon\Carbon::createFromTimestamp(strtotime($to))->isoFormat('dddd, DD MMMM Y') }}
                    </span>
                </p>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card p-2 card-header">
                            <span class="font-14 medium font-gray-bold">Laba Bersih</span><br>
                            <p class="font-16 font-black medium" id="totalNeto">{{ Currency_IDR($nominal - $hpp) }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-4">
                                <span class="font-14 medium font-gray-bold">Total Pemasukan</span><br>
                                <p class="font-16 font-black medium margin-top-5" id="totalMasuk">
                                    {{ Currency_IDR($nominal) }}</p>
                            </div>
                            <div class="col-md-4">
                                <span class="font-14 medium font-gray-bold">Penjualan</span><br>
                                <p class="font-16 font-green medium margin-top-5" id="tlPenjualan"><span
                                        style="color: green"> {{ Currency_IDR($nominal) }}</span></p>
                            </div>
                            <div class="col-md-4">
                                <span class="font-14 medium font-gray-bold">Pemasukan Lain</span><br>
                                <p class="font-16 font-green medium margin-top-5" id="tlMasukLain"><span
                                        style="color: green">Rp. 0</span></p>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-4">
                                <span class="font-14 medium font-gray-bold">Total Pengeluaran</span><br>
                                <p class="font-16 font-black medium margin-top-5" id="totalLuar">
                                    {{ Currency_IDR($hpp) }}</p>
                            </div>
                            <div class="col-md-4">
                                <span class="font-14 medium font-gray-bold">Harga Pokok Penjualan</span><br>
                                <p class="font-16 font-red medium margin-top-5" id="tlPokok"><span
                                        style="color: red">{{ Currency_IDR($hpp) }}</span></p>
                            </div>
                            <div class="col-md-4">
                                <span class="font-14 medium font-gray-bold">Pengeluaran Lain</span><br>
                                <p class="font-16 font-red medium margin-top-5" id="tlLuarLain"><span
                                        style="color: red">Rp. 0</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Tabel Laba Rugi</h3>
            </div>
            <div class="block-content block-content-full">
                <div class="text-end">
                    <h3 class="block-title mb-4">
                        <a href="javascript:void(0)" wire:click='export({{ preg_replace("/[^0-9]/", "", $tanggal) }})'
                            class="btn btn-pill btn-sm btn-secondary btn-air-secondary" title="Edit">
                            <i class="fa-solid fa-download"></i> Export
                        </a>
                    </h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="tb-head">Tanggal</th>
                                <th class="tb-head">Kategori</th>
                                <th class="tb-head">Nominal</th>
                                <th class="tb-head">HPP</th>
                                <th class="tb-head">Catatan</th>
                                <th class="tb-head" style="width: 200px"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($billing as $item)
                                <tr>
                                    <td>{{ $item->created_at }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ Currency_IDR($item->nominal) }}</td>
                                    <td>{{ Currency_IDR($item->hpp) }}</td>
                                    <td>{{ $item->catatan }}</td>
                                    <td></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
