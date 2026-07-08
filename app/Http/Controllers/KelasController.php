<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $kelas = Kelas::withCount('siswa')          // hitung jumlah siswa per kelas
            ->when($search, function ($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                  ->orWhere('wali_kelas', 'like', "%{$search}%")
                  ->orWhere('tingkat', 'like', "%{$search}%");
            })
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        return view('kelas.index', compact('kelas', 'search'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'tingkat'    => 'required|integer|min:10|max:12',
            'wali_kelas' => 'nullable|string|max:120',
        ], [], [
            'nama_kelas' => 'nama kelas',
            'wali_kelas' => 'wali kelas',
        ]);

        $kelas = Kelas::create($data);

        activity()
            ->causedBy(auth()->user())
            ->log("Menambah data kelas: {$kelas->nama_kelas}");

        return redirect()->route('kelas.index')
            ->with('success', "Kelas {$kelas->nama_kelas} berhasil ditambahkan.");
    }

    public function edit(Kelas $kela)   // Laravel menyingkat 'kelas' → 'kela'
    {
        return view('kelas.edit', ['kelas' => $kela]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,' . $kela->id,
            'tingkat'    => 'required|integer|min:10|max:12',
            'wali_kelas' => 'nullable|string|max:120',
        ], [], [
            'nama_kelas' => 'nama kelas',
            'wali_kelas' => 'wali kelas',
        ]);

        $kela->update($data);

        activity()
            ->causedBy(auth()->user())
            ->log("Memperbarui data kelas: {$kela->nama_kelas}");

        return redirect()->route('kelas.index')
            ->with('success', "Kelas {$kela->nama_kelas} berhasil diperbarui.");
    }

    public function destroy(Kelas $kela)
    {
        // Proteksi: jangan hapus kelas yang masih punya siswa
        if ($kela->siswa()->exists()) {
            return redirect()->route('kelas.index')
                ->with('error', "Kelas {$kela->nama_kelas} tidak dapat dihapus karena masih memiliki siswa.");
        }

        $nama = $kela->nama_kelas;
        $kela->delete();

        activity()
            ->causedBy(auth()->user())
            ->log("Menghapus data kelas: {$nama}");

        return redirect()->route('kelas.index')
            ->with('success', "Kelas {$nama} berhasil dihapus.");
    }
}
