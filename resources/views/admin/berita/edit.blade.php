@extends('admin.layouts.app')

@section('title', 'Edit Berita')
@section('header', 'Edit Berita')

@section('content')
<div class="bg-white p-6 rounded shadow w-full md:w-3/4 lg:w-2/3">
    <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="judul" class="block text-gray-700 font-semibold mb-2">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}" class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        <div class="mb-4">
            <label for="kategori_id" class="block text-gray-700 font-semibold mb-2">Kategori</label>
            <select name="kategori_id" class="w-full border border-gray-300 rounded px-4 py-2" required>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ $berita->kategori_id == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">s
            <label for="isi" class="block text-gray-700 font-semibold mb-2">Isi</label>
            <textarea name="isi" rows="6" class="w-full border border-gray-300 rounded px-4 py-2" required>{{ old('isi', $berita->isi) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="gambar" class="block text-gray-700 font-semibold mb-2">Gambar (Biarkan kosong jika tidak diganti)</label>
            <input type="file" name="gambar" class="w-full border border-gray-300 rounded px-4 py-2">
            @if($berita->gambar)
                <div class="mt-3">
                    <p class="text-sm text-gray-600 mb-1">Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar Berita" class="w-32 rounded shadow">
                </div>
            @endif
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('berita.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Kembali
            </a>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
 