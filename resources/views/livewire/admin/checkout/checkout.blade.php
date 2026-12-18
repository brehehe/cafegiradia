<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Checkout</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    {{-- <div class="my-2 btn-group">
                        <a href="/admin/laporan/{{ $tahun }}/{{ $bulan }}"
                            class="btn rounded-pill btn-hero btn-dark"><i class="fa-solid fa-arrow-left me-2"></i>
                            Kembali</a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <!-- Elements -->
        <div class="row">
            <div class="col-lg-6">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Elements</h3>
                    </div>
                    <div class="block-content">
                        <form action="be_forms_elements.html" method="POST" enctype="multipart/form-data"
                            onsubmit="return false;">
                            <!-- Basic Elements -->
                            <h2 class="content-heading pt-0">Basic</h2>
                            <div class="row push">
                                <div class="col-lg-4">
                                    <p class="text-muted">
                                        Enable Tax
                                    </p>
                                </div>
                                <div class="col-lg-8 col-xl-7">
                                    <div class="mb-4">
                                        <label class="form-check-label" for="example-switch-inline1">Off</label>
                                        <div class="form-check form-switch form-check-inline">
                                            <input class="form-check-input" type="checkbox" value=""
                                                id="example-switch-inline1" wire:model="aktif">
                                            <label class="form-check-label" for="example-switch-inline1">On</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if ($aktif == 1)
                                <div class="row push">
                                    <div class="col-lg-4">
                                        <p class="text-muted">
                                            Masukan Tax
                                        </p>
                                    </div>
                                    <div class="col-lg-8 col-xl-7">
                                        <div class="mb-4">
                                            <label class="form-label" for="example-text-input">Masukan
                                                Jumlah</label>
                                            <input type="number" wire:model="jumlah"
                                                class="form-control @error('jumlah') is-invalid @enderror"
                                                id="example-text-input" name="example-text-input"
                                                placeholder="Masukan Jumlah Tax">
                                        </div>
                                        @error('jumlah')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @endif
                            <div class="row push">
                                <div class="col-lg-4">
                                    <p class="text-muted">
                                        Masukan Note
                                    </p>
                                </div>
                                <div class="col-lg-8 col-xl-7">
                                    <div class="mb-4">
                                        <label class="form-label" for="example-text-input">Masukan
                                            Note</label>
                                        <textarea wire:model="note" class="form-control" placeholder="Masukan Note" cols="30" rows="10"></textarea>
                                    </div>
                                    @error('note')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row push">
                                <label class="col-lg-4 col-form-label">Upload Foto <span
                                        class="text-secondary fs-sm d-block">Ukuran 132X 30px</span></label>
                                <div class="col-lg-8">
                                    <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                        x-on:livewire-upload-finish="isUploading = false"
                                        x-on:livewire-upload-error="isUploading = false"
                                        x-on:livewire-upload-progress="progress = $event.detail.progress">
                                        <input wire:model="foto" type="file"
                                            class="form-control @error('foto') is-invalid @enderror">
                                        <div x-show="isUploading">
                                            <progress max="100" x-bind:value="progress"></progress>
                                        </div>
                                    </div>
                                    @error('foto')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row push">
                                <div class="col-lg-4">
                                    <p class="text-muted">
                                        Voucher Hotspot
                                    </p>
                                </div>
                                <div class="col-lg-8 col-xl-7">
                                    <div class="mb-4">
                                        <label class="form-check-label" for="example-switch-inline1">Off</label>
                                        <div class="form-check form-switch form-check-inline">
                                            <input class="form-check-input" type="checkbox" value=""
                                                id="example-switch-inline1" wire:model="cek">
                                            <label class="form-check-label" for="example-switch-inline1">On</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END Grid Sizes -->
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Elements</h3>
                    </div>
                    <div class="block-content">
                        <header>
                            <div class="row align-items-center">
                                <div class="col-sm-7 text-center text-sm-start mb-3 mb-sm-0">
                                    @if (empty($tax->foto))
                                        <img id="logo" src="{{ asset('assets/main/img/giradia/aaa.png') }}"
                                            style="width: 132px; height: 30px;" title="Koice" alt="Koice">
                                    @elseif (!empty($tax->foto))
                                        <img id="logo" src="{{ asset('storage/' . $tax->foto) }}"
                                            style="width: 132px; height: 30px;" title="Koice" alt="Koice">
                                    @endif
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
                                    Nama Pembeli : {{ auth()->user()->name }}<br>
                                    Email : {{ auth()->user()->email }}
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
                                                    <td colspan="3" class="text-end"><strong>Sub Total:</strong>
                                                    </td>
                                                    <td class="text-end">Rp. 20.000</td>
                                                    </td>
                                                </tr>
                                                @if ($tax->aktif ?? '' == '1')
                                                    <tr>
                                                        <td colspan="3" class="text-end"><strong>Tax:</strong>
                                                        </td>
                                                        <td class="text-end">
                                                            {{ Currency_IDR('20000' * ($tax->jumlah / 100)) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" class="text-end border-bottom-0">
                                                            <strong>Total:</strong>
                                                        </td>
                                                        <td class="text-end border-bottom-0">
                                                            {{ Currency_IDR('20000' * ($tax->jumlah / 100) + '20000') }}
                                                        </td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td colspan="3" class="text-end border-bottom-0">
                                                            <strong>Total:</strong>
                                                        </td>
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
                            <p class="text-1"><strong>NOTE :</strong> {{ $note ?? '' }}</p>
                        </footer>
                        @if ($cek == '1')
                            <footer class="mt-4 mb-4">
                                <p class="text-1"><strong>Hotspot Voucher</strong><br> <strong>Username &
                                        Password Untuk Login Hotspot Giradia</strong></p>
                                <strong>Username :</strong> S38GNW <br>
                                <strong>Password :</strong> S38GNW
                            </footer>
                        @elseif($cek == '0')
                            <footer class="text-center mt-4 mb-4">
                                <p class="text-1"><strong>Hotspot Voucher</strong><br> <strong>Voucher Hotspot
                                        Telah Habis Harap Datang Ke kasir untuk meminta Username & Password</strong></p>
                            </footer>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- END Elements -->
    </div>
</div>
