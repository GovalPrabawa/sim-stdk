{{-- <div style="background-color: #eff0f3; font-family: Poppins, sans-serif;">
    <div class="container d-flex justify-content-center flex-column align-items-center min-vh-100">
        <div class="p-4 col-md-6 col-12 card">
            <div>
                <h2 class="text-center fw-semibold">Reset Password</h2>
            </div>

            <div>
                <form wire:submit.prevent="resetPassword" class="col-md-12">
                    <input type="hidden" wire:model="token" />
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control type="email" wire:model="email" readonly />
                        @error('email')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input class="form-control" type="password" wire:model.defer="password" class="" />
                        @error('password')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" wire:model.defer="password_confirmation" class="form-control" />
                    </div>

                    <div class="text-end">

                        <button type="submit" class="btn btn-success">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> --}}


<div style="background-color: #eff0f3; font-family: Poppins, sans-serif;">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="p-4 shadow card col-md-6 col-lg-5 col-12">

            <!-- Judul -->
            <h2 class="mb-4 text-center fw-semibold">Reset Password</h2>

            <!-- Form -->
            <form wire:submit.prevent="resetPassword" class="col-12">
                <input type="hidden" wire:model="token" />

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" wire:model="email" readonly class="form-control bg-light" />
                    @error('email')
                        <div class="mt-1 text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password Baru -->
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="password" wire:model.defer="password" class="form-control" />
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="bi bi-eye" id="iconPassword"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="mt-1 text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <input type="password" id="password_confirmation" wire:model.defer="password_confirmation"
                            class="form-control" />
                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                            <i class="bi bi-eye" id="iconConfirmPassword"></i>
                        </button>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script Show/Hide Password -->
<script>
    // Password
    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");
    const iconPassword = document.getElementById("iconPassword");

    togglePassword.addEventListener("click", () => {
        const type = passwordInput.type === "password" ? "text" : "password";
        passwordInput.type = type;

        iconPassword.classList.toggle("bi-eye");
        iconPassword.classList.toggle("bi-eye-slash");
    });

    // Konfirmasi Password
    const confirmPasswordInput = document.getElementById("password_confirmation");
    const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");
    const iconConfirmPassword = document.getElementById("iconConfirmPassword");

    toggleConfirmPassword.addEventListener("click", () => {
        const type = confirmPasswordInput.type === "password" ? "text" : "password";
        confirmPasswordInput.type = type;

        iconConfirmPassword.classList.toggle("bi-eye");
        iconConfirmPassword.classList.toggle("bi-eye-slash");
    });
</script>
