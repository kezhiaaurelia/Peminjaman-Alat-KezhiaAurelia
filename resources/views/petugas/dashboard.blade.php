<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Petugas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                    Daftar Permintaan Peminjaman
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Peminjam</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Alat</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($peminjamans as $p)
                            <tr>
                                {{-- Nama Peminjam --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $p->user->name }}
                                </td>

                                {{-- Nama Alat --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $p->alat->nama_alat }}
                                </td>

                                {{-- Tanggal --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $p->tanggal_pinjam }}
                                    <span class="text-xs text-gray-400">s/d</span>
                                    {{ $p->tanggal_kembali }}
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if ($p->status == 'menunggu')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Menunggu
                                        </span>

                                    @elseif ($p->status == 'disetujui')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            Sedang Dipinjam
                                        </span>

                                    @elseif ($p->status == 'ditolak')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Ditolak
                                        </span>

                                    @elseif ($p->status == 'kembali')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Selesai
                                        </span>
                                        <div class="text-xs text-gray-400 mt-1">
                                            Kembali: {{ $p->tgl_dikembalikan }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Tombol Aksi --}}
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-1">

                                    @if ($p->status == 'menunggu')
                                        {{-- Tombol Setujui --}}
                                        <form action="{{ route('petugas.approve', $p->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('POST')
                                            <button onclick="return confirm('Setujui peminjaman ini?')"
                                                class="bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                ✓ Setujui
                                            </button>
                                        </form>

                                        {{-- Tombol Tolak --}}
                                        <form action="{{ route('petugas.reject', $p->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('POST')
                                            <button onclick="return confirm('Tolak peminjaman ini?')"
                                                class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                ✗ Tolak
                                            </button>
                                        </form>

                                    @elseif ($p->status == 'disetujui')
                                        {{-- Tombol Proses Pengembalian --}}
                                        <form action="{{ route('petugas.return', $p->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('POST')
                                            <button onclick="return confirm('Tandai alat ini sudah dikembalikan?')"
                                                class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                🔄 Proses Pengembalian
                                            </button>
                                        </form>
                                        @else
                                        {{-- <span class="text-gray-400 text-xs">-Selesai</span> --}}
                                    @endif

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Tidak ada data peminjaman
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