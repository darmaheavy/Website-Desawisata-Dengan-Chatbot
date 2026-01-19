@extends('admin.layouts.app') {{-- atau sesuai layout kamu --}}

@section('content')
    <div class="flex justify-end mb-4">
     <a href="{{ route('admin.profil-desa.create') }}"
   class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">
    Tambah Profil Desa
</a>


    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full divide-y divide-gray-200 table-auto">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold">No</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Judul</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Foto</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y divide-gray-200">
                @forelse ($data as $index => $item)
                    <tr>
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">{{ $item->judul }}</td>
                        <td class="px-4 py-2">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}"
                                     alt="Foto Profil"
                                     class="w-20 h-20 object-cover rounded border"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <div style="display:none;" class="w-20 h-20 bg-red-100 border border-red-300 rounded flex items-center justify-center">
                                    <span class="text-red-500 text-xs">Gagal Tampil</span>
                                </div>
                            @else
                                <span class="text-gray-400 italic">Tidak ada foto</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 flex space-x-2">
                            <a href="{{ route('admin.profil-desa.edit', $item->id) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.profil-desa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                        <td colspan="4" class="text-center px-4 py-4 text-gray-500">Tidak ada data profil desa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
