<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
    <header>
        <div class="row align-items-center">
            <div class="col-sm-7 text-center text-sm-start mb-3 mb-sm-0">
                <img id="logo" src="{{ asset('assets/main/img/giradia/aaa.png') }}"
                    style="width: 132px; height: 30px;" title="Koice" alt="Koice">
            </div>
            <div class="col-sm-5 text-center text-sm-end">
                <h4 class="text-7 mb-0">Invoice</h4>
            </div>
        </div>
        <hr>
    </header>

    <!-- Main Content -->
    <main>
        <div class="row">
            <div class="col-sm-6"><strong>Date:</strong> Rabu, 12 Januari 2022</div>
            <div class="col-sm-6 text-sm-end"> <strong>Invoice No:</strong> 49312012022</div>

        </div>
        <hr>
        <div class="row">
            <div class="col-sm-6 order-sm-0"> <strong>Invoiced To:</strong><br>
                Nama Pembeli : <br>
                Email :
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="card-header">
                            <tr>
                                <td class="col-4"><strong>Menu</strong></td>
                                <td class="col-2 text-center"><strong>Price</strong></td>
                                <td class="col-1 text-center"><strong>QTY</strong></td>
                                <td class="col-2 text-end"><strong>Total Price</strong></td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="col-4 text-1">Mie Goreng Spesial</td>
                                <td class="col-2 text-center">Rp. 10.000</td>
                                <td class="col-1 text-center">2</td>
                                <td class="col-2 text-end">Rp. 20.000</td>
                            </tr>
                        </tbody>
                        <tfoot class="card-footer">
                            <tr>
                                <td colspan="3" class="text-end"><strong>Sub Total:</strong></td>
                                <td class="text-end">Rp. 20.000</td>
                                </td>
                            </tr>
                            @if ($tax->aktif == '1')
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                    <td class="text-end">{{ Currency_IDR('20000' * ($tax->jumlah / 100)) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end border-bottom-0"><strong>Total:</strong></td>
                                    <td class="text-end border-bottom-0">
                                        Rp. 20.000
                                    </td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <footer class="text-center mt-4 mb-4">
        <p class="text-1"><strong>NOTE :</strong> This is computer generated receipt and does not require
            physical
            signature.</p>
        <div class="btn-group btn-group-sm d-print-none"> <a href="javascript:void(0)"
                class="btn btn-light border text-black-50 shadow-none"><i class="fa fa-home"></i> Back</a> <a
                href="" class="btn btn-light border text-black-50 shadow-none"><i class="fa fa-download"></i>
                Download</a> </div>
    </footer>
</div>
