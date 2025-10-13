<x-header/>

     <div class="row mt-5 justify-content-center">
        <h1 class="ekstrakulikuler text-primary text-center">Ekstrakulikuler</h1><br>
        <p class="text-muted text-center" data-v-e054ff21>Sekolah kami memiliki beberapa Ekstrakulikuler yang tersedia</p>
    
        <div class="row">
            @foreach ($ekskuls as $ekskul )
            <div class="col-4">
                <div class="card mb-3" style="max-width: 600px;">
                        <div class="row g-0">
                            <div class="col-md-2">
                            <img src={{ $ekskul->foto }} class="img-fluid rounded-start" alt="...">
                            </div>
                            <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">{{ $ekskul->nama }}</h5>
                            </div>
                            </div>
                        </div>
                </div>
            </div>
            @endforeach
        </div>
            
     
     
     
     <x-footer/>
</body>
</html>