<div>
    {{-- If you look to others for fulfillment, you will never truly be fulfilled. --}}
    <div class="mt-5">

        {{-- informasi header --}}
        <section id="header" class="px-3 py-5 mx-auto">
            <div class="mb-5">
                <div>
                    <h1>STT Dharma Kahuripan</h1>
                </div>
                <div class="mt-3 row">
                    <div class="col-md-6">
                        <p style="text-align: justify;">Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Corrupti
                            aut
                            sequi
                            asperiores ullam
                            veniam
                            labore aliquid eos ipsum repellat deleniti eaque dolor, ea nisi excepturi, temporibus
                            sapiente
                            obcaecati veritatis assumenda quo impedit tempora voluptatibus autem. Maxime, labore, totam,
                            nihil
                            repudiandae numquam laborum ea aliquam aut hic sunt blanditiis? Qui quasi quos fuga eius
                            minima
                            ullam possimus! Laboriosam pariatur corporis alias obcaecati. Ea cumque dolorum tenetur,
                            neque
                            eius
                            assumenda modi repudiandae molestiae obcaecati iure dignissimos debitis quos delectus
                            mollitia
                            veritatis soluta dolore id, blanditiis, quisquam doloremque maiores. Illum minima molestiae
                            dolores
                            cum. Consequuntur cumque blanditiis doloremque architecto nihil! Maiores, provident quasi?
                        </p>
                    </div>
                    <div class="col-md-6">
                        <img class="rounded-3 img-fluid" src="{{ asset('img/home-truna.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </section>

        {{-- Visi Misi --}}
        <section class="px-4 py-5 px-md-5" style="background-color: #0f0e17; height: 700px;">
            <div class="mb-5 ">
                <h1 class="mt-5 text-center" style="color: #fffffe">Visi Misi</h1>
            </div>
            <div class="pt-1">
                {{-- Visi --}}
                <div class="row">
                    <div class="col-md-6">
                        <h2 style="color: #a7a9be;">Visi</h2>
                        <p style="color: #a7a9be;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi,
                            doloremque!</p>
                    </div>
                    <div class="col-md-6">
                        <h2 style="color: #a7a9be;">Misi</h2>
                        <p style="color: #a7a9be; class="dark-paragraph">1. Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Quasi,
                            doloremque!</p>
                        <p style="color: #a7a9be; class="dark-paragraph">1. Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Quasi,
                            doloremque!</p>
                        <p style="color: #a7a9be; class="dark-paragraph">1. Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Quasi,
                            doloremque!</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="px-3 py-5 px-md-5">
            <div class="mb-5">
                <div class="mb-3">
                    <h1>Jajaran Kepengurusan</h1>
                </div>
                <div class="mx-auto row">
                    @foreach ($pengurus as $user)
                        <div class="mb-3 col-md-3 mb-md-3 col-sm-6">
                            <div class="p-0 card" style="width: 21rem;">
                                <img src="{{ $user->foto }}" class="card-img-top rounded-1" alt="...">
                                <div class="card-body">
                                    <p class="m-0 fw-bolder ">{{ $user->jabatan->label() }}</p>
                                    <p class="m-0 fw-medium">{{ $user->nama }} </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</div>
