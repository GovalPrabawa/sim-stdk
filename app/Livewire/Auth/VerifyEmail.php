<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Component;

class VerifyEmail extends Component
{
    #[Layout('layouts.guest')]
    public function render()
    {
        return view('livewire.auth.verify-email');
    }
}
