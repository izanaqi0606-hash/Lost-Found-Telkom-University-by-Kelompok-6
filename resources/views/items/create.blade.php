<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-1">Buat Laporan Barang</h2>
            <p class="text-sm text-gray-500 mb-6">Laporan akan diverifikasi oleh Admin kampus sebelum diterbitkan ke papan publik.</p>

            <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Laporan</label>
                        <select name="jenis_laporan" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="hilang" {{ old('jenis_laporan') == 'hilang' ? 'selected' : '' }}>Kehilangan Barang</option>
                            <option value="temuan" {{ old('jenis_laporan') == 'temuan' ? 'selected' : '' }}>Menemukan Barang</option>
                        </select>
                        <x-input-error :messages="$errors->get('jenis_laporan')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori Barang</label>
                        <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required placeholder="Contoh: KTM a.n. Budi / Tumbler Corkcicle Hitam" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                    <x-input-error :messages="$errors->get('nama_barang')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Lokasi Kejadian</label>
                        <input type="text" name="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" required placeholder="Contoh: Gedung TULT Lt. 5 / Kantin Asrama" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                        <x-input-error :messages="$errors->get('lokasi_kejadian')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Kejadian</label>
                        <input type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', date('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                        <x-input-error :messages="$errors->get('tanggal_kejadian')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Deskripsi Detail Barang</label>
                    <textarea name="deskripsi" rows="4" required placeholder="Jelaskan warna, merk, ciri khusus, atau kronologi singkat..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">{{ old('deskripsi') }}</textarea>
                    <x-input-error :messages="$errors->get('deskripsi')" class="mt-1" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Foto Barang (Opsional, Maks. 2MB)</label>
                    <input type="file" name="foto_barang" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                    <x-input-error :messages="$errors->get('foto_barang')" class="mt-1" />
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-red-700 text-white font-semibold rounded-md hover:bg-red-800">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>