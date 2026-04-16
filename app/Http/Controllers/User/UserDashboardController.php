<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        // ===== Statistik Barang Hilang Berdasarkan lost_date =====
        $lost = DB::table('losts')
            ->where('user_id', $userId)
            ->selectRaw('DATE_FORMAT(lost_date, "%b") as month, COUNT(*) as total')
            ->groupByRaw('DATE_FORMAT(lost_date, "%b")')
            ->orderByRaw('MIN(lost_date)')
            ->pluck('total', 'month')
            ->toArray();

        // ===== Statistik Barang Ditemukan Berdasarkan found_date =====
        $found = DB::table('founds')
            ->where('user_id', $userId)
            ->selectRaw('DATE_FORMAT(found_date, "%b") as month, COUNT(*) as total')
            ->groupByRaw('DATE_FORMAT(found_date, "%b")')
            ->orderByRaw('MIN(found_date)')
            ->pluck('total', 'month')
            ->toArray();


        // ===== Menyatukan Bulan agar Grafik Selalu Sinkron =====
        $months      = array_unique(array_merge(array_keys($lost), array_keys($found)));
        sort($months);

        $lostData    = array_map(fn($m) => $lost[$m]  ?? 0, $months);
        $foundData   = array_map(fn($m) => $found[$m] ?? 0, $months);

        return view('user.dashboard', compact('months','lostData','foundData'));
    }
}
