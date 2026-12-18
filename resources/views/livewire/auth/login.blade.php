<div>
    <div class="bg-image" style="background-image: url('assets/images/website.png');">
        <div class="row g-0 justify-content-center" style="background: rgba( 255, 255, 255, 0 );box-shadow: 0 8px 32px 0 rgba( 31, 38, 135, 0.37 );backdrop-filter: blur( 20px );-webkit-backdrop-filter: blur( 20px );">
            <div class="p-2 hero-static col-sm-8 col-md-6 col-xl-4 d-flex align-items-center px-sm-0">
                <div class="block mb-0 overflow-hidden block-transparent block-rounded w-100">
                    <div class="py-4 block-content block-content-full px-lg-5 px-xl-6 py-md-5 py-lg-6 bg-body-extra-light">
                        <div class="mb-2 text-center">
                            <a class="link-fx fw-bold fs-1" href="/login">
                                <span class="text-dark">Admin</span><span class="text-primary">Panel</span>
                            </a>
                            <p class="fs-sm text-muted">Silahkan Login Terlebih Dahulu</p>
                        </div>
                        <form wire:submit.prevent="login">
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
                            <div class="mb-4 text-center d-sm-flex justify-content-sm-between align-items-sm-center text-sm-start">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="login-remember-me" wire:model.defer="remember" value="true">
                                    <label class="form-check-label" for="login-remember-me">Ingat Saya</label>
                                </div>
                                {{--<div class="py-1 fw-semibold fs-sm">
                                    <a href="javascript:void(0)">Forgot Password?</a>
                                </div>--}}
                            </div>
                            <div class="mb-4">
                                <button type="submit" class="btn btn-hero btn-primary w-100">
                                    <i class="opacity-50 fa fa-fw fa-sign-in-alt me-1"></i> Masuk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
