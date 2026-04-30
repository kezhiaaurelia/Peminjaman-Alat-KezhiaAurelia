<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Peminjam
        </h2>
    </x-slot>

    {{-- Pesan Sukses --}}
@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
        {{ session('success') }}
    </div>
@endif

{{-- Pesan Error Stok --}}
@if (session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
        {{ session('error') }}
    </div>
@endif

{{-- Pesan Error Validasi Tanggal --}}
@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Card Welcome --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-2">Halo, {{ auth()->user()->name }} 👋</h3>
                <p class="text-gray-600">Silakan ajukan peminjaman alat sesuai kebutuhanmu.</p>
            </div>

            {{-- Card Ajukan Peminjaman --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold">Ajukan Peminjaman</h3>
                <p class="text-gray-600 text-sm">Klik tombol untuk mengajukan peminjaman alat.</p>
            </div>

            <a href="{{ route('peminjam.create') }}"class="bg-blue-500 hover:bg-blue-600 text-black px-5 py-2 rounded-lg shadow transition duration-200">+ Ajukan
            </a>
            </div>

            {{-- (Opsional) Riwayat Peminjaman --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold">Lihat Riwayat Peminjaman</h3>
                <p class="text-gray-600 text-sm">Klik tombol dan lihat riwayat peminjaman kamu.</p>
            </div>

            {{-- <a href="{{ route('peminjam.riwayat') }}"class="bg-blue-500 hover:bg-blue-600 text-black px-5 py-2 rounded-lg shadow transition duration-200">Riwayat Peminjaman</a> --}}
            </div>
            </div>

        </div>
    </div>
</x-app-layout>