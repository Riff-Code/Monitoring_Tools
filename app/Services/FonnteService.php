<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public function isEnabled(): bool
    {
        return (bool) config('fonnte.enabled', false)
            && config('fonnte.token');
    }

    /**
     * Kirim pesan WhatsApp via Fonnte
     *
     * @param string|null $target  Nomor WA / group id. Kalau null pakai default_target.
     * @param string      $message Isi pesan
     */
    public function send(?string $target, string $message): void
    {
        if (! $this->isEnabled()) {
            // jangan ganggu flow utama kalau WA mati / belum di-set
            Log::info('Fonnte disabled or token empty, skip send.', [
                'target' => $target,
            ]);
            return;
        }

        $target = $target ?: config('fonnte.default_target');

        if (! $target) {
            Log::warning('Fonnte: target kosong, pesan tidak dikirim.', [
                'message' => $message,
            ]);
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => config('fonnte.token'),
            ])
                ->asForm()
                ->post(config('fonnte.url'), [
                    'target'  => $target,
                    'message' => $message,
                ]);

            if (! $response->successful()) {
                Log::error('Fonnte send failed', [
                    'status'  => $response->status(),
                    'body'    => $response->body(),
                    'target'  => $target,
                    'message' => $message,
                ]);
            } else {
                Log::info('Fonnte send success', [
                    'target' => $target,
                    'res'    => $response->json(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Fonnte exception', [
                'error'  => $e->getMessage(),
                'target' => $target,
            ]);
        }
    }
}
