@extends('admin.layouts.app')

@section('title', 'Kelola Berita')
@section('header', 'Kelola Berita')

@section('content')
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.berita.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            <i class="fas fa-plus mr-2"></i> Tambah Berita
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full divide-y divide-gray-200 table-auto">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold">No</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Gambar</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Judul</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Kategori</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Isi</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Tanggal</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y divide-gray-200">
                @forelse ($beritas as $index => $berita)
                    <tr>
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">
                            @if ($berita->gambar)
                                <!-- Debug Info (hapus setelah testing) -->
                                <div class="text-xs text-gray-400 mb-1">
                                    <p>Path: {{ $berita->gambar }}</p>
                                    <p>Exists: {{ Storage::disk('public')->exists($berita->gambar) ? 'YES' : 'NO' }}</p>
                                    <p>Full URL: {{ asset('storage/' . $berita->gambar) }}</p>
                                </div>
                                
                                <img src="{{ asset('storage/' . $berita->gambar) }}" 
                                     alt="Gambar Berita" 
                                     class="w-16 h-16 object-cover rounded"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                
                                <div style="display:none;" class="w-16 h-16 bg-red-100 border border-red-300 rounded flex items-center justify-center">
                                    <span class="text-red-500 text-xs">Error</span>
                                </div>
                            @else
                                <span class="text-gray-400 italic">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $berita->judul }}</td>
                        <td class="px-4 py-2">{{ $berita->kategori->nama_kategori ?? '-' }}</td>
                        <td class="px-4 py-2">{{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 50) }}</td>
                        <td class="px-4 py-2">{{ $berita->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-2 flex space-x-2">
                            <a href="{{ route('admin.berita.edit', $berita->id) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center px-4 py-4 text-gray-500">Tidak ada data berita.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection