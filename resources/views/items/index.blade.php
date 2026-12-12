<x-app-layout>
    <div class="bg-red-700 text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold">Lost & Found Telkom University</h1>
                <p class="text-red-100 mt-1">Platform terpusat pelaporan dan pengembalian barang hilang civitas akademika.</p>
            </div>
            @auth
                @if(Auth::user()->role === 'user')
                    <a href="{{ route('items.create') }}" class="bg-white text-red-700 font-semibold px-5 py-2.5 rounded-lg shadow hover:bg-gray-100 transition">
                        + Laporkan Barang Hilang / Temuan
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="bg-white text-red-700 font-semibold px-5 py-2.5 rounded-lg shadow hover:bg-gray-100 transition">
                    Login untuk Melapor
                </a>
            @endauth
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Form Filter & Pencarian -->
        <form method="GET" action="{{ route('home') }}" class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang / lokasi..." class="rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">

            <select name="jenis_laporan" class="rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                <option value="">Semua Jenis Laporan</option>
                <option value="hilang" {{ request('jenis_laporan') == 'hilang' ? 'selected' : '' }}>Barang Hilang</option>
                <option value="temuan" {{ request('jenis_laporan') == 'temuan' ? 'selected' : '' }}>Barang Temuan</option>
            </select>

            <select name="category_id" class="rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="w-full bg-red-700 text-white font-medium px-4 py-2 rounded-md hover:bg-red-800">Filter</button>
                <a href="{{ route('home') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Reset</a>
            </div>
        </form>

        <!-- Daftar Kartu Barang -->
        @if($items->isEmpty())
            <div class="bg-white p-12 text-center rounded-lg border border-gray-200 text-gray-500">
                Belum ada laporan barang aktif yang sesuai dengan pencarian.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($items as $item)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="h-48 bg-gray-100 relative">
                                @if($item->foto_barang)
                                    <img src="{{ asset('storage/' . $item->foto_barang) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tidak ada foto</div>
                                @endif
                                <span class="absolute top-3 left-3 px-3 py-1 text-xs font-bold uppercase rounded-full text-white {{ $item->jenis_laporan === 'hilang' ? 'bg-red-600' : 'bg-emerald-600' }}">
                                    {{ $item->jenis_laporan }}
                                </span>
                            </div>

                            <div class="p-4">
                                <span class="text-xs text-gray-500 font-medium">{{ $item->category->nama_kategori }}</span>
                                <h2 class="text-lg font-bold text-gray-800 mt-1">{{ $item->nama_barang }}</h2>
                                <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $item->deskripsi }}</p>
                                <div class="mt-3 text-xs text-gray-500 space-y-1">
                                    <div>📍 <strong>Lokasi:</strong> {{ $item->lokasi_kejadian }}</div>
                                    <div>📅 <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d M Y') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                            <span class="text-xs text-gray-500">Oleh: {{ $item->user->name }}</span>
                            <a href="{{ route('items.show', $item) }}" class="text-sm font-semibold text-red-700 hover:underline">Lihat Detail &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</x-app-layout>