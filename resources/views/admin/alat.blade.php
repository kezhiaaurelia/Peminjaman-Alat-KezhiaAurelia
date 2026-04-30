<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Alat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">CRUD Alat</h3>

                <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-4"> @csrf

                    <input type="text" name="nama_alat" placeholder="Nama Alat" required
                        class="w-full rounded border-gray-300 shadow-sm text-sm">

                    <input type="number" name="stok" placeholder="Stok" required
                        class="w-full rounded border-gray-300 shadow-sm text-sm">

                    <select name="kategori_id" required class="w-full rounded border-gray-300 shadow-sm text-sm">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>

                    <input type="file" name="foto" class="w-full text-sm">

                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md text-sm">
                        Tambah
                    </button>
                </form>
            </div>

            {{-- TABEL --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Daftar Alat</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-xs text-gray-500 uppercase">Foto</th>
                                <th class="px-4 py-2 text-xs text-gray-500 uppercase">Nama Alat</th>
                                <th class="px-4 py-2 text-xs text-gray-500 uppercase">Kategori</th>
                                <th class="px-4 py-2 text-xs text-gray-500 uppercase text-center">Stok</th>
                                <th class="px-4 py-2 text-xs text-gray-500 uppercase text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($alats as $a)
                                <tr>

                                    <td>
                                        @if ($a->foto && file_exists(public_path('storage/' . $a->foto)))
                                            <img src="{{ asset('storage/' . $a->foto) }}"
                                                class="w-16 h-16 object-cover rounded">
                                        @else
                                            <span class="text-red-500">Gambar tidak ditemukan</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-2 text-sm text-gray-800">
                                        {{ $a->nama_alat }}
                                    </td>

                                    <td class="px-4 py-2 text-sm text-gray-500">
                                        {{ $a->kategori->nama_kategori ?? '-' }}
                                    </td>

                                    <td class="px-4 py-2 text-sm text-center">
                                        {{ $a->stok }}
                                    </td>

                                    <td class="px-4 py-2 text-right space-x-2">

                                        <a href="{{ route('admin.alat.edit', $a->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.alat.destroy', $a->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" onclick="return confirm('Hapus alat ini?')"
                                                class="text-red-600 hover:text-red-900 text-sm">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">
                                        Belum ada data alat
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
