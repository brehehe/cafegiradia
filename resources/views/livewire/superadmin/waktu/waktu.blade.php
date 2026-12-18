<div>
    {{-- The whole world belongs to you. --}}
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Jam Operasional</div>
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
    <div class="content">
        <!-- Elements -->
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Jam Operasional</h3>
            </div>
            <div class="block-content">
                <form action="be_forms_elements.html" method="POST" enctype="multipart/form-data"
                    onsubmit="return false;">
                    <!-- Basic Elements -->
                    <div class="mb-5 row push">
                        <div class="col-lg-4">
                            <p class="text-muted">
                                Senin
                            <div class="mb-4">
                                <label class="form-check-label" for="example-switch-inline1">Tutup</label>
                                <div class="form-check form-switch form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="" id="example-switch-inline1"
                                        wire:model="senin">
                                    <label class="form-check-label" for="example-switch-inline1">Buka</label>
                                </div>
                            </div>
                            </p>
                        </div>
                        @if ($senin == 1)
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Buka</label>
                                <input type="time" wire:model="buka_senin" class="form-control" id="">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Tutup</label>
                                <input type="time" wire:model="tutup_senin" class="form-control" id="">
                            </div>
                        @endif
                    </div>
                    <div class="mb-5 row push">
                        <div class="col-lg-4">
                            <p class="text-muted">
                                Selasa
                            <div class="mb-4">
                                <label class="form-check-label" for="example-switch-inline1">Tutup</label>
                                <div class="form-check form-switch form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="" id="example-switch-inline1"
                                        wire:model="selasa">
                                    <label class="form-check-label" for="example-switch-inline1">Buka</label>
                                </div>
                            </div>
                            </p>
                        </div>
                        @if ($selasa == 1)
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Buka</label>
                                <input type="time" wire:model="buka_selasa" class="form-control" id="">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Tutup</label>
                                <input type="time" wire:model="tutup_selasa" class="form-control" id="">
                            </div>
                        @endif
                    </div>
                    <div class="mb-5 row push">
                        <div class="col-lg-4">
                            <p class="text-muted">
                                Rabu
                            <div class="mb-4">
                                <label class="form-check-label" for="example-switch-inline1">Tutup</label>
                                <div class="form-check form-switch form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="" id="example-switch-inline1"
                                        wire:model="rabu">
                                    <label class="form-check-label" for="example-switch-inline1">Buka</label>
                                </div>
                            </div>
                            </p>
                        </div>
                        @if ($rabu == 1)
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Buka</label>
                                <input type="time" wire:model="buka_rabu" class="form-control" id="">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Tutup</label>
                                <input type="time" wire:model="tutup_rabu" class="form-control" id="">
                            </div>
                        @endif
                    </div>
                    <div class="mb-5 row push">
                        <div class="col-lg-4">
                            <p class="text-muted">
                                Kamis
                            <div class="mb-4">
                                <label class="form-check-label" for="example-switch-inline1">Tutup</label>
                                <div class="form-check form-switch form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="" id="example-switch-inline1"
                                        wire:model="kamis">
                                    <label class="form-check-label" for="example-switch-inline1">Buka</label>
                                </div>
                            </div>
                            </p>
                        </div>
                        @if ($kamis == 1)
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Buka</label>
                                <input type="time" wire:model="buka_kamis" class="form-control" id="">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Tutup</label>
                                <input type="time" wire:model="tutup_kamis" class="form-control" id="">
                            </div>
                        @endif
                    </div>
                    <div class="mb-5 row push">
                        <div class="col-lg-4">
                            <p class="text-muted">
                                Jum'at
                            <div class="mb-4">
                                <label class="form-check-label" for="example-switch-inline1">Tutup</label>
                                <div class="form-check form-switch form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="" id="example-switch-inline1"
                                        wire:model="jumat">
                                    <label class="form-check-label" for="example-switch-inline1">Buka</label>
                                </div>
                            </div>
                            </p>
                        </div>
                        @if ($jumat == 1)
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Buka</label>
                                <input type="time" wire:model="buka_jumat" class="form-control" id="">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Tutup</label>
                                <input type="time" wire:model="tutup_jumat" class="form-control" id="">
                            </div>
                        @endif
                    </div>
                    <div class="mb-5 row push">
                        <div class="col-lg-4">
                            <p class="text-muted">
                                Sabtu
                            <div class="mb-4">
                                <label class="form-check-label" for="example-switch-inline1">Tutup</label>
                                <div class="form-check form-switch form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="" id="example-switch-inline1"
                                        wire:model="sabtu">
                                    <label class="form-check-label" for="example-switch-inline1">Buka</label>
                                </div>
                            </div>
                            </p>
                        </div>
                        @if ($sabtu == 1)
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Buka</label>
                                <input type="time" wire:model="buka_sabtu" class="form-control" id="">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Tutup</label>
                                <input type="time" wire:model="tutup_sabtu" class="form-control" id="">
                            </div>
                        @endif
                    </div>
                    <div class="mb-5 row push">
                        <div class="col-lg-4">
                            <p class="text-muted">
                                Minggu
                            <div class="mb-4">
                                <label class="form-check-label" for="example-switch-inline1">Tutup</label>
                                <div class="form-check form-switch form-check-inline">
                                    <input class="form-check-input" type="checkbox" value=""
                                        id="example-switch-inline1" wire:model="minggu">
                                    <label class="form-check-label" for="example-switch-inline1">Buka</label>
                                </div>
                            </div>
                            </p>
                        </div>
                        @if ($minggu == 1)
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Buka</label>
                                <input type="time" wire:model="buka_minggu" class="form-control" id="">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label" for="example-flatpickr-time-standalone-24">Jam
                                    Tutup</label>
                                <input type="time" wire:model="tutup_minggu" class="form-control" id="">
                            </div>
                        @endif
                    </div>
                    <!-- END Grid Sizes -->
                </form>
            </div>
        </div>
    </div>
</div>
