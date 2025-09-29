<div>
    {{-- The best athlete wants his opponent at his best. --}}
    <div>
        {{-- Care about people's approval and you will be their prisoner. --}}
        <h1 class="mt-5 text-center fw-bolder" style="letter-spacing: 5px">Galeri</h1>

        <section class="px-3 py-5 mx-auto px-md-5">
            <div class="mb-5">
                <div class="row">
                    @foreach ($photos as $photo)
                        <div class="mb-3 col-md-4 mb-md-3 col-sm-12">
                            <div class="p-0 card">
                                <!-- Thumbnail yang bisa diklik -->
                                @if ($photo->foto)
                                    <img src="{{ $photo->foto }}" class="card-img-top rounded-1" style="cursor: zoom-in;"
                                        data-bs-toggle="modal" data-bs-target="#imageModal-{{ $photo->id }}">
                                @endif
                                <div class="card-body">
                                    <p style="font-size: 1.10rem;" class="mb-3 text-center fw-bold">{{ $photo->judul }}
                                    </p>
                                    {{-- <p style="font-size: 13px" class="m-0 mb-2 fw-medium "><span
                                            class="fw-bold">Dipublish oleh :
                                        </span>{{ $photo->user->nama }}</p> --}}
                                </div>
                            </div>
                        </div>
                        <!-- Modal untuk gambar besar -->
                        <div class="modal fade" id="imageModal-{{ $photo->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="bg-transparent border-0 shadow-none modal-content">
                                    <img src="{{ $photo->foto }}" class="img-fluid rounded-3"
                                        alt="{{ $photo->judul }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</div>
