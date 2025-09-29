<div>
    <x-header page="Edit Absensi" title="Edit Absensi {{ $activity->nama }}" :username="Auth::user()->nama" :userjabatan="Auth::user()->jabatan->label()">

        <x-slot:logout>
            @livewire('auth.logout')
        </x-slot:logout>
    </x-header>

    <div class="p-3">
        {{-- @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif --}}

        {{-- <h5 class="mb-3">Kegiatan: {{ $activity->judul }}</h5> --}}
        <div class="p-md-3 ps-2">
            <div class="pb-5">
                <div class="p-2 border shadow-table rounded-3">
                    <div class="pt-2 mb-1">
                        <h2 class="text-center">Absensi {{ $activity->judul }}</h2>
                    </div>
                    <div class="pt-1 col-md-12">
                        <div class="row justify-content-between">
                            <div class="mb-3 col-md-8 col-sm-12 text-start">
                                <div class="align-items-center d-flex col-md-2">
                                    <div>Show</div>
                                    <select wire:model.live="perPage" class="mx-2 form-select form-select-sm"
                                        style="width: 70px;">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option selected value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>
                                    </select>
                                    <div>Entries</div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12 text-start text-md-end">
                                <label for="search" class="form-label text-end">Search:</label>
                                <input type="text" id="search" class="form-control d-inline-block form-select-sm"
                                    style="width: 200px;" wire:model.live.debounce.300ms="search">
                            </div>
                        </div>
                        <form wire:submit.prevent="update" class="pb-3 mt-2 mt-md-0 col-md-12 table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Hadir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $index => $user)
                                        <tr>
                                            <td>{{ $users->firstItem() + $index }}</td>
                                            <td>{{ $user->nama }}</td>
                                            <td>{{ $user->jabatan }}</td>
                                            <td>
                                                <input type="checkbox" wire:model="selected_users.{{ $user->id }}">
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if ($users->isEmpty())
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada data ditemukan</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>

                            {{ $users->links() }}

                            <div class="mt-1 justify-content-between d-flex">
                                <x-button type="button" class="button btn-delete"><a
                                        href="{{ route('absensi.index') }}">Back</a></x-button>
                                <x-button type="submit" class="button btn-update">Submit</x-button>
                            </div>
                    </div>
                </div>
            </div>
        </div>




    </div>
</div>
