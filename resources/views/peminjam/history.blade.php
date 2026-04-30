<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Kategori') }}
        </h2>
    </x-slot>

    <h3 class="text-lg font-medium text-gray-900 mb-4">Riwayat Peminjaman Saya</h3>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" >Alat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" >Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" >Durasi Pinjam</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" >Status</th>
                    </tr>
                </thead>


                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($riwayats as $r)
                        <tr>
                            <td class="px-6 py-6 whitespace-nowrap text-sm font-medium text-gray-900">{{ $r->alat->nama_alat }}</td>
                            <td class="px-6 py-6 whitespace-nowrap text-sm text-gray-900 font-bold">{{ $r->jumlah }} Unit</td>
                            <td class="px-6 py-6 whitespace-nowrap text-sm text-gray-500">
                                {{ $r->tanggal_pinjam }} 
                                {{ $r->tanggal_kembali }} 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if ($r->status == 'menunggu')
                                    <span class="pc-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow text-yellow-800">Menunggu</span>
                                @elseif ($r->status == 'disetujui')
                                    <span class="pc-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow text-yellow-800">Disetujui</span>
                                @elseif ($r->status == 'kembali')
                                    <span class="pc-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow text-yellow-800">Kembali</span>
                                    <div class="text-xs text-gray-400 mt-1">Balik: {{ $r->tgl_dikembalikan }}</div>
                                @else
                                    <span class="pc-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red text-red-800">{{ strtoupper($r->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada riwayat</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>