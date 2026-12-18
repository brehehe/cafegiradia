<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Manajemen Menu</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($log == 'data')
                            <a href="/superadmin/manajemen-stok/data" class="btn rounded-pill btn-hero btn-dark"><i
                                    class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        @elseif ($log == 'all')
                            <a href="/superadmin/manajemen-stok-a/all" class="btn rounded-pill btn-hero btn-dark"><i
                                    class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- The best athlete wants his opponent at his best. --}}
    @if ($log == 'data')
        <div class="content content-full">
            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Log Messages</h3>
                </div>
                <div class="block-content">
                    @include('livewire.superadmin.components.show-search')
                </div>
                <div class="block-content">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-vcenter">
                            <thead>
                                <tr>
                                    <td>Tanggal</td>
                                    <td>Masuk</td>
                                    <td>Keluar</td>
                                    <td>Stok</td>
                                    <td>Harga Jual</td>
                                    <td>Mode</td>
                                    <td>Keterangan</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detail as $item)
                                    <tr>
                                        <td class="text-center font-size-sm">
                                            {{ $item->tanggal }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $item->masuk ?? '-' }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $item->kurang ?? '-' }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $item->total }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ Currency_IDR($item->menu->harga_jual) }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $item->keterangan }}
                                        </td>
                                        <td class="font-size-sm">
                                            {{ $item->deskripsi }}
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
    @elseif ($log == 'all')
        <div class="content content-full">
            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Log Messages</h3>
                </div>
                <div class="block-content">
                    @include('livewire.superadmin.components.show-search')
                </div>
                <div class="block-content">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-vcenter">
                            <thead>
                                <tr>
                                    <td>Tanggal</td>
                                    <td>Masuk</td>
                                    <td>Keluar</td>
                                    <td>Stok</td>
                                    <td>Mode</td>
                                    <td>Keterangan</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detail as $item)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        {{ $item->tanggal }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $item->masuk ?? '-' }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $item->kurang ?? '-' }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $item->total }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $item->keterangan }}
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $item->deskripsi }}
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
    @endif
</div>
