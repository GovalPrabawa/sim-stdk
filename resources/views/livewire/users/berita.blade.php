<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    <h1 class="mt-5 text-center fw-bolder" style="letter-spacing: 5px">BERITA</h1>

    <section class="px-3 py-5 mx-auto px-md-5">
        <div class="mb-5">
            <div class="row">
                @foreach ($news as $item)
                    <div class="mb-3 col-md-4 mb-md-3 col-sm-12">
                        <div class="p-0 card">
                            <!-- Thumbnail yang bisa diklik -->
                            @if ($item->foto)
                                <img src="{{ $item->foto }}" class="card-img-top rounded-1" style="cursor: zoom-in;"
                                    data-bs-toggle="modal" data-bs-target="#imageModal-{{ $item->id }}">
                            @endif
                            <div class="card-body">
                                <p style="font-size: 1.30rem;" class="mb-1 fw-bold">{{ $item->judul }}</p>
                                <p style="font-size: 13px" class="m-0 mb-2 fw-medium">
                                    <span class="fw-bold">Dibuat :</span> {{ $item->created_at->diffForHumans() }} |
                                    <span class="fw-bold">Oleh :</span> {{ $item->user->nama }}
                                </p>
                                <p class="m-0" style="font-family: Poppins">{!! Str::limit($item->keterangan, 200) !!}</p>
                            </div>
                            <a href="{{ route('beritastt.show', $item->id) }}"
                                class="px-3 pb-2 text-decoration-none text-end">Selengkapnya</a>
                        </div>
                    </div>
                    <!-- Modal untuk gambar besar -->
                    <div class="modal fade" id="imageModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="bg-transparent border-0 shadow-none modal-content">
                                <img src="{{ $item->foto }}" class="img-fluid rounded-3" alt="{{ $item->judul }}">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
