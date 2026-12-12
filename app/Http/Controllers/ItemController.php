<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    // Papan Laporan Publik + Pencarian & Filter
    public function index(Request $request)
    {
        $query = Item::with(['category', 'user'])
            ->where('status', 'aktif')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('lokasi_kejadian', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('jenis_laporan')) {
            $query->where('jenis_laporan', $request->jenis_laporan);
        }

        $items = $query->paginate(9)->withQueryString();
        $categories = Category::all();

        return view('items.index', compact('items', 'categories'));
    }

    // Form Buat Laporan Baru
    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    // Simpan Laporan Baru (Status otomatis 'pending' menunggu moderasi Admin)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'jenis_laporan'    => 'required|in:hilang,temuan',
            'nama_barang'      => 'required|string|max:255',
            'deskripsi'        => 'required|string',
            'lokasi_kejadian'  => 'required|string|max:255',
            'tanggal_kejadian' => 'required|date',
            'foto_barang'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_barang')) {
            $validated['foto_barang'] = $request->file('foto_barang')->store('items', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        Item::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi Admin kampus.');
    }

    // Halaman Detail Barang & Daftar Klaim Masuk
    public function show(Item $item)
    {
        // Cegah publik melihat laporan yang masih pending/ditolak kecuali pemilik & admin
        if ($item->status !== 'aktif' && $item->status !== 'selesai') {
            if (!Auth::check() || (Auth::id() !== $item->user_id && Auth::user()->role !== 'admin')) {
                abort(404);
            }
        }

        $item->load(['category', 'user', 'claims.user']);
        return view('items.show', compact('item'));
    }

    // Riwayat Laporan & Klaim User (Halaman Dashboard User)
    public function myReports()
    {
        $myItems = Item::with(['category', 'claims'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $myClaims = Auth::user()->claims()
            ->with('item.user')
            ->latest()
            ->get();

        return view('dashboard', compact('myItems', 'myClaims'));
    }

    // Tandai Barang Sudah Kembali (Status berubah menjadi 'selesai')
    public function markAsComplete(Item $item)
    {
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        $item->update(['status' => 'selesai']);

        return back()->with('success', 'Status laporan diperbarui menjadi Selesai. Terima kasih!');
    }
}