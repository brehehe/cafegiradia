<div>
    @include('livewire.superadmin.contact.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Contact Us</div>
                    <div class="fw-medium text-muted">Giradia Cafe</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        {{-- @if ($type == 'data')
                            <a href="/superadmin/contact/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @else
                            <a href="/superadmin/contact/data" class="btn rounded-pill btn-hero btn-dark"><i
                                    class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        @endif --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Contact Us</h3>
            </div>
            <div class="block-content">
                @include('livewire.superadmin.components.show-search')
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr>
                            <th class="text-center">
                                #
                            </th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contact as $result)
                            <tr>
                                <td class="text-center font-size-sm">
                                    <strong>{{ $contact->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->name }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->email }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->subject }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <button type="button" class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                        data-bs-toggle="modal" data-bs-target="#view"
                                        wire:click="view({{ $result->id }})"><i class="fa fa-eye"></i>
                                    </button>
                                    <button
                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                        wire:click="delete({{ $result->id }})"
                                        class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip"
                                        title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                <div class="row">
                    <div class="col-6 d-flex align-item-center">
                        Showing {{ $contact->firstItem() }} to {{ $contact->lastItem() }} out of
                        {{ $contact->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $contact->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
