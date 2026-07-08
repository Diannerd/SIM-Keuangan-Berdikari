<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Kelas;
use App\Models\JenisPembayaran;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\LaporanPembayaranExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    /**
     * Bangun query pembayaran berdasarkan filter yang aktif.
     * Dipakai bersama oleh index() dan cetakPdf() agar konsisten.
     */
    private function buildQuery(Request $request)
    {
        return Pembayaran::query()
            ->with(['siswa.kelas', 'metodePembayaran', 'user', 'jenisPembayaran'])
            // Pencarian bebas
            ->when($request->q, function ($q) use ($request) {
                $q->where('no_kwitansi', 'like', "%{$request->q}%")
                  ->orWhereHas('siswa', fn ($sq) =>
                        $sq->where('nama', 'like', "%{$request->q}%")
                           ->orWhere('nis', 'like', "%{$request->q}%"));
            })
            // Filter status
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            // Filter kelas (lewat relasi siswa)
            ->when($request->kelas_id, fn ($q) =>
                $q->whereHas('siswa', fn ($s) => $s->where('kelas_id', $request->kelas_id)))
            // Filter tahun ajaran (lewat relasi siswa)
            ->when($request->tahun_ajaran_id, fn ($q) =>
                $q->whereHas('siswa', fn ($s) => $s->where('tahun_ajaran_id', $request->tahun_ajaran_id)))
            // Filter jenis pembayaran (relasi M:N via detail_pembayaran)
            ->when($request->jenis_id, fn ($q) =>
                $q->whereHas('jenisPembayaran', fn ($j) => $j->where('jenis_pembayaran.id', $request->jenis_id)))
            // Filter rentang tanggal
            ->when($request->dari,   fn ($q) => $q->whereDate('tanggal_bayar', '>=', $request->dari))
            ->when($request->sampai, fn ($q) => $q->whereDate('tanggal_bayar', '<=', $request->sampai));
    }

    public function index(Request $request)
    {
        $query = $this->buildQuery($request);

        // ── Ringkasan (dihitung dari hasil filter, sebelum paginasi) ──
        $totalPemasukan = (clone $query)->where('status', 'terverifikasi')->sum('total_bayar');
        $totalTransaksi = (clone $query)->count();
        $totalSiswa     = (clone $query)->distinct('siswa_id')->count('siswa_id');

        // ── Data grafik: pemasukan per bulan (terverifikasi) ──
        // Dihitung di PHP agar aman untuk MySQL maupun SQLite
        $grouped = (clone $query)->where('status', 'terverifikasi')
            ->get(['tanggal_bayar', 'total_bayar'])
            ->groupBy(fn ($p) => optional($p->tanggal_bayar)->format('Y-m'))
            ->map(fn ($g) => $g->sum('total_bayar'))
            ->sortKeys();

        $chartLabels = $grouped->keys()->map(function ($ym) {
            [$y, $m] = explode('-', $ym);
            return \Carbon\Carbon::createFromDate($y, $m, 1)->translatedFormat('M Y');
        })->values();
        $chartData = $grouped->values();

        // ── Data tabel (paginasi) ──
        $pembayaran = $query->latest('tanggal_bayar')->paginate(20)->withQueryString();

        return view('laporan.index', [
            'pembayaran'      => $pembayaran,
            'totalPemasukan'  => $totalPemasukan,
            'totalTransaksi'  => $totalTransaksi,
            'totalSiswa'      => $totalSiswa,
            'chartLabels'     => $chartLabels,
            'chartData'       => $chartData,
            // opsi filter
            'daftarKelas'     => Kelas::orderBy('nama_kelas')->get(),
            'daftarJenis'     => JenisPembayaran::orderBy('nama')->get(),
            'daftarTahun'     => TahunAjaran::orderByDesc('nama')->get(),
            'filters'         => $request->only(['q','status','kelas_id','tahun_ajaran_id','jenis_id','dari','sampai']),
        ]);
    }

    public function cetakPdf(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang diizinkan mengunduh laporan.');
        }

        $pembayaran = $this->buildQuery($request)->latest('tanggal_bayar')->get();

        $totalPemasukan = $pembayaran->where('status', 'terverifikasi')->sum('total_bayar');
        $totalTransaksi = $pembayaran->count();

        $pdf = Pdf::loadView('laporan.cetak', [
            'pembayaran'     => $pembayaran,
            'totalPemasukan' => $totalPemasukan,
            'totalTransaksi' => $totalTransaksi,
            'filters'        => $request->only(['dari','sampai']),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-pembayaran-' . now()->format('Ymd-His') . '.pdf');
    }

    public function cetakExcel(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang diizinkan mengunduh laporan.');
        }

        return Excel::download(
            new LaporanPembayaranExport($request),
            'laporan-pembayaran-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
