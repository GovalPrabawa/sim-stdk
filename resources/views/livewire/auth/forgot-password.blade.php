<div style="background-color: #eff0f3; font-family: Poppins, sans-serif;">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="p-4 shadow card col-md-6 col-lg-5 col-12">

            <!-- Judul -->
            <h2 class="mb-4 text-center fw-semibold">Lupa Password</h2>

            <!-- Pesan Status -->
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Form -->
            <form wire:submit.prevent="send">
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" id="email" wire:model.defer="email" placeholder="Masukkan email Anda"
                        class="form-control form-control-lg" required autofocus />
                    @error('email')
                        <div class="mt-1 text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">
                        Kirim Link Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
