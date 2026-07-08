<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Kirim pesan WhatsApp ke nomor tujuan.
     * $target format: 6281234567890 atau 081234567890
     */
    public static function kirim(string $target, string $pesan): bool
    {
        // Cek apakah fitur diaktifkan di .env
        if (! config('services.whatsapp.enabled')) {
            Log::info("[WA-SIMULASI] Ke {$target}: {$pesan}");
            return true; 
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => config('services.whatsapp.token'),
            ])->post(config('services.whatsapp.url'), [
                'target'  => self::normalisasi($target),
                'message' => $pesan,
            ]);

            if (!$response->successful()) {
                Log::error('API WhatsApp Gagal: ' . $response->body());
            }

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('Gagal kirim WA: ' . $e->getMessage());
            return false;
        }
    }

    /** Ubah nomor 08xxx menjadi 628xxx */
    private static function normalisasi(string $nomor): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        return $nomor;
    }
}
