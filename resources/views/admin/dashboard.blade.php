<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        @if(session('success'))
            <div class="p-4 bg-emerald-100 text-emerald-800 rounded-lg font-medium">{{ session('success') }}</div>
        @endif
        @if(session('info'))
            <div class="p-4 bg-blue-100 text-blue-800 rounded-lg font-medium">{{ session('info') }}</div>
        @endif

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-lg border shadow-sm">
                <div class="text-sm text-gray-500">Menunggu Verifikasi</div>
                <div class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats['pending'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-lg border shadow-sm">
                <div class="text-sm text-gray-500">Tayang di Papan Publik</div>
                <div class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['aktif'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-lg border shadow-sm">
                <div class="text-sm text-gray-500">Barang Kembali (Selesai)</div>
                <div class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['selesai'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-lg border shadow-sm">
                <div class="text-sm text-gray-500">Total Mahasiswa/User</div>
                <div class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['users'] }}</div>
            </div>
        </div>

        <!-- Moderasi Laporan Masuk -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
                <h2 class="text-xl font-bold text-gray-800">Moderasi Laporan Barang</h2>
                <div class="flex gap-2 text-sm">
                    @foreach(['pending', 'aktif', 'selesai', 'ditolak', 'semua'] as $st)
                        <a href="{{ route('admin.dashboard', ['status' => $st]) }}"
                           class="px-3 py-1.5 rounded-md uppercase font-medium {{ $statusFilter === $st ? 'bg-red-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $st }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-600">
                            <th class="p-3">Foto</th>
                            <th class="p-3">Barang & Kategori</th>
                            <th class="p-3">Pelapor</th>
                            <th class="p-3">Lokasi & Tanggal</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi Moderasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">
                                    @if($item->foto_barang)
                                        <img src="{{ asset('storage/' . $item->foto_barang) }}" class="w-14 h-14 object-cover rounded">
                                    @else
                                        <span class="text-xs text-gray-400">No Foto</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <div class="font-bold">{{ $item->nama_barang }}</div>
                                    <div class="text-xs text-gray-500 uppercase">{{ $item->jenis_laporan }} • {{ $item->category->nama_kategori }}</div>
                                </td>
                                <td class="p-3">
                                    <div>{{ $item->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->user->no_hp }}</div>
                                </td>
                                <td class="p-3">
                                    <div>{{ $item->lokasi_kejadian }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->tanggal_kejadian }}</div>
                                </td>
                                <td class="p-3">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full uppercase
                                        {{ $item->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $item->status === 'aktif' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $item->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                        {{ $item->status === 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="p-3 flex flex-wrap gap-2">
                                    <a href="{{ route('items.show', $item) }}" class="px-2.5 py-1 bg-gray-200 hover:bg-gray-300 rounded text-xs font-medium">Lihat</a>

                                    @if($item->status === 'pending')
                                        <form method="POST" action="{{ route('admin.items.approve', $item) }}">
                                            @csrf @method('PATCH')
                                            <button class="px-2.5 py-1 bg-emerald-600 text-white rounded text-xs font-medium hover:bg-emerald-700">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.items.reject', $item) }}">
                                            @csrf @method('PATCH')
                                            <button class="px-2.5 py-1 bg-amber-600 text-white rounded text-xs font-medium hover:bg-amber-700">Reject</button>
                                        </form>
                                    @endif

                                    @if($item->status === 'aktif')
                                        <form method="POST" action="{{ route('admin.items.complete', $item) }}">
                                            @csrf @method('PATCH')
                                            <button class="px-2.5 py-1 bg-emerald-600 text-white rounded text-xs font-medium hover:bg-emerald-700">Selesai</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Hapus permanen laporan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="px-2.5 py-1 bg-red-600 text-white rounded text-xs font-medium hover:bg-red-700">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-4 text-center text-gray-500">Tidak ada data laporan pada filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $items->links() }}</div>
        </div>

        <!-- Manajemen Kategori -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Kelola Kategori Barang</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="flex gap-3 mb-4 max-w-md">
                @csrf
                <input type="text" name="nama_kategori" required placeholder="Nama kategori baru..." class="w-full rounded-md border-gray-300 text-sm">
                <button type="submit" class="px-4 py-2 bg-red-700 text-white text-sm font-medium rounded-md">Tambah</button>
            </form>

            <div class="flex flex-wrap gap-2">
                @foreach($categories as $cat)
                    <div class="flex items-center gap-2 bg-gray-100 px-3 py-1.5 rounded-full text-sm">
                        <span>{{ $cat->nama_kategori }} ({{ $cat->items_count }})</span>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 font-bold hover:text-red-800">&times;</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>