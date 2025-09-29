<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;

class ChangePassword extends Component
{
    public $current_password;
    public $password;
    public $password_confirmation;

    protected function rules()
    {
        return [
            // 'current_password' memanfaatkan validation rule built-in Laravel
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ];
    }

    protected $messages = [
        'current_password.required' => 'Password saat ini harus diisi.',
        'current_password.current_password' => 'Password saat ini salah.',
        'password.required' => 'Password baru harus diisi.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ];

    public function updatePassword()
    {
        // validasi
        $this->validate();

        $user = auth()->user();

        // simpan password baru (hash)
        $user->password = Hash::make($this->password);
        $user->save();

        // regenerasi session untuk mencegah session fixation
        session()->regenerate();

        // (Opsional) logout semua sesi lain — hanya jika pakai session driver 'database'
        if (config('session.driver') === 'database') {
            $currentSessionId = Session::getId();
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '<>', $currentSessionId)
                ->delete();
        }

        // reset field form & flash message
        $this->reset(['current_password', 'password', 'password_confirmation']);
        session()->flash('success', 'Password berhasil diperbarui.');

        redirect()->route('profil.index');
    }

    #[Layout('layouts.userspage')]
    public function render()
    {
        return view('livewire.auth.change-password');
    }
}
