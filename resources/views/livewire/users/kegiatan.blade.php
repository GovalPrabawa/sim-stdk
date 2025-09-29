<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    <h1 class="mt-5 text-center fw-bolder" style="letter-spacing: 5px">PENGUMUMAN</h1>

    <section class="px-3 py-5 mx-auto px-md-5">
        <div class="mb-5">
            <div class="row">
                @foreach ($activities as $activity)
                    <div class="mb-3 col-md-4 mb-md-3 col-sm-12">
                        <div class="p-0 card">
                            <!-- Thumbnail yang bisa diklik -->
                            @if ($activity->foto)
                                <img src="{{ $activity->foto }}" class="card-img-top rounded-1"
                                    alt="{{ $activity->judul }}" style="cursor: zoom-in;" data-bs-toggle="modal"
                                    data-bs-target="#imageModal-{{ $activity->id }}">
                            @endif
                            <div class="card-body">
                                <p style="font-size: 1.25rem;" class="mb-2 fw-bold">{{ $activity->judul }}</p>
                                <p class="m-0">{!! $activity->keterangan !!}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Modal untuk gambar besar -->
                    <div class="modal fade" id="imageModal-{{ $activity->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="bg-transparent border-0 shadow-none modal-content">
                                <img src="{{ $activity->foto }}" class="img-fluid rounded-3"
                                    alt="{{ $activity->judul }}">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
