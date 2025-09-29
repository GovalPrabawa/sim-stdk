<?php


namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class Register extends Component
{
    #[Layout('layouts.guest')]
    public $nama;
    public $email;
    public $umur;
    public $pekerjaan;
    public $alamat;
    public $no_telepon;
    public $jenis_kelamin;
    public $password;
    public $password_confirmation;

    public function register()
    {
        $rules = [
            'nama' => 'required|min:5|max:200|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ];

        $messages = [
            'nama.required' => 'Nama lengkap harus diisi',
            'nama.min' => 'Nama lengkap minimal 5 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];

        $validated = $this->validate($rules, $messages);

        try {
            // Hash password sebelum simpan
            $validated['password'] = Hash::make($validated['password']);

            // Simpan user baru
            $user = User::create($validated);

            // Kirim email verifikasi langsung tanpa event
            $user->sendEmailVerificationNotification();

            // Auto login user
            auth()->login($user);

            session()->flash('success', 'Akun anda berhasil diverifikasi!');
            return redirect()->route('verification.notice');
        } catch (\Throwable $e) {
            Log::error('Register error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'email' => $this->email ?? null,
            ]);

            session()->flash('error', 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.');
            return redirect()->back()->withInput();
        }
    }
    public function render()
    {
        return view('livewire.auth.register');
    }
}
