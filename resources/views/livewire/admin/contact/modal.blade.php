<div>
    <div wire:ignore.self class="modal fade" id="view" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Kontak Kami</h5>
                    <button type="button" wire:click="close" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Nama  : {{ $pesan->name ?? '' }} <br>
                    Email : {{ $pesan->email ?? '' }} <br>
                    Subject : {{ $pesan->subject ?? '' }} <br>
                    Pesan : {{ $pesan->message ?? '' }} <br>
                </div>
            </div>
        </div>
    </div>
</div>
