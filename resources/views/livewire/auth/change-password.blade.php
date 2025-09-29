<div class="container mt-5" style="max-width: 500px;">
    <div class="border-0 shadow-sm card rounded-3">
        <div class="p-4 card-body">
            <h5 class="mb-4 text-center card-title">Ganti Password</h5>

            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <form wire:submit.prevent="updatePassword" novalidate>
                <div class="mb-3">
                    <label for="current_password" class="form-label">Password Saat Ini</label>
                    <input type="password" id="current_password" wire:model.defer="current_password"
                        class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru</label>
                    <input type="password" id="password" wire:model.defer="password"
                        class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" wire:model.defer="password_confirmation"
                        class="form-control">
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" wire:loading.attr="disabled" class="btn btn-primary">
                        <span wire:loading.remove>Simpan</span>
                        <span wire:loading>Memproses…</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
