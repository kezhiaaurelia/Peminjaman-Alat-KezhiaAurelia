<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Statistik Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <!-- Total Barang Dipinjam -->
                <div class="bg-white shadow-md rounded-2xl p-6 border-l-4 border-blue-500">
                    <h3 class="text-gray-500 text-sm uppercase">Total Barang Dipinjam</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalDipinjam }}
                    </p>
                </div>

                <!-- Menunggu Verifikasi -->
                <div class="bg-white shadow-md rounded-2xl p-6 border-l-4 border-yellow-500">
                    <h3 class="text-gray-500 text-sm uppercase">Menunggu Verifikasi</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $menungguVerifikasi }}
                    </p>
                </div>

                <!-- Sedang Dipinjam -->
                <div class="bg-white shadow-md rounded-2xl p-6 border-l-4 border-green-500">
                    <h3 class="text-gray-500 text-sm uppercase">Proses Dipinjam</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $sedangDipinjam }}
                    </p>
                </div>

                <!-- Peminjaman Selesai -->
                <div class="bg-white shadow-md rounded-2xl p-6 border-l-4 border-purple-500">
                    <h3 class="text-gray-500 text-sm uppercase">Peminjaman Selesai</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $peminjamanSelesai }}
                    </p>
                </div>

            </div>

            <!-- Welcome Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl">
                <div class="p-6 text-gray-900 text-lg">
                    Selamat datang, {{ Auth::user()->name }} 👋
                </div>
            </div>

        </div>
    </div>
</x-app-layout>