<?php


namespace App\Livewire\Absensi;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Attendances;
use App\Models\Activities;

class Edit extends Component
{
    use WithPagination;

    public $activity_id;
    public $selected_users = [];

    public $search = '';
    public $perPage = 10;

    protected $paginationTheme = 'bootstrap';

    public function mount($activity_id)
    {
        $this->activity_id = $activity_id;

        // isi checkbox sesuai absensi yang sudah tersimpan
        $attendances = Attendances::where('activity_id', $this->activity_id)->get();
        foreach ($attendances as $attendance) {
            $this->selected_users[$attendance->user_id] = $attendance->status === 'hadir';
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function update()
    {
        $users = $this->getUsersQuery()->get();

        foreach ($users as $user) {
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

        flash()->success('Data absensi berhasil diupdate');
        return redirect()->route('absensi.index');
    }

    private function getUsersQuery()
    {
        return User::whereIn('jabatan', [
            'anggota',
            'ketua',
            'wakil ketua',
            'sekretaris',
            'bendahara',
        ])
            ->where('status', 'aktif')
            ->when($this->search, function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('jabatan', 'like', '%' . $this->search . '%');
            });
    }

    public function render()
    {
        $activity = Activities::findOrFail($this->activity_id);

        $users = $this->getUsersQuery()->paginate($this->perPage);

        return view('livewire.absensi.edit', [
            'activity' => $activity,
            'users' => $users,
        ]);
    }
}
