<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Peminjam
        </h2>
    </x-slot>

    {{-- Alert --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Card --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                {{-- <h3 class="text-lg font-semibold mb-2">
                    Halo, {{ auth()->user()->name }} 👋
                </h3>
                <p class="text-gray-600"> --}}
                Silakan ajukan peminjaman alat sesuai kebutuhanmu.
                </p>
            </div>

            {{-- Search --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">

                    <h3 class="text-lg font-semibold">
                        Ajukan Peminjaman
                    </h3>

                    <form action="{{ route('dashboard') }}" method="GET" class="flex gap-2 w-full md:w-auto">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama alat"
                            class="rounded-md border-gray-300 shadow-sm text-sm w-full md:w-64">

                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Cari
                        </button>

                        @if (request('search'))
                            <a href="{{ route('dashboard') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded text-sm flex items-center">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($alats as $alat)
                    <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200 overflow-hidden">

                        @if ($alat->foto && file_exists(public_path('storage/' . $alat->foto)))
                            <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}"
                                class="w-full h-40 object-cover">
                        @else
                            <div class="w-full h-40 bg-gray-100 flex items-center justify-center">
                                <span class="text-gray-400 text-sm">Tidak ada foto</span>
                            </div>
                        @endif

                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="font-bold text-lg text-gray-800">
                                    {{ $alat->nama_alat }}
                                </h4>
                                <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded">
                                    Stok: {{ $alat->stok }}
                                </span>
                            </div>

                            <form action="{{ route('peminjam.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="alat_id" value="{{ $alat->id }}">

                                <div class="mb-3">
                                    <label class="text-sm">Jumlah (Max: {{ $alat->stok }})</label>
                                    <input type="number" name="jumlah" min="1" max="{{ $alat->stok }}"
                                        value="1" class="w-full border rounded text-sm">
                                </div>

                                <div class="mb-3">
                                    <label class="text-sm">Tgl Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" min="{{ date('Y-m-d') }}"
                                        class="w-full border rounded text-sm">
                                </div>

                                <div class="mb-4">
                                    <label class="text-sm">Tgl Kembali</label>
                                    <input type="date" name="tanggal_kembali" min="{{ date('Y-m-d') }}"
                                        class="w-full border rounded text-sm">
                                </div>

                                @if ($alat->stok > 0)
                                    <button type="submit"
                                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded text-sm">
                                        PINJAM
                                    </button>
                                @else
                                    <button disabled class="w-full bg-gray-300 text-gray-500 py-2 rounded text-sm">
                                        HABIS
                                    </button>
                                @endif
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="col-span-3 text-center py-10 bg-gray-50 rounded-lg border border-dashed">
                        <p class="text-gray-500">Alat tidak ditemukan atau stok kosong.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
