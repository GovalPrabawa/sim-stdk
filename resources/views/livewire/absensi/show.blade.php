<div>
    <x-header page="Detail Absensi Kegiatan" title="Detail Absensi Kegiatan" :username="Auth::user()->nama" :userjabatan="Auth::user()->jabatan->label()">
        <x-slot:logout>
            @livewire('auth.logout')
        </x-slot:logout>
    </x-header>

    <div class="p-md-3 ps-2">
        <div class="pb-5">
            <div class="p-2 border shadow-table rounded-3">
                <div class="pt-2 col-md-12">
                    <div class="row">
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
                </div>

                <div class="pb-3 mt-2 mt-md-0 col-md-12 table-responsive">
                    <table class="table table-bordered">
                        <thead class="">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Status</th>
                                <th>Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($absensi as $index => $absen)
                                <tr>
                                    <td>{{ $absensi->firstItem() + $index }}</td>
                                    <td>{{ $absen->user->nama }}</td>
                                    <td>{{ $absen->user->jabatan }}</td>
                                    <td>{{ $absen->user->status }}</td>
                                    <td>
                                        @if ($absen->status == 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Hadir</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center fw-medium">Belum ada data absensi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $absensi->links() }}
                    </div>
                </div>
            </div>
            <div class="col-md-12 ">
                <x-button class="mt-2 mb-2 text-white btn btn-delete">
                    <a href="{{ route('absensi.index') }}">Back</a>
                </x-button>
            </div>
        </div>
    </div>
</div>
