<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\JenisPembayaran;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== Kartu Statistik =====
        $totalSiswa = Siswa::where('status', 'aktif')->count();

        $totalPemasukan = Pembayaran::terverifikasi()->sum('total_bayar');

        $pemasukanBulanIni = Pembayaran::terverifikasi()
            ->whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('total_bayar');

        $tagihanBelumLunas = Tagihan::belumLunas()->count();
        $nominalTunggakan  = Tagihan::belumLunas()->sum('nominal');

        $pembayaranPending = Pembayaran::where('status', 'pending')->count();

        // ===== Grafik 1: Tren pemasukan 6 bulan terakhir =====
        $labelsTren = [];
        $dataTren   = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $labelsTren[] = $bulan->translatedFormat('M Y');

            $dataTren[] = (float) Pembayaran::terverifikasi()
                ->whereMonth('tanggal_bayar', $bulan->month)
                ->whereYear('tanggal_bayar', $bulan->year)
                ->sum('total_bayar');
        }

        // ===== Grafik 2: Komposisi pemasukan per jenis pembayaran =====
        $komposisi = JenisPembayaran::query()
            ->select('jenis_pembayaran.nama')
            ->selectRaw('COALESCE(SUM(detail_pembayaran.jumlah), 0) as total')
            ->leftJoin('detail_pembayaran', 'jenis_pembayaran.id', '=', 'detail_pembayaran.jenis_pembayaran_id')
            ->leftJoin('pembayaran', function ($join) {
                $join->on('detail_pembayaran.pembayaran_id', '=', 'pembayaran.id')
                     ->where('pembayaran.status', '=', 'terverifikasi');
            })
            ->groupBy('jenis_pembayaran.id', 'jenis_pembayaran.nama')
            ->having('total', '>', 0)
            ->orderByDesc('total')
            ->get();

        $labelsKomposisi = $komposisi->pluck('nama');
        $dataKomposisi   = $komposisi->pluck('total')->map(fn ($v) => (float) $v);

        // ===== Pembayaran terbaru — maksimal 6 baris =====
        $pembayaranTerbaru = Pembayaran::with(['siswa', 'metodePembayaran'])
            ->latest('tanggal_bayar')
            ->take(6)
            ->get();

        return view('dashboard.index', compact(
            'totalSiswa',
            'totalPemasukan',
            'pemasukanBulanIni',
            'tagihanBelumLunas',
            'nominalTunggakan',
            'pembayaranPending',
            'labelsTren',
            'dataTren',
            'labelsKomposisi',
            'dataKomposisi',
            'pembayaranTerbaru'
        ));
    }
}
