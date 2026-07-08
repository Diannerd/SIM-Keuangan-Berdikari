<?php

namespace App\Http\Controllers;

use App\Models\JenisPembayaran;
use Illuminate\Http\Request;

class JenisPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $jenis = JenisPembayaran::withCount('tagihan')
            ->when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->when($request->tipe, fn ($q) => $q->where('tipe', $request->tipe))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('jenis-pembayaran.index', compact('jenis', 'search'));
    }

    public function create()
    {
        return view('jenis-pembayaran.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:100|unique:jenis_pembayaran,nama',
            'nominal_default' => 'required|numeric|min:0',
            'tipe'            => 'required|in:wajib,opsional',
            'keterangan'      => 'nullable|string|max:255',
        ], [], ['nominal_default' => 'nominal default']);

        $jenis = JenisPembayaran::create($data);

        activity()->causedBy(auth()->user())
            ->log("Menambah jenis pembayaran: {$jenis->nama}");

        return redirect()->route('jenis-pembayaran.index')
            ->with('success', "Jenis pembayaran {$jenis->nama} berhasil ditambahkan.");
    }

    public function edit(JenisPembayaran $jenisPembayaran)
    {
        return view('jenis-pembayaran.edit', ['jenis' => $jenisPembayaran]);
    }

    public function update(Request $request, JenisPembayaran $jenisPembayaran)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:100|unique:jenis_pembayaran,nama,' . $jenisPembayaran->id,
            'nominal_default' => 'required|numeric|min:0',
            'tipe'            => 'required|in:wajib,opsional',
            'keterangan'      => 'nullable|string|max:255',
        ], [], ['nominal_default' => 'nominal default']);

        $jenisPembayaran->update($data);

        activity()->causedBy(auth()->user())
            ->log("Memperbarui jenis pembayaran: {$jenisPembayaran->nama}");

        return redirect()->route('jenis-pembayaran.index')
            ->with('success', "Jenis pembayaran {$jenisPembayaran->nama} berhasil diperbarui.");
    }

    public function destroy(JenisPembayaran $jenisPembayaran)
    {
        // Proteksi: jangan hapus bila sudah dipakai di tagihan
        if ($jenisPembayaran->tagihan()->exists()) {
            return redirect()->route('jenis-pembayaran.index')
                ->with('error', "Jenis pembayaran {$jenisPembayaran->nama} tidak dapat dihapus karena sudah digunakan pada tagihan.");
        }

        $nama = $jenisPembayaran->nama;
        $jenisPembayaran->delete();

        activity()->causedBy(auth()->user())
            ->log("Menghapus jenis pembayaran: {$nama}");

        return redirect()->route('jenis-pembayaran.index')
            ->with('success', "Jenis pembayaran {$nama} berhasil dihapus.");
    }
}
