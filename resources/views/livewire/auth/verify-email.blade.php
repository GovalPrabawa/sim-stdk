 {{-- <div class="max-w-xl p-6 mx-auto">
     <h1 class="mb-4 text-2xl font-bold">Verifikasi Email Anda</h1>
     <p>Terima kasih sudah mendaftar. Sebelum melanjutkan, silakan cek email Anda dan klik link verifikasi yang kami
         kirim.</p>

     @if (session('message'))
         <div class="mt-4 text-green-600">{{ session('message') }}</div>
     @endif

     <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
         @csrf
         <button type="submit" class="px-2 py-3 text-white rounded btn btn-primary">Kirim Ulang Email
             Verifikasi</button>
     </form>
 </div> --}}

 {{-- <div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
     <div class="border-0 shadow-lg card rounded-4" style="max-width: 500px; width: 100%;">
         <div class="p-5 text-center card-body">
             <!-- Icon -->
             <div class="mb-3 text-primary">
                 <i class="bi bi-envelope-check-fill" style="font-size: 3rem;"></i>
             </div>

             <!-- Title -->
             <h1 class="mb-3 h4 fw-bold">Verifikasi Email Anda</h1>
             <p class="mb-4 text-muted">
                 Terima kasih sudah mendaftar. Sebelum melanjutkan, silakan cek email Anda
                 dan klik link verifikasi yang kami kirim.
             </p>

             <!-- Message -->
             @if (session('message'))
                 <div class="mb-4 alert alert-success small" role="alert">
                     {{ session('message') }}
                 </div>
             @endif

             <!-- Form -->
             <form method="POST" action="{{ route('verification.send') }}">
                 @csrf
                 <button type="submit" class="py-2 btn btn-primary w-100 fw-semibold">
                     <i class="bi bi-arrow-clockwise me-2"></i> Kirim Ulang Email Verifikasi
                 </button>
             </form>
         </div>
     </div>
 </div> --}}

 {{-- <div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
     <div class="border-0 shadow-lg card rounded-4" style="max-width: 500px; width: 100%;">
         <div class="p-5 text-center card-body">

             <style>
                 .card {
                     border-radius: 1rem;
                 }

                 .btn-custom {
                     background-color: #0d6efd;
                     color: white;
                     font-weight: 600;
                 }

                 .btn-custom:hover {
                     background-color: #0b5ed7;
                 }
             </style>

             <h1 class="mb-3 h4 fw-bold">Verifikasi Email Anda</h1>
             <p class="mb-4 text-muted">Cek email Anda untuk link verifikasi.</p>

             <form method="POST" action="{{ route('verification.send') }}">
                 @csrf
                 <button type="submit" class="py-2 btn btn-custom w-100">
                     Kirim Ulang Email Verifikasi
                 </button>
             </form>
         </div>
     </div>
 </div> --}}


 <div class="verify-container">
     <div class="verify-card">
         <h1>Verifikasi Email Anda</h1>
         <p>Cek email Anda untuk link verifikasi.</p>

         <form method="POST" action="{{ route('verification.send') }}">
             @csrf
             <button type="submit" class="btn-custom">
                 Kirim Ulang Email Verifikasi
             </button>
         </form>
     </div>
 </div>

 <style>
     /* Container full layar */
     .verify-container {
         display: flex;
         justify-content: center;
         /* horizontal center */
         align-items: center;
         /* vertical center */
         min-height: 100vh;
         /* full height layar */
         background-color: #f8f9fa;
         box-sizing: border-box;
     }

     /* Card box */
     .verify-card {
         background: #fff;
         border-radius: 0;
         /* biar rata kiri-kanan di mobile */
         box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
         width: 90%;
         padding: 2rem;
         text-align: center;
     }

     /* Judul */
     .verify-card h1 {
         font-size: 3rem;
         font-weight: bold;
         margin-bottom: 1rem;
         color: #333;
     }

     /* Paragraf */
     .verify-card p {
         color: #6c757d;
         margin-bottom: 1.5rem;
         font-size: 1.5rem;
     }

     /* Tombol custom */
     .btn-custom {
         background-color: #0d6efd;
         color: white;
         font-weight: 600;
         border: none;
         border-radius: 0.5rem;
         padding: 0.75rem 1rem;
         width: 50%;
         cursor: pointer;
         font-size: 1.5rem;
         transition: background 0.2s ease;
     }

     .btn-custom:hover {
         background-color: #0b5ed7;
     }

     @media (min-width: 992px) {
         .verify-card {
             padding: 3rem 2.5rem;
             max-width: 400px;
             border-radius: 1rem;

         }

         .verify-card h1 {
             font-size: 2rem;
         }

         .btn-custom {
             font-size: 1.1rem;
             padding: 1rem 1.5rem;
             width: 100%;
         }

         .verify-card p {
             color: #6c757d;
             margin-bottom: 1.5rem;
             font-size: 0.95rem;
         }
     }

     /* Responsif */
     @media (max-width: 576px) {
         .verify-card {
             max-width: 90%;
             height: 500px;

             /* full width */
             width: 100%;
             margin: 0;
             /* hilangkan margin kiri-kanan */
             border-radius: 0;
             /* full-bleed di mobile */
             padding: 1.5rem;
             /* padding biar tetap nyaman */
         }

         .verify-card h1 {
             font-size: 4rem;
         }

         .btn-custom {
             font-size: 0.9rem;
             padding: 0.6rem 1rem;
         }


     }
 </style>
