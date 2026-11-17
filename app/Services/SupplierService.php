<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class SupplierService
{
    public function ambilHarga()
    {
        try {
            $url = rtrim(
                config('services.supplier.base_url'),
                '/'
            ) . '/harga-bahan';

            $response = Http::withHeaders([
                'X-API-Key' => config('services.supplier.api_key'),
            ])
            ->acceptJson()
            ->timeout(15)
            ->get($url);

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengambil harga dari supplier.',
                    'data' => [],
                ];
            }

            $hasil = $response->json();

            if (!isset($hasil['data']) || !is_array($hasil['data'])) {
                return [
                    'success' => false,
                    'message' => 'Format data API tidak sesuai.',
                    'data' => [],
                ];
            }

            return [
                'success' => true,
                'diperbarui' => $hasil['diperbarui'] ?? null,
                'data' => $hasil['data'],
            ];

        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'Supplier API tidak dapat dihubungi.',
                'data' => [],
            ];
        }
    }
}
