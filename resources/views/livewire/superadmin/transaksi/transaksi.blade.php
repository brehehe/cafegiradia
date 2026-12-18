<div>
    @include('livewire.superadmin.transaksi.modal')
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
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                            <td class="tb-head" style="border-bottom: 1px solid #d1d2d3">Label</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billing as $item)
                            @php
                                $label = $item->label;
                            @endphp
                            <tr>
                                <td>
                                    <a href="/superadmin/transaksi/{{ $item->id }}/log">{{ $item->catatan }}</a>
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
                                <td>
                                    @if ($item->bayar == 0)
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#view"
                                    wire:click="view({{ $item->id }})">Masukan Nominal</a>
                                    @else
                                        {{ Currency_IDR($item->bayar) }}
                                    @endif
                                </td>
                                <td>
                                    @if ($label == 'kasir')
                                        <a href="javascript:void(0)"
                                            wire:click="konfirmasi({{ $item->id }},'proses')">Konfirmasi Pesanan</a>
                                    @elseif ($label == 'proses')
                                        <a href="javascript:void(0)"
                                            wire:click="konfirmasi({{ $item->id }},'konfirmasi')">
                                            Dibuat</a>
                                    @elseif ($label == 'konfirmasi')
                                        Pesanan Selesai
                                    @endif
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
