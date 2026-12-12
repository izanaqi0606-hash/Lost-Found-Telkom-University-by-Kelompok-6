<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Dashboard Utama Admin & Daftar Moderasi Laporan
    public function dashboard(Request $request)
    {
        $stats = [
            'pending' => Item::where('status', 'pending')->count(),
            'aktif'   => Item::where('status', 'aktif')->count(),
            'selesai' => Item::where('status', 'selesai')->count(),
            'users'   => User::where('role', 'user')->count(),
        ];

        $statusFilter = $request->get('status', 'pending');

        $items = Item::with(['user', 'category'])
            ->when($statusFilter !== 'semua', function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::withCount('items')->get();

        return view('admin.dashboard', compact('stats', 'items', 'categories', 'statusFilter'));
    }

    // Setujui Laporan -> Terbit ke Papan Publik ('aktif')
    public function approveItem(Item $item)
    {
        $item->update(['status' => 'aktif']);
        return back()->with('success', "Laporan '{$item->nama_barang}' telah diverifikasi dan tayang di papan publik.");
    }

    // Tolak Laporan ('ditolak')
    public function rejectItem(Item $item)
    {
        $item->update(['status' => 'ditolak']);
        return back()->with('info', "Laporan '{$item->nama_barang}' telah ditolak.");
    }

    // ---> TAMBAHKAN METHOD INI: Tandai Barang Sudah Ditemui / Selesai ('selesai') <---
   public function completeItem(Item $item)
{
    $item->update(['status' => 'selesai']);
    return redirect()->route('admin.dashboard', ['status' => 'selesai'])
        ->with('success', "Laporan '{$item->nama_barang}' telah ditandai Selesai.");
}

    // Hapus Laporan Permanen beserta Fotonya
    public function destroyItem(Item $item)
    {
        if ($item->foto_barang) {
            Storage::disk('public')->delete($item->foto_barang);
        }
        $item->delete();

        return back()->with('success', 'Laporan berhasil dihapus permanen.');
    }

    // Tambah Kategori Baru
    public function storeCategory(Request $request)
    {
        $request->validate(['nama_kategori' => 'required|string|max:100|unique:categories,nama_kategori']);
        Category::create(['nama_kategori' => $request->nama_kategori]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    // Hapus Kategori
    public function destroyCategory(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}