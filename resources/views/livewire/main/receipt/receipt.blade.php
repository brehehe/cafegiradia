<div>
    <header>
        <div class="row align-items-center">
            <div class="mb-3 text-center col-sm-7 text-sm-start mb-sm-0">
                @if (!empty($tax->foto))
                    <img id="logo" src="{{ asset('storage/' . $tax->foto) }}" style="width: 132px; height: 30px;"
                        title="Koice" alt="Koice">
                @elseif (empty($tax->foto))
                    <img id="logo" src="{{ asset('assets/images/aaa.png') }}" style="width: 132px; height: 30px;"
                        title="Koice" alt="Koice">
                @endif
            </div>
            <div class="text-center col-sm-5 text-sm-end">
                <h4 class="mb-0 text-7">Invoice</h4>
            </div>
        </div>
        <hr>
    </header>
    <!-- Main Content -->
    <main>
        <div class="row">
            <div class="col-sm-6"><strong>Date:</strong> {{ $billing->tanggal }}</div>
            <div class="col-sm-6 text-sm-end"> <strong>Invoice No:</strong> {{ $billing->catatan }}</div>

        </div>
        <hr>
        <div class="row">
            <div class="col-sm-6 order-sm-0"> <strong>Invoiced To:</strong><br>
                <?php
                $customer = App\Models\Customer::where('akun_id', $type)
                    ->where('id', $billing->customer_id)
                    ->first();
                ?>
                @if ($customer)
                    Nama Pembeli : {{ $customer->nama_pembeli }} <br>
                    Email : {{ $customer->email }} <br>
                    Nomor Hp : {{ $customer->no_hp }}
                @else
                    Nama Pembeli : {{ $billing->nama_pembeli }} <br>
                    Email : {{ $billing->email }} <br>
                    Nomor Hp : {{ $billing->no_hp }}
                @endif
                @if ($billing->kode)
                    <br>
                    Klaim Voucher : <b>{{ $billing->kode }}</b>
                @endif
            </div>
        </div>
        <br>

        <div class="card">
            <div class="p-0 card-body">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="card-header">
                            <tr>
                                <td class="col-4"><strong>Menu</strong></td>
                                <td class="text-center col-2"><strong>Price</strong></td>
                                <td class="text-center col-1"><strong>QTY</strong></td>
                                <td class="col-2 text-end"><strong>Total Price</strong></td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detail->where('billing_id', $billing->id) as $item)
                                <tr>
                                    <td class="col-4 text-1">
                                        @if ($item->menu->opsi_variant == 0)
                                            {{ $item->menu->nama_menu }}
                                        @else
                                            @if ($item->menu->opsi_variant == $item->submenu->opsi_variant)
                                                {{ $item->menu->nama_menu }} -
                                                {{ $item->submenu->nama_varian }}
                                            @endif
                                        @endif
                                        @if (!empty(json_decode($item->selectTopping)))
                                            <br>
                                            <span class="text-secondary" style="font-size: 12.5px">
                                                Topping :
                                            </span>
                                            @foreach (json_decode($item->selectTopping) as $result)
                                                @foreach ($detailtopping->where('id', $result) as $data)
                                                    <br>
                                                    <span class="text-secondary" style="font-size: 12.5px">
                                                        {{ $data->isi_topping }} -
                                                        {{ Currency_IDR($data->harga_topping) }}
                                                    </span>
                                                @endforeach
                                            @endforeach
                                        @endif
                                        @if ($item->catatan)
                                            <br>
                                            <span class="text-secondary" style="font-size: 12.5px">
                                                Catatan :
                                            </span>
                                            <br>
                                            <span class="text-secondary" style="font-size: 12.5px">
                                                {{ $item->catatan }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center col-2">{{ Currency_IDR($item->total / $item->jumlah) }}
                                    </td>
                                    <td class="text-center col-1">{{ $item->jumlah }}</td>
                                    <td class="col-2 text-end">{{ Currency_IDR($item->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="card-footer">
                            @php
                                $total = App\Models\DetailBilling::where('billing_id', $billing->id)->sum('total');
                            @endphp
                            <tr>
                                <td colspan="3" class="text-end"><strong>Sub Total:</strong></td>
                                <td class="text-end">
                                    {{ Currency_IDR($total) }}
                                </td>
                            </tr>
                            @if ($billing->aktif == '1')
                                @if ($billing->tipe)
                                    @if ($billing->tipe == 1)
                                        <tr>
                                            <td colspan="3" class="text-end border-bottom-0"><strong>Diskon:</strong>
                                            </td>
                                            <td class="text-end border-bottom-0">
                                                {{ $billing->discount }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                            <td class="text-end">
                                                {{ $billing->tax }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end border-bottom-0"><strong>Total:</strong>
                                            </td>
                                            <td class="text-end border-bottom-0">
                                                @php
                                                    $sum1 = $total - ($billing->discount / 100) * $total;
                                                @endphp
                                                {{ Currency_IDR($billing->penghasilan) }}
                                            </td>
                                        </tr>
                                    @elseif ($billing->tipe == 2)
                                        <tr>
                                            <td colspan="3" class="text-end border-bottom-0"><strong>Diskon:</strong>
                                            </td>
                                            <td class="text-end border-bottom-0">
                                                {{ Currency_IDR($billing->discount) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                            <td class="text-end">
                                                {{ $billing->tax }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end border-bottom-0"><strong>Total:</strong>
                                            </td>
                                            <td class="text-end border-bottom-0">
                                                @php
                                                    $sum1 = $total - $billing->discount;
                                                @endphp
                                                {{ Currency_IDR($billing->penghasilan) }}
                                        </tr>
                                    @endif
                                @else
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                        <td class="text-end">
                                            {{ $billing->tax }}%
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end border-bottom-0"><strong>Tax:</strong></td>
                                        <td class="text-end border-bottom-0">
                                            {{ Currency_IDR($billing->penghasilan) }}
                                        </td>
                                    </tr>
                                @endif
                            @elseif ($billing->aktif == '0')
                                @if ($billing->tipe)
                                    @if ($billing->tipe == 1)
                                        <tr>
                                            <td colspan="3" class="text-end border-bottom-0"><strong>Diskon:</strong>
                                            </td>
                                            <td class="text-end border-bottom-0">
                                                {{ $billing->discount }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end border-bottom-0"><strong>Total:</strong>
                                            </td>
                                            <td class="text-end border-bottom-0">
                                                {{ Currency_IDR($billing->penghasilan) }}
                                            </td>
                                        </tr>
                                    @elseif ($billing->tipe == 2)
                                        <tr>
                                            <td colspan="3" class="text-end border-bottom-0"><strong>Diskon:</strong>
                                            </td>
                                            <td class="text-end border-bottom-0">
                                                {{ Currency_IDR($billing->discount) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end border-bottom-0"><strong>Total:</strong>
                                            </td>
                                            <td class="text-end border-bottom-0">
                                                {{ Currency_IDR($billing->penghasilan) }}
                                            </td>
                                        </tr>
                                    @endif
                                @else
                                    <tr>
                                        <td colspan="3" class="text-end border-bottom-0"><strong>Total:</strong></td>
                                        <td class="text-end border-bottom-0">
                                            {{ Currency_IDR($billing->penghasilan) }}
                                        </td>
                                    </tr>
                                @endif
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <footer class="mt-4 text-center">
        <p class="text-1"><strong>NOTE :</strong> {{ $tax->note }}</p>
    </footer>
    @if (!empty($billing->voucher_id))
        <footer class="mt-4 mb-4">
            <p class="text-1"><strong>Hotspot Voucher</strong><br> <strong>Username &
                    Password Untuk Login Hotspot Giradia</strong></p>
            <strong>Username :</strong> {{ $billing->voucher->login }} <br>
            <strong>Password :</strong> {{ $billing->voucher->password }}
        </footer>
    @elseif(empty($billing->voucher_id))
        <footer class="mt-4 mb-4 text-center">
            <p class="text-1"><strong>Hotspot Voucher</strong><br> <strong>Voucher Hotspot Telah Habis Harap
                    Datang Ke kasir untuk meminta Username & Password</strong></p>
        </footer>
    @endif
    <footer class="text-center">
        <div class="btn-group btn-group-sm d-print-none"> <a href="javascript:void(0)" wire:click="back"
                class="border shadow-none btn btn-light text-black-50"><i class="fa fa-home"></i> Back</a></div>
    </footer>
</div>
