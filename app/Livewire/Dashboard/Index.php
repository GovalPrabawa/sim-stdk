<?php

namespace App\Livewire\Dashboard;

use App\Models\Cash;
use App\Models\News;
use App\Models\User;
use App\Models\Galery;
use Livewire\Component;
use App\Models\Activities;
use App\Models\Attendances;
use App\Models\Inventories;

class Index extends Component
{


    public function render()
    {
        $users = User::whereIn('jabatan', [
            'ketua',
            'wakil ketua',
            'sekretaris',
            'bendahara',
            'anggota'
        ])->count();

        $activities = Activities::count();

        // jumlah kegiatan yang sudah ada absensinya
        $activitiesWithAttendance = Activities::whereHas('absensi')->count();

        $attendances = Attendances::count();
        $inventories = Inventories::count();
        $galeries = Galery::count();
        $news = News::count();

        // hitung total pemasukan & pengeluaran
        $totalPemasukan = Cash::sum('pemasukan');
        $totalPengeluaran = Cash::sum('pengeluaran');
        $totalSelisih = $totalPemasukan - $totalPengeluaran;

        // format rupiah
        $totalSelisihFormatted = 'Rp ' . number_format($totalSelisih, 0, ',', '.');

        return view(
            'livewire.dashboard.index',
            [
                'users' => $users,
                'activities' => $activities,
                'activitiesWithAttendance' => $activitiesWithAttendance, // ini jumlah kegiatan yang ada absensi
                'attendances' => $attendances,
                'inventories' => $inventories,
                'cashes' => $totalSelisihFormatted,
                'galeries' => $galeries,
                'news' => $news,
            ]
        );
    }
}
