<div>
    <div class="px-5 container-fluid container-sm">
        <h1 class="mt-5 mb-3 text-center fw-bolder" style="letter-spacing: 5px">INFORMASI KEUANGAN STDK</h1>

        {{-- <div class="gap-2 mt-4 mb-4 row justify-content-center align-items-center">
            <div style="height: 50px" class="btn btn-info col-md-3">Total Pemasukan : <span
                    class="fw-semibold">200000</span></div>
            <div style="height: 50px" class="btn btn-success col-md-3">Selisih : <span class="fw-semibold">200000</span>
            </div>
            <div style="height: 50px" class="btn btn-warning col-md-3">Total Pemasukan : <span
                    class="fw-semibold">200000</span></div>
        </div> --}}

        <div class="py-2 row g-2 justify-content-center">
            <div class="col-md-3">
                <div class="btn btn-info w-100 d-flex align-items-center justify-content-center" style="height:50px;">
                    Pemasukan : <span class="fw-semibold ms-1" style="font-size: 20px">{{ $totalPemasukan }}</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="btn btn-success w-100 d-flex align-items-center justify-content-center"
                    style="height:50px;">
                    Selisih : <span class="fw-semibold ms-1" style="font-size: 20px">{{ $totalSelisih }}</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="btn btn-warning w-100 d-flex align-items-center justify-content-center"
                    style="height:50px;">
                    Pengeluaran : <span class="fw-semibold ms-1" style="font-size: 18px">{{ $totalPengeluaran }}</span>
                </div>
            </div>
        </div>
        <div class="gap-2 row justify-content-center ">
            @foreach ($cashes as $cash)
                <div class=" col-md-3">
                    <div class="p-0 card">
                        <!-- Baris pertama -->
                        <div class="mb-0 row">
                            <p style="font-size: 1.2rem"
                                class="m-0 text-center fw-bold col-12 align-items-center justify-content-center d-flex box">
                                {{ $cash->activity->judul }}</p>
                        </div>

                        <!-- Baris kedua (responsive) -->
                        <div class="row">
                            <div class="col-12 col-md-6 box">
                                <p class="mt-3 mb-0 text-center fw-medium">Pemasukan</p>
                                <p class="text-center">{{ $cash->pemasukan_formatted }}</p>
                            </div>
                            <div class="col-12 col-md-6 box">
                                <p class="mt-3 mb-0 text-center fw-medium">Pengeluaran</p>
                                <p class="text-center">{{ $cash->pengeluaran_formatted }}</p>
                            </div>
                        </div>

                        <!-- Baris ketiga -->
                        <div class="row">
                            <div class="col-12 box">
                                <p class="mt-3 mb-0 text-center fw-bold">Selisih</p>
                                <p class="text-center">{{ $cash->total_formatted }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</div>
