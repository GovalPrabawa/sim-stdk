<?php

namespace App\Livewire\Absensi;

use App\Models\User;
use Livewire\Component;
use App\Models\Activities;
use App\Models\Attendances;

class Update extends Component
{
    public $activity_id;
    public $users = [];
    public $selected_users = [];

    public function mount($activity_id)
    {
        $this->activity_id = $activity_id;

        // ambil semua user aktif
        $this->users = User::whereIn('jabatan', [
            'anggota',
            'ketua',
            'wakil ketua',
            'sekretaris',
            'bendahara',
        ])
            ->where('status', 'aktif')
            ->get();

        // isi selected_users berdasarkan data absensi yang sudah ada
        foreach ($this->users as $user) {
            $attendance = Attendances::where('activity_id', $this->activity_id)
                ->where('user_id', $user->id)
                ->first();

            $this->selected_users[$user->id] = $attendance && $attendance->status === 'hadir';
        }
    }

    public function update()
    {
        foreach ($this->users as $user) {
            Attendances::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'activity_id' => $this->activity_id,
                ],
                [
                    'status' => !empty($this->selected_users[$user->id]) ? 'hadir' : 'tidak hadir',
                ]
            );
        }

        session()->flash('message', 'Absensi berhasil diperbarui.');
    }

    public function render()
    {
        $activity = Activities::find($this->activity_id);

        return view('livewire.absensi.update', [
            'activity' => $activity,
            'users' => $this->users,
        ]);
    }
}
