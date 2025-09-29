<?php

// namespace App\Livewire\Absensi;

// use App\Models\Activities;
// use Livewire\Component;
// use App\Models\Activity;

// class Show extends Component
// {
//     public $activity;

//     public function mount($activity_id)
//     {
//         $this->activity = Activities::findOrFail($activity_id);
//     }

//     public function render()
//     {
//         return view('livewire.absensi.show');
//     }
// }

namespace App\Livewire\Absensi;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Activities;

class Show extends Component
{
    use WithPagination;

    public $activity;
    public $activity_id;
    public $search = '';
    public $perPage = 10;

    protected $updatesQueryString = ['search', 'perPage', 'page'];

    public function mount($activity_id)
    {
        $this->activity_id = $activity_id;
        $this->activity = Activities::findOrFail($activity_id);
    }

    public function render()
    {
        $absensi = $this->activity
            ->absensi()
            ->with('user')
            ->when($this->search, function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('nama', 'like', '%' . $this->search . '%')
                        ->orWhere('jabatan', 'like', '%' . $this->search . '%');
                });
            })
            ->paginate($this->perPage);

        return view('livewire.absensi.show', [
            'absensi' => $absensi,
        ]);
    }
}
