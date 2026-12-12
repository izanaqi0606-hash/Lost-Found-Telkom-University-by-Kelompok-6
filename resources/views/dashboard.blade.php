<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        @if(session('success'))
            <div class="p-4 bg-emerald-100 text-emerald-800 rounded-lg">{{ session('success') }}</div>
        @endif

        <!-- Bagian 1: Riwayat Laporan Saya -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Riwayat Laporan Saya</h2>
                <a href="{{ route('items.create') }}" class="px-4 py-2 bg-red-700 text-white text-sm font-semibold rounded-md hover:bg-red-800">+ Buat Laporan</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-600">
                            <th class="p-3">Barang</th>
                            <th class="p-3">Jenis</th>
                            <th class="p-3">Lokasi</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Klaim Masuk</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myItems as $item)
                            <tr class="border-b">
                                <td class="p-3 font-medium">{{ $item->nama_barang }}</td>
                                <td class="p-3 uppercase">{{ $item->jenis_laporan }}</td>
                                <td class="p-3">{{ $item->lokasi_kejadian }}</td>
                                <td class="p-3">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full uppercase
                                        {{ $item->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $item->status === 'aktif' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $item->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                        {{ $item->status === 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="p-3">{{ $item->claims->count() }} pengajuan</td>
                                <td class="p-3 flex gap-2">
                                    <a href="{{ route('items.show', $item) }}" class="text-blue-600 hover:underline">Detail</a>
                                    @if($item->status === 'aktif')
                                        <form method="POST" action="{{ route('items.complete', $item) }}">
                                            @csrf @method('PATCH')
                                            <button class="text-emerald-600 hover:underline font-medium">Tandai Selesai</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-4 text-center text-gray-500">Anda belum pernah membuat laporan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bagian 2: Riwayat Pengajuan Klaim Saya -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Status Klaim yang Saya Ajukan</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-600">
                            <th class="p-3">Nama Barang</th>
                            <th class="p-3">Bukti yang Dikirim</th>
                            <th class="p-3">Status Klaim</th>
                            <th class="p-3">Kontak Pelapor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myClaims as $claim)
                            <tr class="border-b">
                                <td class="p-3 font-medium">
                                    <a href="{{ route('items.show', $claim->item) }}" class="text-red-700 hover:underline">{{ $claim->item->nama_barang }}</a>
                                </td>
                                <td class="p-3">{{ $claim->bukti_kepemilikan }}</td>
                                <td class="p-3 uppercase font-bold text-xs">{{ $claim->status_klaim }}</td>
                                <td class="p-3">
                                    @if($claim->status_klaim === 'disetujui')
                                        <span class="text-emerald-700 font-semibold">📱 {{ $claim->item->user->no_hp }} ({{ $claim->item->user->name }})</span>
                                    @else
                                        <span class="text-gray-400">Terbuka setelah disetujui</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada pengajuan klaim.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>