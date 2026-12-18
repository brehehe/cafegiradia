@if (session()->has('message'))
    <div class="alert alert-{{ Session::get('color') }} d-flex align-items-center" role="alert">
        <div class="flex-00-auto">
            <i class="fa fa-fw fa-check"></i>
        </div>
        <div class="ml-3 flex-fill">
            <p class="mb-0">{{ session('message') }}</p>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            window.setTimeout(function() {
                $(".alert").fadeTo(500, 0).slideUp(500, function() {
                    $(this).remove();
                });
            }, 2000);
        });
    </script>
@endif
