<x-header/>

     <div class="row mt-5 justify-content-center">
        <h1 class="ekstrakulikuler text-primary text-center">Ekstrakulikuler</h1><br>
        <p class="text-muted text-center" data-v-e054ff21>Sekolah kami memiliki beberapa Ekstrakulikuler yang tersedia</p>
    
        <div class="card mb-3" style="max-width: 600px;">
                <div class="row g-0">
                    @foreach ($ekstrakulikuler as $item )
                    <div class="col-md-2">
                    <img src={{ $item->foto }} class="img-fluid rounded-start" alt="...">
                    </div>
                    <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->nama }}</h5>
                        <p class="card-text">{{ $item->isi }}</p>
                    </div>
                    </div>
                    </div>
                @endforeach
     
     </div>
     </div>
     <x-footer/>
</body>
</html>