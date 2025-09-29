<?php

namespace App\Livewire\Users;

use App\Models\Galery;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Galeri extends Component
{
    #[Layout('layouts.userspage')]

    public function render()
    {
        $photos = Galery::where('status', 'show')
            ->latest()
            ->get();
        return view('livewire.users.galeri', compact('photos'));
    }
}
