<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lost;
use App\Models\UserNotification;

class AdminLostController extends Controller
{
    // Tampilkan daftar kehilangan
    public function index()
    {
        $losts = Lost::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.lost.index', compact('losts'));
    }

    // Accept laporan kehilangan
    public function accept($id)
    {
        $lost         = Lost::findOrFail($id);
        $lost->status = 'accepted';
        $lost->save();

        // Kirim notifikasi ke user terkait

        UserNotification::create([
            'user_id' => $lost->user_id,
            'title'   => 'Laporan Kehilangan Diterima',
            'message' => "Barang \"{$lost->item_name}\" telah berhasil diterima dan diverifikasi oleh pihak admin. Silakan segera melakukan pengambilan barang di ruang administrasi layanan Lost & Found.",
        ]);

        return back()->with('success', 'Laporan berhasil diterima!');
    }

    // Reject/Delete laporan
    public function reject($id)
    {
        $lost = Lost::findOrFail($id);
        $lost->delete();

        return back()->with('success', 'Laporan berhasil dihapus!');
    }
}
