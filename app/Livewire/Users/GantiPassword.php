<?php

namespace App\Livewire\Users;

use Livewire\Attributes\Layout;
use Livewire\Component;

class GantiPassword extends Component
{
    #[Layout('layouts.userspage')]
    public function render()
    {
        return view('livewire.users.ganti-password');
    }
}
