@extends('admin.layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-semibold text-gray-700 mb-6">Tambah Profil Desa</h1>

        <form method="POST" action="{{ route('admin.profil-desa.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="judul" class="block text-sm font-medium text-gray-700">Judul</label>
                <input type="text" name="judul" id="judul"
                       class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       required>
            </div>

            <div class="mb-4">
                <label for="isi" class="block text-sm font-medium text-gray-700">Isi</label>
                <textarea name="isi" id="isi" rows="5"
                          class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          required></textarea>
            </div>

            <div class="mb-6">
                <label for="foto" class="block text-sm font-medium text-gray-700">Foto (opsional)</label>
                <input type="file" name="foto" id="foto"
                       class="mt-1 block w-full text-sm text-gray-700 file:bg-blue-600 file:text-white file:rounded file:px-4 file:py-2 file:border-0 hover:file:bg-blue-700">
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded shadow">
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection
