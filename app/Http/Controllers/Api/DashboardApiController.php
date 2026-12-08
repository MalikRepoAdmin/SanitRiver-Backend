<?php

namespace App\Http\Controllers\Api;

// Import Controller utama dengan path lengkap agar tidak memicu "Problems 1" di VS Code
use App\Http\Controllers\Controller;
use App\Models\Sungai;
use App\Models\LaporanSungai;
use App\Models\User;

class DashboardApiController extends Controller
{
    /**
     * Return summary statistics for the homepage.
     */
    public function getSummary()
    {
        return response()->json([
            'status'  => true,
            'message' => 'Statistik ringkasan dashboard berhasil dimuat.',
            'data'    => [
                'total_sungai'  => Sungai::count(),
                'total_laporan' => LaporanSungai::count(),
                'total_user' => User::count()
            ]
        ], 200);
    }

    public function getSummaryAdmin()
    {
        return response()->json([
            'status'  => true,
            'message' => 'Statistik ringkasan dashboard admin berhasil dimuat.',
            'data'    => [
                'total_sungai'  => Sungai::count(),
                'total_laporan' => LaporanSungai::where('status', 'Tercemar')->count(),
                'total_user' => User::count()
            ]
        ], 200);
    }
}
