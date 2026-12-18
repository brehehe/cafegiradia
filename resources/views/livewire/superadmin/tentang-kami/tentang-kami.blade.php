<div>
    @section('style')
        <style>
            #autoresizing {
                display: block;
                overflow: hidden;
                resize: none;
            }

        </style>
    @endsection
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">About Us</div>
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
        <div class="row">
            <div class="col-12">
                <div class="block block-rounded block-fx-shadow">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Form About Us</h3>
                    </div>
                    <div class="block-content block-content-full">
                        <form wire:submit.prevent="submit">
                            <div class="mb-3 row">
                                <div class="col-sm-12">
                                    <div wire:ignore>
                                        <textarea id="editor" data-note="@this" wire:model.defer="deskripsi">{{ $deskripsi }}</textarea>
                                    </div>
                                    @error('deskripsi')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <button class="btn btn-primary w-100" type="submit" id="submit"><i class="fa-solid fa-check me-2"></i> Submit</button>
                        </form>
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

    </script>
    @endpush
</div>
