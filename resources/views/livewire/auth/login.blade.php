<div>
    {{-- Main Container --}}
    <!----------------------- Main Container -------------------------->
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <!----------------------- Login Container -------------------------->
        <div class="p-3 bg-white border shadow row rounded-5 box-area">
            <!--------------------------- Left Box ----------------------------->
            <div class="col-md-6 rounded-4 d-flex justify-content-center align-items-center flex-column left-box"
                style="background: #103cbe;">
                <div class="mb-3 featured-image">
                    <img class="" src="{{ asset('img/stdk-logo-2.png') }}" class="img-fluid" style="width: 250px;">
                </div>
                <p class="text-white" style="font-family: 'Courier New', Courier, monospace; font-weight: 600;">
                    STT Dharma Kahuripan</p>
                <small class="text-center text-white text-wrap d-md-block"
                    style="width: 17rem;font-family: 'Courier New', Courier, monospace;">Signin untuk mengakses
                    informasi
                    penting !</small>
            </div>
            <!-------------------- ------ Right Box ---------------------------->
            <div class="col-md-6 right-box">
                <div class="row align-items-center">
                    <form wire:submit="login">
                        <div class="mb-4 header-text">
                            <h2>Om Swastyastu</h2>
                            <p>Selamat datang kawan🙏</p>
                        </div>
                        {{-- email --}}
                        <div class="mb-3 ">
                            <input type="text" class="form-control form-control-lg bg-light fs-6"
                                placeholder="Email address" wire:model="email">
                            @error('email')
                                <small class="mt-1 d-block text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        {{-- password --}}
                        <div class="mb-1 input-group">
                            <input type="password" class="form-control form-control-lg bg-light fs-6"
                                placeholder="Password" wire:model="password">
                            @error('password')
                                <small class="mt-1 d-block text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-5 input-group d-flex justify-content-between">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="formCheck" wire:model="remember">
                                <label for="formCheck" class="form-check-label text-secondary"><small>Remember
                                        Me</small></label>
                            </div>
                            <div class="forgot">
                                <small><a href="{{ route('password.request') }}">Forgot Password?</a></small>
                            </div>
                        </div>
                        <div class="input-group">
                            <button type="submit" class="btn btn-lg btn-primary w-100 fs-6">Sign In</button>
                        </div>
                        <div class="my-2 text-center">
                            <p class="m-0">Atau</p>
                        </div>
                        <div class="mb-3 input-group">
                            <a href="{{ route('auth.google.redirect') }}" class="btn btn-lg btn-light w-100 fs-6">
                                <img src="{{ asset('img/google.png') }}" style="width: 20px" class="me-2" />
                                <small>Sign In Google</small>
                            </a>
                        </div>
                        <div class="row">
                            <small>Tidak punya akun? <a class="text-decoration-none" href="{{ route('register') }}">Sign
                                    Up</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
