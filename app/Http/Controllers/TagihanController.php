<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\JenisPembayaran;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $tagihan = Tagihan::with(['siswa.kelas', 'jenisPembayaran', 'tahunAjaran'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('siswa', function ($sq) use ($search) {
                    $sq->where('nama', 'like', "%{$search}%")
                       ->orWhere('nis', 'like', "%{$search}%");
                })->orWhereHas('jenisPembayaran', fn ($sq) => $sq->where('nama', 'like', "%{$search}%"));
            })
            ->when($request->kelas_id, fn ($q) => $q->whereHas('siswa', fn ($sq) => $sq->where('kelas_id', $request->kelas_id)))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->jenis_id, fn ($q) => $q->where('jenis_pembayaran_id', $request->jenis_id))
            ->when($request->periode, fn ($q) => $q->where('periode_bulan', $request->periode))
            ->latest('jatuh_tempo')
            ->paginate(15)
            ->withQueryString();

        $daftarKelas  = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $daftarJenis  = JenisPembayaran::orderBy('nama')->get();

        return view('tagihan.index', compact('tagihan', 'daftarKelas', 'daftarJenis', 'search'));
    }

    public function create()
    {
        return view('tagihan.create', [
            'daftarSiswa'         => Siswa::with('kelas')->where('status', 'aktif')->orderBy('nama')->get(),
            'daftarJenis'         => JenisPembayaran::orderBy('nama')->get(),
            'daftarTahunAjaran'   => TahunAjaran::latest('tanggal_mulai')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id'            => 'required|exists:siswa,id',
            'jenis_pembayaran_id' => 'required|exists:jenis_pembayaran,id',
            'tahun_ajaran_id'     => 'required|exists:tahun_ajaran,id',
            'periode_bulan'       => 'required|string|max:7',       // format YYYY-MM
            'nominal'             => 'required|numeric|min:0',
            'jatuh_tempo'         => 'required|date',
            'status'              => 'required|in:belum_lunas,lunas',
        ]);

        // Hindari duplikat: satu siswa tidak boleh punya tagihan yang sama
        $exists = Tagihan::where('siswa_id', $data['siswa_id'])
            ->where('jenis_pembayaran_id', $data['jenis_pembayaran_id'])
            ->where('periode_bulan', $data['periode_bulan'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Tagihan untuk siswa, jenis, dan periode yang sama sudah ada.')
                ->withInput();
        }

        $tagihan = Tagihan::create($data);

        activity()->causedBy(auth()->user())
            ->log("Menambah tagihan: {$tagihan->siswa->nama} — {$tagihan->jenisPembayaran->nama} periode {$tagihan->periode_bulan}");

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil ditambahkan.');
    }

    public function edit(Tagihan $tagihan)
    {
        return view('tagihan.edit', [
            'tagihan'             => $tagihan,
            'daftarSiswa'         => Siswa::with('kelas')->where('status', 'aktif')->orderBy('nama')->get(),
            'daftarJenis'         => JenisPembayaran::orderBy('nama')->get(),
            'daftarTahunAjaran'   => TahunAjaran::latest('tanggal_mulai')->get(),
        ]);
    }

    public function update(Request $request, Tagihan $tagihan)
    {
        $data = $request->validate([
            'siswa_id'            => 'required|exists:siswa,id',
            'jenis_pembayaran_id' => 'required|exists:jenis_pembayaran,id',
            'tahun_ajaran_id'     => 'required|exists:tahun_ajaran,id',
            'periode_bulan'       => 'required|string|max:7',
            'nominal'             => 'required|numeric|min:0',
            'jatuh_tempo'         => 'required|date',
            'status'              => 'required|in:belum_lunas,lunas',
        ]);

        $exists = Tagihan::where('siswa_id', $data['siswa_id'])
            ->where('jenis_pembayaran_id', $data['jenis_pembayaran_id'])
            ->where('periode_bulan', $data['periode_bulan'])
            ->where('id', '!=', $tagihan->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Tagihan untuk siswa, jenis, dan periode yang sama sudah ada.')
                ->withInput();
        }

        $tagihan->update($data);

        activity()->causedBy(auth()->user())
            ->log("Memperbarui tagihan #{$tagihan->id}: {$tagihan->siswa->nama}");

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil diperbarui.');
    }

    public function destroy(Tagihan $tagihan)
    {
        // Proteksi: tagihan yang sudah lunas tidak bisa dihapus
        if ($tagihan->status === 'lunas') {
            return redirect()->route('tagihan.index')
                ->with('error', 'Tagihan yang sudah lunas tidak dapat dihapus.');
        }

        $info = "{$tagihan->siswa->nama} — {$tagihan->jenisPembayaran->nama}";
        $tagihan->delete();

        activity()->causedBy(auth()->user())
            ->log("Menghapus tagihan: {$info}");

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil dihapus.');
    }

    // ===== FITUR GENERATE MASSAL =====

    public function formGenerate()
    {
        return view('tagihan.generate', [
            'daftarKelas'        => Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get(),
            'daftarJenis'        => JenisPembayaran::orderBy('nama')->get(),
            'daftarTahunAjaran'  => TahunAjaran::latest('tanggal_mulai')->get(),
        ]);
    }

    public function generateMassal(Request $request)
    {
        $request->validate([
            'kelas_id'            => 'required|exists:kelas,id',
            'jenis_pembayaran_id' => 'required|exists:jenis_pembayaran,id',
            'tahun_ajaran_id'     => 'required|exists:tahun_ajaran,id',
            'periode_bulan'       => 'required|string|max:7',
            'nominal'             => 'required|numeric|min:0',
            'jatuh_tempo'         => 'required|date',
        ]);

        // Ambil siswa aktif di kelas tersebut
        $siswaList = Siswa::where('kelas_id', $request->kelas_id)
            ->where('status', 'aktif')
            ->get();

        if ($siswaList->isEmpty()) {
            return back()->with('error', 'Tidak ada siswa aktif di kelas yang dipilih.')
                ->withInput();
        }

        $dibuat   = 0;
        $dilewati = 0;

        DB::transaction(function () use ($request, $siswaList, &$dibuat, &$dilewati) {
            foreach ($siswaList as $siswa) {
                $exists = Tagihan::where('siswa_id', $siswa->id)
                    ->where('jenis_pembayaran_id', $request->jenis_pembayaran_id)
                    ->where('periode_bulan', $request->periode_bulan)
                    ->exists();

                if ($exists) {
                    $dilewati++;
                    continue;
                }

                Tagihan::create([
                    'siswa_id'            => $siswa->id,
                    'jenis_pembayaran_id' => $request->jenis_pembayaran_id,
                    'tahun_ajaran_id'     => $request->tahun_ajaran_id,
                    'periode_bulan'       => $request->periode_bulan,
                    'nominal'             => $request->nominal,
                    'jatuh_tempo'         => $request->jatuh_tempo,
                    'status'              => 'belum_lunas',
                ]);
                $dibuat++;
            }
        });

        $kelas = Kelas::find($request->kelas_id);
        $jenis = JenisPembayaran::find($request->jenis_pembayaran_id);

        activity()->causedBy(auth()->user())
            ->log("Generate tagihan massal: {$kelas->nama_kelas} — {$jenis->nama} ({$dibuat} tagihan dibuat, {$dilewati} dilewati)");

        return redirect()->route('tagihan.index')
            ->with('success', "Berhasil membuat {$dibuat} tagihan untuk kelas {$kelas->nama_kelas}. " . ($dilewati > 0 ? "{$dilewati} siswa dilewati karena sudah ada tagihan serupa." : ""));
    }
}
