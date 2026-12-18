<div>
    <div class="content">
        <div class="row py-2">
            <div class="col-8">
                <h3 class="mb-1">
                    Dashboard
                </h3>
                <p class="fw-medium mb-0 text-muted">
                    Welcome, {{ \Auth::user()->name }} ! <br>
                    Kode Toko Anda <b>{{ auth()->user()->akun_id }} </b> <br>
                    Silahkan Klik Jika Ingin Masuk Ke Landing Page <a href="/{{ auth()->user()->akun_id }}" target="_blank">Klik</a>
                </p>
            </div>
            <div class="col-4 mt-4 mt-md-0 text-end">
                {{--<a class="btn btn-sm btn-alt-primary" href="javascript:void(0)">
                    <i class="fa fa-cog"></i>
                </a>--}}
            </div>
        </div>
    </div>
</div>
