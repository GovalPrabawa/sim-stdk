<div>
    {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}
    <h4>Update Absensi - {{ $activity->judul ?? 'Kegiatan' }}</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Hadir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->nama }}</td>
                    <td>{{ $user->jabatan }}</td>
                    <td>
                        <input type="checkbox" wire:model="selected_users.{{ $user->id }}" value="1">
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <button wire:click="update" class="btn btn-success">Update Absensi</button>

    @if (session()->has('message'))
        <div class="mt-2 alert alert-success">
            {{ session('message') }}
        </div>
    @endif
</div>
