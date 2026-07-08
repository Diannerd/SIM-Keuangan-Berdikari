<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\MetodePembayaran;
use App\Models\JenisPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $pembayaran = Pembayaran::with(['siswa.kelas', 'metodePembayaran', 'user'])
            ->when($search, function ($q) use ($search) {
                $q->where('no_kwitansi', 'like', "%{$search}%")
                  ->orWhereHas('siswa', fn ($sq) =>
                        $sq->where('nama', 'like', "%{$search}%")
                           ->orWhere('nis', 'like', "%{$search}%")
                    );
            })
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest('tanggal_bayar')
            ->paginate(15)
            ->withQueryString();

        return view('pembayaran.index', compact('pembayaran', 'search'));
    }

    public function create()
    {
        return view('pembayaran.create', [
            'daftarSiswa' => Siswa::with('kelas')->where('status', 'aktif')->orderBy('nama')->get(),
            'metodeGroup' => MetodePembayaran::orderBy('kategori')->orderBy('nama')
                                ->get()
                                ->groupBy('kategori'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id'             => 'required|exists:siswa,id',
            'metode_pembayaran_id' => 'required|exists:metode_pembayaran,id',
            'tanggal_bayar'        => 'required|date',
            'tagihan_ids'          => 'required|array|min:1',
            'tagihan_ids.*'        => 'exists:tagihan,id',
            'bukti_bayar'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'tagihan_ids.required' => 'Pilih minimal satu tagihan yang akan dibayar.',
        ]);

        $pembayaran = DB::transaction(function () use ($data, $request) {

            // Ambil tagihan yang dipilih & pastikan semuanya milik siswa yang sama
            $tagihanList = Tagihan::with('jenisPembayaran')
                ->whereIn('id', $data['tagihan_ids'])
                ->where('siswa_id', $data['siswa_id'])
                ->where('status', 'belum_lunas')
                ->get();

            if ($tagihanList->isEmpty()) {
                abort(422, 'Tagihan tidak valid atau sudah lunas.');
            }

            $total = $tagihanList->sum('nominal');

            // Generate nomor kwitansi unik: KW-YYYYMMDD-XXXX
            $noKwitansi = 'KW-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            // Upload bukti bayar (opsional)
            $buktiPath = null;
            if ($request->hasFile('bukti_bayar')) {
                $buktiPath = $request->file('bukti_bayar')->store('bukti-bayar', 'public');
            }

            // Data QR: URL verifikasi publik
            $qrData = route('pembayaran.verifikasi', $noKwitansi);

            // Simpan QR sebagai SVG (tidak butuh imagick/GD)
            $qrPath = 'qrcodes/' . $noKwitansi . '.svg';
            Storage::disk('public')->put(
                $qrPath,
                QrCode::format('svg')->size(200)->margin(1)->generate($qrData)
            );

            // Buat pembayaran
            $bayar = Pembayaran::create([
                'siswa_id'             => $data['siswa_id'],
                'user_id'              => auth()->id(),
                'metode_pembayaran_id' => $data['metode_pembayaran_id'],
                'no_kwitansi'          => $noKwitansi,
                'tanggal_bayar'        => $data['tanggal_bayar'],
                'total_bayar'          => $total,
                'bukti_bayar'          => $buktiPath,
                'qr_code'              => $qrPath,
                'status'               => 'terverifikasi',
            ]);

            // Simpan detail per jenis pembayaran (pivot Many-to-Many)
            foreach ($tagihanList as $t) {
                $bayar->jenisPembayaran()->attach($t->jenis_pembayaran_id, [
                    'jumlah' => $t->nominal,
                ]);
            }

            // Tandai tagihan menjadi lunas
            Tagihan::whereIn('id', $tagihanList->pluck('id'))->update(['status' => 'lunas']);

            return $bayar;
        });

        activity()->causedBy(auth()->user())
            ->log("Input pembayaran {$pembayaran->no_kwitansi} — Rp " . number_format($pembayaran->total_bayar, 0, ',', '.'));

        // --- NOTIFIKASI WHATSAPP GATEWAY ---
        $pembayaran->load('siswa');
        $noOrtu = $pembayaran->siswa->no_telp_ortu;

        if ($noOrtu) {
            $pesan = "*BERDIKARI SCHOOL*\n"
                . "Pembayaran Berhasil Diterima ✅\n\n"
                . "Nama Siswa : *{$pembayaran->siswa->nama}*\n"
                . "No. Kwitansi: {$pembayaran->no_kwitansi}\n"
                . "Total Bayar : Rp " . number_format($pembayaran->total_bayar, 0, ',', '.') . "\n"
                . "Tanggal     : " . $pembayaran->tanggal_bayar->translatedFormat('d F Y') . "\n\n"
                . "Verifikasi Keaslian Kwitansi:\n"
                . route('pembayaran.verifikasi', $pembayaran->no_kwitansi) . "\n\n"
                . "Terima kasih telah melakukan pembayaran tepat waktu. Simpan pesan ini sebagai bukti sah.";

            \App\Services\WhatsAppService::kirim($noOrtu, $pesan);
        }

        return redirect()->route('pembayaran.index')
            ->with('success', "Pembayaran {$pembayaran->no_kwitansi} berhasil disimpan.");
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['siswa.kelas', 'metodePembayaran', 'user', 'jenisPembayaran']);
        return view('pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran)
    {
        // Untuk kesederhanaan, edit hanya mengubah status/metode. Detail tagihan tidak diubah.
        return view('pembayaran.edit', [
            'pembayaran'  => $pembayaran,
            'metodeGroup' => MetodePembayaran::orderBy('kategori')->orderBy('nama')
                                ->get()->groupBy('kategori'),
        ]);
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'metode_pembayaran_id' => 'required|exists:metode_pembayaran,id',
            'status'               => 'required|in:pending,terverifikasi,dibatalkan',
        ]);

        // Jika status berubah menjadi dibatalkan, kembalikan tagihan ke belum_lunas
        DB::transaction(function () use ($pembayaran, $data) {
            $statusLama = $pembayaran->status;
            $pembayaran->update($data);

            if ($statusLama !== 'dibatalkan' && $data['status'] === 'dibatalkan') {
                // Cari tagihan yang cocok (siswa & jenis yang sama) untuk dikembalikan
                $jenisIds = $pembayaran->jenisPembayaran->pluck('id');
                Tagihan::where('siswa_id', $pembayaran->siswa_id)
                    ->whereIn('jenis_pembayaran_id', $jenisIds)
                    ->where('status', 'lunas')
                    ->update(['status' => 'belum_lunas']);
            }
        });

        activity()->causedBy(auth()->user())
            ->log("Memperbarui pembayaran {$pembayaran->no_kwitansi} — status: {$pembayaran->status}");

        return redirect()->route('pembayaran.index')
            ->with('success', "Pembayaran {$pembayaran->no_kwitansi} berhasil diperbarui.");
    }

    public function destroy(Pembayaran $pembayaran)
    {
        DB::transaction(function () use ($pembayaran) {
            // Kembalikan tagihan menjadi belum_lunas
            $jenisIds = $pembayaran->jenisPembayaran->pluck('id');
            Tagihan::where('siswa_id', $pembayaran->siswa_id)
                ->whereIn('jenis_pembayaran_id', $jenisIds)
                ->where('status', 'lunas')
                ->update(['status' => 'belum_lunas']);

            // Hapus file terkait
            if ($pembayaran->bukti_bayar && Storage::disk('public')->exists($pembayaran->bukti_bayar)) {
                Storage::disk('public')->delete($pembayaran->bukti_bayar);
            }
            if ($pembayaran->qr_code && Storage::disk('public')->exists($pembayaran->qr_code)) {
                Storage::disk('public')->delete($pembayaran->qr_code);
            }

            $pembayaran->jenisPembayaran()->detach();
            $pembayaran->delete();
        });

        activity()->causedBy(auth()->user())
            ->log("Menghapus pembayaran {$pembayaran->no_kwitansi}");

        return redirect()->route('pembayaran.index')
            ->with('success', "Pembayaran {$pembayaran->no_kwitansi} berhasil dihapus.");
    }

    // ===== Cetak Kwitansi PDF =====
    public function kwitansi(Pembayaran $pembayaran)
    {
        $pembayaran->load(['siswa.kelas', 'metodePembayaran', 'user', 'jenisPembayaran']);

        $pdf = Pdf::loadView('pembayaran.kwitansi', compact('pembayaran'))
            ->setPaper('a5', 'portrait');

        return $pdf->stream("kwitansi-{$pembayaran->no_kwitansi}.pdf");
    }

    // ===== Endpoint JSON: daftar tagihan belum lunas per siswa =====
    // Dipakai oleh JavaScript di halaman create untuk load dinamis
    public function tagihanSiswa(Siswa $siswa)
    {
        $tagihan = Tagihan::with(['jenisPembayaran', 'tahunAjaran'])
            ->where('siswa_id', $siswa->id)
            ->where('status', 'belum_lunas')
            ->orderBy('jatuh_tempo')
            ->get();

        return response()->json([
            'data' => $tagihan->map(function ($item) {
                return [
                    'id'               => $item->id,
                    'siswa_id'         => $item->siswa_id,
                    'jenis_pembayaran' => $item->jenisPembayaran->nama ?? null,
                    'periode_bulan'    => $item->periode_bulan,
                    'nominal'          => (float) $item->nominal,
                    'jatuh_tempo'      => $item->jatuh_tempo?->format('Y-m-d'),
                    'terlambat'        => $item->jatuh_tempo && $item->jatuh_tempo->isPast(),
                ];
            }),
        ]);
    }

    // ===== Halaman verifikasi kwitansi (dipanggil via QR scan) =====
    public function verifikasi($no_kwitansi)
    {
        $pembayaran = Pembayaran::with(['siswa.kelas', 'metodePembayaran', 'jenisPembayaran'])
            ->where('no_kwitansi', $no_kwitansi)
            ->first();

        return view('pembayaran.verifikasi', compact('pembayaran', 'no_kwitansi'));
    }
}
