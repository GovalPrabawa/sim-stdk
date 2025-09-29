<div class="mt-5 row">
    <div class="mx-auto mb-3 col-12 col-md-5">
        <div class="p-0 card">
            <!-- Thumbnail yang bisa diklik -->
            @if ($item->foto)
                <img src="{{ $item->foto }}" class="card-img-top rounded-1 img-fluid" style="cursor: zoom-in;"
                    data-bs-toggle="modal" data-bs-target="#imageModal-{{ $item->id }}">
            @endif
            <div class="card-body">
                <p style="font-size: 2rem;" class="mb-2 fw-bold">{{ $item->judul }}</p>
                <p style="font-size: 13px" class="m-0 mb-2 fw-medium "><span class="fw-bold">Dibuat :
                    </span>{{ $item->created_at->diffForHumans() }} | <span class="fw-bold">Oleh :
                    </span>{{ $item->user->nama }}</p>
                <p class="m-0">{!! $item->keterangan !!}</p>
            </div>
        </div>
        <button type="button" class="mt-3 btn btn-danger "
            onclick="window.location='{{ route('beritastt.index') }}'">Back</button>
    </div>
</div>
