<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClaimController extends Controller
{
    // Mengajukan Klaim atas Barang
    public function store(Request $request, Item $item)
    {
        if ($item->user_id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengklaim laporan milik Anda sendiri.');
        }

        if ($item->status !== 'aktif') {
            return back()->with('error', 'Laporan ini sudah tidak aktif atau telah selesai.');
        }

        // Cegah pengajuan klaim ganda oleh user yang sama pada barang yang sama
        $alreadyClaimed = Claim::where('item_id', $item->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyClaimed) {
            return back()->with('error', 'Anda sudah mengajukan klaim untuk barang ini.');
        }

        $validated = $request->validate([
            'bukti_kepemilikan' => 'required|string|min:10',
            'foto_bukti'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_bukti')) {
            $validated['foto_bukti'] = $request->file('foto_bukti')->store('claims', 'public');
        }

        $validated['item_id'] = $item->id;
        $validated['user_id'] = Auth::id();
        $validated['status_klaim'] = 'menunggu';

        Claim::create($validated);

        return back()->with('success', 'Pengajuan klaim terkirim! Pemilik laporan akan memverifikasi bukti Anda.');
    }

    // Pemilik Laporan Menyetujui Klaim (Membuka akses kontak WhatsApp/HP)
    public function approve(Claim $claim)
    {
        if ($claim->item->user_id !== Auth::id()) {
            abort(403);
        }

        $claim->update(['status_klaim' => 'disetujui']);

        return back()->with('success', 'Klaim disetujui! Kontak WhatsApp pengklaim kini terbuka untuk serah terima.');
    }

    // Pemilik Laporan Menolak Klaim
    public function reject(Claim $claim)
    {
        if ($claim->item->user_id !== Auth::id()) {
            abort(403);
        }

        $claim->update(['status_klaim' => 'ditolak']);

        return back()->with('info', 'Pengajuan klaim ditolak.');
    }
}