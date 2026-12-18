<div>
    <div class="content">
        <div class="py-2 row">
            <div class="col-8">
                <h3 class="mb-1">
                    Dashboard
                </h3>
                <p class="mb-0 fw-medium text-muted">
                    Welcome, {{ \Auth::user()->name }} ! <br>
                    Kode Toko Anda <b>{{ auth()->user()->akun_id }} </b> <br>
                    Silahkan Klik Jika Ingin Masuk Ke Landing Page <a href="/{{ auth()->user()->akun_id }}" target="_blank">Klik</a>
                </p>
            </div>
            <div class="mt-4 col-4 mt-md-0 text-end">
                {{--<a class="btn btn-sm btn-alt-primary" href="javascript:void(0)">
                    <i class="fa fa-cog"></i>
                </a>--}}
            </div>
        </div>
    </div>
</div>
