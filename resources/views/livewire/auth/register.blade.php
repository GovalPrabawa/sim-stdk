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
                    style="width: 17rem;font-family: 'Courier New', Courier, monospace;">Sign up untuk seluruh anggota
                    STT Dharma Kahuripan</small>
            </div>
            <!-------------------- ------ Right Box ---------------------------->
            <div class="col-md-6 right-box">
                <div class="row align-items-center">
                    <form wire:submit="register" enctype="multipart/form-data">
                        <div class="mb-4 header-text">
                            <h2>Om Swastyastu</h2>
                            <p>Selamat datang di sistem informasi STT Dharma Kahuripan🙏</p>
                        </div>
                        {{-- email --}}
                        <div class="mb-3 ">
                            <input type="text" class="form-control form-control-lg bg-light fs-6"
                                placeholder="Nama lengkap" wire:model="nama" required value="{{ old('nama') }}">
                            @error('nama')
                                <small class="mt-1 d-block text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3 ">
                            <input type="text" class="form-control form-control-lg bg-light fs-6" placeholder="Email"
                                wire:model="email" required value="{{ old('email') }}">
                            @error('email')
                                <small class="mt-1 d-block text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        {{-- password --}}
                        <div class="mb-3">
                            <input type="password" class="form-control form-control-lg bg-light fs-6"
                                placeholder="Password" wire:model="password">
                            <div>
                                @error('password')
                                    <small class="mt-1 d-block text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                        {{-- Confirm password --}}
                        <div class="mb-3">
                            <input type="password" class="form-control form-control-lg bg-light fs-6"
                                placeholder="Confirm password" wire:model="password_confirmation">
                            <div>
                                @error('confirm_password')
                                    <small class="mt-1 d-block text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="input-group">
                            <button type="submit" class="btn btn-lg btn-primary w-100 fs-6">Sign Up</button>
                        </div>
                        <div class="my-2 text-center">
                            <p class="m-0">Atau</p>
                        </div>
                        <div class="mb-3 input-group">
                            <a href="{{ route('auth.google.redirect') }}" class="btn btn-lg btn-light w-100 fs-6">
                                <img src="{{ asset('img/google.png') }}" style="width: 20px"
                                    class="me-2" /><small>Sign Up
                                    Dengan
                                    Google</small>
                            </a>
                        </div>
                        <div class="row">
                            <small>Sudah punya akun? <a class="text-decoration-none" wire:navigate
                                    href="{{ route('login') }}">Sign
                                    In</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
