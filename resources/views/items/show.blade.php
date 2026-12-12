<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-100 text-emerald-800 rounded-lg">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-100 text-red-800 rounded-lg">{{ session('error') }}</div>
        @endif

        <!-- Kartu Detail Barang -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            @if($item->foto_barang)
                <img src="{{ asset('storage/' . $item->foto_barang) }}" alt="{{ $item->nama_barang }}" class="w-full max-h-96 object-contain bg-gray-100">
            @endif

            <div class="p-6">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 text-xs font-bold uppercase rounded-full text-white {{ $item->jenis_laporan === 'hilang' ? 'bg-red-600' : 'bg-emerald-600' }}">
                        Barang {{ $item->jenis_laporan }}
                    </span>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                        {{ $item->category->nama_kategori }}
                    </span>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 uppercase">
                        Status: {{ $item->status }}
                    </span>
                </div>

                <h1 class="text-2xl font-bold text-gray-900">{{ $item->nama_barang }}</h1>
                <p class="text-gray-700 mt-3 whitespace-pre-line">{{ $item->deskripsi }}</p>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-gray-50 rounded-lg text-sm">
                    <div><span class="text-gray-500 block">Lokasi Kejadian</span><strong>{{ $item->lokasi_kejadian }}</strong></div>
                    <div><span class="text-gray-500 block">Tanggal Kejadian</span><strong>{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d M Y') }}</strong></div>
                    <div><span class="text-gray-500 block">Pelapor</span><strong>{{ $item->user->name }}</strong></div>
                </div>
            </div>
        </div>

        <!-- Bagian Interaksi Klaim -->
        @auth
            @if(Auth::id() === $item->user_id)
                <!-- Tampilan untuk Pemilik Laporan: Daftar Pengajuan Klaim Masuk -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Daftar Pengajuan Klaim / Konfirmasi Masuk ({{ $item->claims->count() }})</h3>

                    @forelse($item->claims as $claim)
                        <div class="border rounded-lg p-4 mb-3 flex flex-col md:flex-row justify-between gap-4">
                            <div>
                                <div class="font-bold text-gray-800">{{ $claim->user->name }}
                                    <span class="text-xs ml-2 px-2 py-0.5 rounded uppercase bg-gray-200">{{ $claim->status_klaim }}</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">{{ $claim->bukti_kepemilikan }}</p>
                                @if($claim->foto_bukti)
                                    <a href="{{ asset('storage/' . $claim->foto_bukti) }}" target="_blank" class="text-xs text-blue-600 underline mt-1 inline-block">Lihat Foto Bukti</a>
                                @endif
                                @if($claim->status_klaim === 'disetujui')
                                    <div class="mt-2 text-sm text-emerald-700 font-semibold">
                                        📱 Kontak WhatsApp: {{ $claim->user->no_hp ?? 'Tidak tersedia' }}
                                    </div>
                                @endif
                            </div>

                            @if($claim->status_klaim === 'menunggu')
                                <div class="flex items-start gap-2">
                                    <form method="POST" action="{{ route('claims.approve', $claim) }}">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1.5 bg-emerald-600 text-white text-sm rounded hover:bg-emerald-700">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('claims.reject', $claim) }}">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1.5 bg-red-600 text-white text-sm rounded hover:bg-red-700">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada pengguna yang mengajukan klaim/informasi untuk barang ini.</p>
                    @endforelse
                </div>
            @elseif(Auth::user()->role === 'user' && $item->status === 'aktif')
                <!-- Form Pengajuan Klaim untuk Pengguna Lain -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">
                        {{ $item->jenis_laporan === 'temuan' ? 'Klaim Barang Milik Anda' : 'Konfirmasi Penemuan Barang Ini' }}
                    </h3>
                    <p class="text-sm text-gray-500 mb-4">Sertakan ciri spesifik atau bukti kepemilikan agar pelapor dapat memverifikasi Anda.</p>

                    <form method="POST" action="{{ route('claims.store', $item) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Bukti / Keterangan Verifikasi</label>
                            <textarea name="bukti_kepemilikan" rows="3" required placeholder="Jelaskan ciri khusus isi dompet, wallpaper HP, stiker laptop, dll..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"></textarea>
                            <x-input-error :messages="$errors->get('bukti_kepemilikan')" class="mt-1" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Foto Bukti Pendukung (Opsional)</label>
                            <input type="file" name="foto_bukti" accept="image/*" class="mt-1 block w-full text-sm text-gray-500">
                        </div>

                        <button type="submit" class="px-5 py-2 bg-red-700 text-white font-semibold rounded-md hover:bg-red-800">
                            Kirim Pengajuan Klaim
                        </button>
                    </form>
                </div>
            @endif
        @else
            <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg text-sm text-yellow-800">
                Silakan <a href="{{ route('login') }}" class="font-bold underline">Login</a> terlebih dahulu untuk mengklaim atau menghubungi pelapor barang ini.
            </div>
        @endauth
    </div>
</x-app-layout>