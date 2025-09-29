<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;

class ForgotPassword extends Component
{

    public $email = '';

    protected $rules = [
        'email' => 'required|email',
    ];

    public function send()
    {
        $this->validate();

        // Mengirim link reset; jangan pakai exists:users,email jika ingin menghindari user enumeration
        $status = Password::sendResetLink(['email' => $this->email]);

        // if ($status === Password::RESET_LINK_SENT) {
        //     session()->flash('status', __($status));
        //     $this->email = '';
        // } else {
        // Jangan tampilkan error detail, kasih pesan umum saja
        //     $this->addError('email', __($status));
        // }

        if ($status === Password::RESET_LINK_SENT) {
            session()->flash('status', __('Kami sudah mengirimkan link reset password ke email anda.'));
            $this->email = '';
        } else {
            $this->addError('email', __('Kami tidak menemukan email :email.', ['email' => $this->email]));
        }
    }

    #[Layout('layouts.guest')]
    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
