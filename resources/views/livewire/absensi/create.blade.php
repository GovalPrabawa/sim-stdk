<div>
    {{-- Dropdown Kegiatan --}}
    <div class="mb-3">
        <label for="activity">Pilih Kegiatan:</label>
        <select wire:model="activity_id" id="activity" class="form-control">
            <option value="">-- pilih kegiatan --</option>
            @foreach ($activities as $activity)
                <option value="{{ $activity->id }}">{{ $activity->judul }}</option>
            @endforeach
        </select>
    </div>

    {{-- Tabel Absensi --}}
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

    <button wire:click="save" class="btn btn-primary">Submit</button>

    @if (session()->has('message'))
        <div class="mt-2 alert alert-success">
            {{ session('message') }}
        </div>
    @endif
</div>
