<div>
    @if($registered == '1') <script>setTimeout(function () { window.location.href='/admin'; }, 1500);</script> @endif
    <div class="bg-image" style="background-image: url(https://1.bp.blogspot.com/-Sna9WirM2is/XJqrXk78cEI/AAAAAAAABB0/yJWcAeTM14QAijxFrcfSYtRPROJubVlHwCKgBGAs/w0/lunar-eclipse-night-sky-full-moon-scenery-uhdpaper.com-4K-184.jpg);">
        <div class="row g-0 justify-content-center" style="background: rgba( 255, 255, 255, 0 );box-shadow: 0 8px 32px 0 rgba( 31, 38, 135, 0.37 );backdrop-filter: blur( 20px );-webkit-backdrop-filter: blur( 20px );">
            <div class="hero-static col-sm-8 col-md-6 col-xl-4 d-flex align-items-center p-2 px-sm-0">
                <div class="block block-transparent block-rounded w-100 mb-0 overflow-hidden">
                    <div class="block-content block-content-full px-lg-5 px-xl-6 py-4 py-md-5 py-lg-6 bg-body-extra-light">
                        <div class="mb-2 text-center">
                            <a class="link-fx fw-bold fs-1" href="/register">
                                <span class="text-dark">Admin</span><span class="text-primary">Panel</span>
                            </a>
                            <p class="fs-sm text-muted">Silahkan Daftar Terlebih Dahulu</p>
                        </div>
                        <form wire:submit.prevent="register">
                            <div class="mb-4">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text">
                                        <i class="fa fa-user"></i>
                                    </span>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name" placeholder="Nama">
                                </div>
                                @error('name') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-4">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text">
                                        <i class="fa fa-envelope"></i>
                                    </span>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror" wire:model.defer="email" placeholder="E-Mail">
                                </div>
                                @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-4">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text">
                                        <i class="fa fa-asterisk"></i>
                                    </span> 
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" wire:model.defer="password" placeholder="Password">
                                    <button type="button" class="btn btn-alt-warning" onclick="showPassword()">
                                        <i id="changeicon" class="fa fa-eye-slash"></i>
                                    </button>
                                </div>
                                @error('password') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-4">
                                <button type="submit" class="btn btn-hero btn-primary w-100">
                                    <i class="fa fa-fw fa-sign-in-alt opacity-50 me-1"></i> Daftar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
