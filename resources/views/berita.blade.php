<x-header/>

    <div class="container">
        <div class="row mt-4">
            <div class="col-lg 12">
                <h1 class="profil text-primary text-center my-4">Berita terkini seputar kegiatan dan informasi</h1>
                <h2 class="profil text-primary text-center my-4">di SMK Negeri 4 Tasikmalaya</h2>
            </div>
        </div>
    </div>
    <div class="container">
     <div class="row mt-5">
        <div class="col-lg-12">
            <div class="row">
                @foreach ($berita as $item )
                    <div class="row col-lg-6">
                        <div class="card">
                            <div class="card-header p-0">
                                <img width="100%" src={{ $item->Gambar }} alt="">
                            </div>
                            <div class="card-body">
                                <h3>{{$item->Judul}}</h3>
                                <a class="btn btn-outline-primary" href={{ $item->isi }}>Baca selengkapnya</a>
                            </div>
                        </div>
                    </div>
                 @endforeach
                </div>
        </div>
      </div>
    </div>

     <x-footer/>

    </body>
</html>