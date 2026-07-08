<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TahunAjaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $tahunAjaran = TahunAjaran::withCount('siswa')
            ->when($search, fn ($q) => $q->where('nama', 'like', "%{$search}%"))
            ->orderByDesc('tanggal_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('tahun-ajaran.index', compact('tahunAjaran', 'search'));
    }

    public function create()
    {
        return view('tahun-ajaran.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:20|unique:tahun_ajaran,nama',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status_aktif'    => 'nullable|boolean',
        ], [], [
            'tanggal_mulai'   => 'tanggal mulai',
            'tanggal_selesai' => 'tanggal selesai',
        ]);

        $data['status_aktif'] = $request->boolean('status_aktif');

        DB::transaction(function () use ($data) {
            // Hanya boleh ada satu tahun ajaran aktif
            if ($data['status_aktif']) {
                TahunAjaran::where('status_aktif', true)->update(['status_aktif' => false]);
            }
            TahunAjaran::create($data);
        });

        activity()->causedBy(auth()->user())
            ->log("Menambah tahun ajaran: {$data['nama']}");

        return redirect()->route('tahun-ajaran.index')
            ->with('success', "Tahun ajaran {$data['nama']} berhasil ditambahkan.");
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('tahun-ajaran.edit', ['ta' => $tahunAjaran]);
    }

    public function update(Request $request, TahunAjaran $tahunAjaran)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:20|unique:tahun_ajaran,nama,' . $tahunAjaran->id,
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status_aktif'    => 'nullable|boolean',
        ], [], [
            'tanggal_mulai'   => 'tanggal mulai',
            'tanggal_selesai' => 'tanggal selesai',
        ]);

        $data['status_aktif'] = $request->boolean('status_aktif');

        DB::transaction(function () use ($data, $tahunAjaran) {
            if ($data['status_aktif']) {
                TahunAjaran::where('status_aktif', true)
                    ->where('id', '!=', $tahunAjaran->id)
                    ->update(['status_aktif' => false]);
            }
            $tahunAjaran->update($data);
        });

        activity()->causedBy(auth()->user())
            ->log("Memperbarui tahun ajaran: {$tahunAjaran->nama}");

        return redirect()->route('tahun-ajaran.index')
            ->with('success', "Tahun ajaran {$tahunAjaran->nama} berhasil diperbarui.");
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->siswa()->exists()) {
            return redirect()->route('tahun-ajaran.index')
                ->with('error', "Tahun ajaran {$tahunAjaran->nama} tidak dapat dihapus karena masih memiliki data siswa.");
        }

        $nama = $tahunAjaran->nama;
        $tahunAjaran->delete();

        activity()->causedBy(auth()->user())
            ->log("Menghapus tahun ajaran: {$nama}");

        return redirect()->route('tahun-ajaran.index')
            ->with('success', "Tahun ajaran {$nama} berhasil dihapus.");
    }
}
