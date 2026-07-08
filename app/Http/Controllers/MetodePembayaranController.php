<?php

namespace App\Http\Controllers;

use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $metode = MetodePembayaran::withCount('pembayaran')
            ->when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('metode-pembayaran.index', compact('metode', 'search'));
    }

    public function create()
    {
        return view('metode-pembayaran.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'       => 'required|string|max:60|unique:metode_pembayaran,nama',
            'kategori'   => 'required|string|max:50',
            'logo'       => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $metode = MetodePembayaran::create($data);

        activity()->causedBy(auth()->user())
            ->log("Menambah metode pembayaran: {$metode->nama}");

        return redirect()->route('metode-pembayaran.index')
            ->with('success', "Metode pembayaran {$metode->nama} berhasil ditambahkan.");
    }

    public function edit(MetodePembayaran $metodePembayaran)
    {
        return view('metode-pembayaran.edit', ['metode' => $metodePembayaran]);
    }

    public function update(Request $request, MetodePembayaran $metodePembayaran)
    {
        $data = $request->validate([
            'nama'       => 'required|string|max:60|unique:metode_pembayaran,nama,' . $metodePembayaran->id,
            'kategori'   => 'required|string|max:50',
            'logo'       => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $metodePembayaran->update($data);

        activity()->causedBy(auth()->user())
            ->log("Memperbarui metode pembayaran: {$metodePembayaran->nama}");

        return redirect()->route('metode-pembayaran.index')
            ->with('success', "Metode pembayaran {$metodePembayaran->nama} berhasil diperbarui.");
    }

    public function destroy(MetodePembayaran $metodePembayaran)
    {
        if ($metodePembayaran->pembayaran()->exists()) {
            return redirect()->route('metode-pembayaran.index')
                ->with('error', "Metode {$metodePembayaran->nama} tidak dapat dihapus karena sudah digunakan pada transaksi pembayaran.");
        }

        $nama = $metodePembayaran->nama;
        $metodePembayaran->delete();

        activity()->causedBy(auth()->user())
            ->log("Menghapus metode pembayaran: {$nama}");

        return redirect()->route('metode-pembayaran.index')
            ->with('success', "Metode pembayaran {$nama} berhasil dihapus.");
    }
}
