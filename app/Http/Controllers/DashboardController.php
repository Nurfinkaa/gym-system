<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_member'         => Member::count(),
            'pengunjung_hari_ini'  => 0, // diisi setelah modul Pengunjung dibuat
            'total_transaksi'      => 0, // diisi setelah modul Transaksi dibuat
            'kelas_aktif'          => 0, // diisi setelah modul Kelas dibuat
            'total_stok'           => 0, // diisi setelah modul Stok dibuat
            'pendapatan_bulan_ini' => 0, // diisi setelah modul Transaksi dibuat
        ];

        // Data dummy grafik member baru per bulan (6 bulan terakhir)
        // — nanti diganti query asli setelah semua modul jadi.
        $labelsBulan = collect(range(5, 0))->map(
            fn ($i) => Carbon::now()->subMonths($i)->translatedFormat('M Y')
        );

        $memberBaruPerBulan = $labelsBulan->map(
            fn ($label, $i) => Member::whereYear('tanggal_daftar', Carbon::now()->subMonths(5 - $i)->year)
                ->whereMonth('tanggal_daftar', Carbon::now()->subMonths(5 - $i)->month)
                ->count()
        );

        return view('dashboard.index', [
            'stats'              => $stats,
            'chartLabels'        => $labelsBulan,
            'memberBaruPerBulan' => $memberBaruPerBulan,
        ]);
    }
}
