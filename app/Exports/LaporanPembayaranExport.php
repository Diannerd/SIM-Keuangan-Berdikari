<?php

namespace App\Exports;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LaporanPembayaranExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function query()
    {
        return Pembayaran::query()
            ->with(['siswa.kelas', 'metodePembayaran', 'user', 'jenisPembayaran'])
            ->when($this->request->q, function ($q) {
                $q->where('no_kwitansi', 'like', "%{$this->request->q}%")
                  ->orWhereHas('siswa', fn ($sq) =>
                        $sq->where('nama', 'like', "%{$this->request->q}%")
                           ->orWhere('nis', 'like', "%{$this->request->q}%"));
            })
            ->when($this->request->status, fn ($q) => $q->where('status', $this->request->status))
            ->when($this->request->kelas_id, fn ($q) =>
                $q->whereHas('siswa', fn ($s) => $s->where('kelas_id', $this->request->kelas_id)))
            ->when($this->request->tahun_ajaran_id, fn ($q) =>
                $q->whereHas('siswa', fn ($s) => $s->where('tahun_ajaran_id', $this->request->tahun_ajaran_id)))
            ->when($this->request->jenis_id, fn ($q) =>
                $q->whereHas('jenisPembayaran', fn ($j) => $j->where('jenis_pembayaran.id', $this->request->jenis_id)))
            ->when($this->request->dari, fn ($q) => $q->whereDate('tanggal_bayar', '>=', $this->request->dari))
            ->when($this->request->sampai, fn ($q) => $q->whereDate('tanggal_bayar', '<=', $this->request->sampai))
            ->latest('tanggal_bayar');
    }

    public function headings(): array
    {
        return [
            'No. Kwitansi',
            'Tanggal Bayar',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Jenis Pembayaran',
            'Metode Pembayaran',
            'Petugas',
            'Total Bayar',
            'Status',
        ];
    }

    public function map($p): array
    {
        return [
            $p->no_kwitansi,
            optional($p->tanggal_bayar)->format('d/m/Y'),
            $p->siswa->nis ?? '-',
            $p->siswa->nama ?? '-',
            $p->siswa->kelas->nama_kelas ?? '-',
            $p->jenisPembayaran->pluck('nama')->implode(', '),
            $p->metodePembayaran->nama ?? '-',
            $p->user->name ?? '-',
            $p->total_bayar,
            ucfirst($p->status),
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,  // No. Kwitansi
            'B' => 14,  // Tanggal
            'C' => 12,  // NIS
            'D' => 25,  // Nama Siswa
            'E' => 12,  // Kelas
            'F' => 30,  // Jenis Pembayaran
            'G' => 18,  // Metode
            'H' => 18,  // Petugas
            'I' => 15,  // Total
            'J' => 14,  // Status
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style header baris pertama — navy gelap dengan teks putih
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '091B31'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
}
