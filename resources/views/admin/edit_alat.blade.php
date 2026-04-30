<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Alat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nama Alat --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Alat</label>
                        <input type="text" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="kategori_id" required class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}" {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Stok --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', $alat->stok) }}"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required>
                    </div>

                    {{-- Foto --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>

                        {{-- Preview foto saat ini --}}
                        @if ($alat->foto && file_exists(public_path('storage/' . $alat->foto)))
                            <img src="{{ asset('storage/' . $alat->foto) }}"
                                alt="{{ $alat->nama_alat }}"
                                class="w-40 h-40 object-cover rounded-lg mb-2 border">
                            <p class="text-xs text-gray-500 mb-2">Foto saat ini. Upload baru untuk mengganti.</p>
                        @else
                            <div class="w-40 h-40 bg-gray-100 rounded-lg flex items-center justify-center mb-2 border">
                                <span class="text-gray-400 text-xs">Tidak ada foto</span>
                            </div>
                        @endif

                        <input type="file" name="foto" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-center gap-4">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md text-sm transition">
                            Update Alat
                        </button>

                        <a href="{{ route('admin.alat') }}"
                            class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</x-app-layout>