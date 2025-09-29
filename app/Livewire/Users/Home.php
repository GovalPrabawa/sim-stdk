<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use App\Enums\JabatanEnum;
use Livewire\Attributes\Layout;

class Home extends Component
{

    #[Layout('layouts.userspage')]
    public function render()
    {
        // Ambil semua pengurus utama
        $pengurus = User::whereIn('jabatan', [
            JabatanEnum::Ketua->value,
            JabatanEnum::WakilKetua->value,
            JabatanEnum::Sekretaris->value,
            JabatanEnum::Bendahara->value,
        ])->get();

        // Atau kalau mau masing-masing
        $ketua      = User::where('jabatan', JabatanEnum::Ketua->value)->first();
        $wakil      = User::where('jabatan', JabatanEnum::WakilKetua->value)->first();
        $sekretaris  = User::where('jabatan', JabatanEnum::Sekretaris->value)->first();
        $bendahara  = User::where('jabatan', JabatanEnum::Bendahara->value)->first();




        return view('livewire.users.home', [
            'pengurus'   => $pengurus,
            'ketua'      => $ketua,
            'wakil'      => $wakil,
            'sekretaris' => $sekretaris,
            'bendahara'  => $bendahara,
        ]);
    }
}
