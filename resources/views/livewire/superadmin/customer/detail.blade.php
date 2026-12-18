<div>
    @php
        $role = auth()->user()->role;
    @endphp
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Transaksi</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($detail == 'detail')
                            <a href="/superadmin/customer/data" class="btn rounded-pill btn-hero btn-dark"><i
                                    class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        @else
                            <a href="/superadmin/customer-a/all" class="btn rounded-pill btn-hero btn-dark"><i
                                    class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($detail == 'detail')
        <div class="content content-full" wire:poll>
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Transaksi </h3>
                </div>
                <div class="block-content">
                    @include('livewire.superadmin.components.show-search')
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">ID Struk</td>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Tanggal</td>

                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Nama</td>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Keuntungan</td>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Total Tagihan</td>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Yang Dibayarkan</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($billing as $item)
                                @php
                                    $label = $item->label;
                                @endphp
                                <tr>
                                    <td>
                                        <a
                                            href="/superadmin/customer/{{ $member_id }}/{{ $type }}/{{ $item->id }}/log">{{ $item->catatan }}</a>
                                    </td>
                                    <td>{{ $item->tanggal }}</td>
                                    <td>{{ $item->nama_pembeli }}</td>
                                    <td>
                                        @php
                                            $total = \App\Models\Detailbilling::where('billing_id', $item->id)->sum('total');
                                            $hpp = \App\Models\Detailbilling::where('billing_id', $item->id)->sum('hpp');
                                        @endphp
                                        {{ Currency_IDR($total - $hpp) }}
                                    </td>
                                    <td>{{ Currency_IDR($item->nominal) }}</td>
                                    <td>{{ Currency_IDR($item->bayar) }}</td>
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
    @else
        <div class="content content-full" wire:poll>
            <div class="block block-rounded block-fx-shadow">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Transaksi </h3>
                </div>
                <div class="block-content">
                    @include('livewire.superadmin.components.show-search')
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">ID Struk</td>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Tanggal</td>

                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Nama</td>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Keuntungan</td>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Total Tagihan</td>
                                <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Yang Dibayarkan</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($billing as $item)
                                @php
                                    $label = $item->label;
                                @endphp
                                <tr>
                                    <td>
                                        <a
                                            href="/superadmin/customer-a/{{ $member_id }}/{{ $type }}/{{ $item->id }}/log-a">{{ $item->catatan }}</a>
                                    </td>
                                    <td>{{ $item->tanggal }}</td>
                                    <td>{{ $item->nama_pembeli }}</td>
                                    <td>
                                        @php
                                            $total = \App\Models\Detailbilling::where('billing_id', $item->id)->sum('total');
                                            $hpp = \App\Models\Detailbilling::where('billing_id', $item->id)->sum('hpp');
                                        @endphp
                                        {{ Currency_IDR($total - $hpp) }}
                                    </td>
                                    <td>{{ Currency_IDR($item->nominal) }}</td>
                                    <td>{{ Currency_IDR($item->bayar) }}</td>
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
    @endif
    @push('scripts')
        <script type="text/javascript">
            ClassicEditor
                .create(document.querySelector('#editor'))
                .then(editor => {
                    document.querySelector('#submit').addEventListener('click', () => {
                        let note = $('#editor').data('note');
                        eval(note).set('deskripsi', editor.getData());
                    });
                })
                .catch(error => {});

            $('.profile').initial();
        </script>
    @endpush
</div>
