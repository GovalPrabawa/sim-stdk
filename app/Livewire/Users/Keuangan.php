<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Cash;

class Keuangan extends Component
{
    #[Layout('layouts.userspage')]

    public function render()
    {
        // ambil semua data cash (urut terbaru)
        $cashes = Cash::latest()->get();

        // hitung total pemasukan & pengeluaran
        $totalPemasukan = $cashes->sum('pemasukan');
        $totalPengeluaran = $cashes->sum('pengeluaran');
        $totalSelisih = $totalPemasukan - $totalPengeluaran;

        // format rupiah
        $totalPemasukanFormatted = 'Rp ' . number_format($totalPemasukan, 0, ',', '.');
        $totalPengeluaranFormatted = 'Rp ' . number_format($totalPengeluaran, 0, ',', '.');
        $totalSelisihFormatted = 'Rp ' . number_format($totalSelisih, 0, ',', '.');

        return view('livewire.users.keuangan', [
            'cashes' => $cashes,
            'totalPemasukan' => $totalPemasukanFormatted,
            'totalPengeluaran' => $totalPengeluaranFormatted,
            'totalSelisih' => $totalSelisihFormatted,
        ]);
    }
}
