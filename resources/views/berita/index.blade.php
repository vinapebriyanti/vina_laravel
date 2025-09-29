<x-header/>

<div class="container">
    <h2>profil sekolah</h2>
    @if(@session('success'))
    <div class="alert alert-succes">
        {{ session('success') }}
    </div> @endif

    <p><strong>judul:</strong><br>{{ $berita->judul ?? '-' }}</p>
    <p><strong>gambar:</strong><br>{{ $berita->gambar ?? '-' }}</p>
    <p><strong>isi:</strong><br>{{ $berita->isi ?? '-' }}</p>

    <a href="{{ route('berita.edit') }}" class="btn btn-warning">Edit Berita</a>
    @endsession
</div>