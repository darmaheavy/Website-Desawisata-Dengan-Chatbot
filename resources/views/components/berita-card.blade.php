@foreach ($beritas as $berita)
<div class="card mb-4">
    <img src="{{ asset('images/' . $berita->gambar) }}" class="card-img-top" alt="{{ $berita->judul }}">
    <div class="card-body">
        <h5 class="card-title">{{ $berita->judul }}</h5>
        <p class="card-text">{{ Str::limit($berita->isi, 100) }}</p>
        <a href="{{ route('berita.show', $berita->id) }}" class="btn btn-primary">Baca Selengkapnya</a>
    </div>
</div>
@endforeach
