<?php

namespace App\Livewire\Absensi;

use App\Models\User;
use Livewire\Component;
use App\Models\Activity;
use App\Models\Activities;
use App\Models\Attendance;
use App\Models\Attendances;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    public $activity_id;

    public $showDeleteModal = false;
    public $showEmptyModal = false;

    public function delete_confirmation($id)
    {
        // $this->activity_id = $id;

        // $activity = Activities::with('absensi')->find($id);
        if ($id != '') {
            $this->activity_id = $id;
        }
    }

    public function delete()
    {
        if ($this->activity_id) {
            $activity = Activities::find($this->activity_id);

            if ($activity) {
                $activity->absensi()->delete();
                flash()->success('Data absensi berhasil dihapus');
            }
        }
    }

    public function render()
    {
        $activities = Activities::query()
            ->when($this->search, function ($query) {
                $query->where('judul', 'like', '%' . $this->search . '%')
                    ->orWhere('status', 'like', '%' . $this->search . '%');
            })
            ->withCount([
                'absensi as jumlah_hadir' => fn($q) => $q->where('status', 'hadir'),
                'absensi as jumlah_tidak_hadir' => fn($q) => $q->where('status', 'tidak hadir'),
            ])
            ->orderBy('tanggal', 'desc')
            ->paginate($this->perPage);

        return view('livewire.absensi.index', [
            'activities' => $activities,
            'total' => $activities->total(),
            'start' => $activities->firstItem(),
            'end' => $activities->lastItem(),
        ]);
    }
}
