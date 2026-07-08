<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $siswa = Siswa::with(['kelas', 'tahunAjaran'])
            ->search($search)                 // scope dari Model Siswa
            ->when($request->kelas_id, fn ($q) => $q->where('kelas_id', $request->kelas_id))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();              // pertahankan ?q= & filter saat pindah halaman

        $daftarKelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        return view('siswa.index', compact('siswa', 'daftarKelas', 'search'));
    }

    public function create()
    {
        return view('siswa.create', [
            'daftarKelas'       => Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get(),
            'daftarTahunAjaran' => TahunAjaran::latest('tanggal_mulai')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis'             => 'required|string|max:30|unique:siswa,nis',
            'nama'            => 'required|string|max:120',
            'kelas_id'        => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'nama_ortu'       => 'nullable|string|max:120',
            'no_telp_ortu'    => 'nullable|string|max:20',
            'alamat'          => 'nullable|string|max:255',
            'status'          => 'required|in:aktif,lulus,pindah',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [], [
            'nis'             => 'NIS',
            'kelas_id'        => 'kelas',
            'tahun_ajaran_id' => 'tahun ajaran',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa = Siswa::create($data);

        activity()
            ->causedBy(auth()->user())
            ->log("Menambah data siswa: {$siswa->nama} (NIS {$siswa->nis})");

        return redirect()->route('siswa.index')
            ->with('success', "Data siswa {$siswa->nama} berhasil ditambahkan.");
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', [
            'siswa'             => $siswa,
            'daftarKelas'       => Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get(),
            'daftarTahunAjaran' => TahunAjaran::latest('tanggal_mulai')->get(),
        ]);
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis'             => 'required|string|max:30|unique:siswa,nis,' . $siswa->id,
            'nama'            => 'required|string|max:120',
            'kelas_id'        => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'nama_ortu'       => 'nullable|string|max:120',
            'no_telp_ortu'    => 'nullable|string|max:20',
            'alamat'          => 'nullable|string|max:255',
            'status'          => 'required|in:aktif,lulus,pindah',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [], [
            'nis'             => 'NIS',
            'kelas_id'        => 'kelas',
            'tahun_ajaran_id' => 'tahun ajaran',
        ]);

        if ($request->hasFile('foto')) {
            // hapus foto lama bila ada
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa->update($data);

        activity()
            ->causedBy(auth()->user())
            ->log("Memperbarui data siswa: {$siswa->nama} (NIS {$siswa->nis})");

        return redirect()->route('siswa.index')
            ->with('success', "Data siswa {$siswa->nama} berhasil diperbarui.");
    }

    public function destroy(Siswa $siswa)
    {
        $nama = $siswa->nama;
        $nis  = $siswa->nis;

        if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        activity()
            ->causedBy(auth()->user())
            ->log("Menghapus data siswa: {$nama} (NIS {$nis})");

        return redirect()->route('siswa.index')
            ->with('success', "Data siswa {$nama} berhasil dihapus.");
    }
}
