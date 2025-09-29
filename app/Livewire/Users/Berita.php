<?php

namespace App\Livewire\Users;

use App\Models\News;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Berita extends Component
{
    #[Layout('layouts.userspage')]

    public function render()
    {
        $news = News::where('status', 'show')
            ->latest()
            ->get();
        return view('livewire.users.berita', compact('news'));
    }
}
