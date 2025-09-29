<?php

namespace App\Livewire\Users;

use App\Models\Activities;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Kegiatan extends Component
{
    #[Layout('layouts.userspage')]
    public function render()
    {
        $activities = Activities::where('status', 'belum selesai')
            ->latest()
            ->get();

        return view('livewire.users.kegiatan', compact('activities'));
    }
}
