<?php

namespace App\Livewire\Users;

use App\Models\News;
use Livewire\Component;
use Livewire\Attributes\Layout;

class BeritaDetail extends Component
{
    public $id;

    #[Layout('layouts.userspage')]
    public function render()
    {
        $item = News::with('user')->findOrFail($this->id);
        return view('livewire.users.berita-detail', compact('item'));
    }
}
