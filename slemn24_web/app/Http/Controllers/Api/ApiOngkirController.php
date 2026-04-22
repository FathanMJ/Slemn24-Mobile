<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiOngkirController extends Controller
{
    /**
     * Helper untuk memanggil API Komerce RajaOngkir
     */
    protected function callKomerce(string $method, string $endpoint, array $options = [])
    {
        $baseUrl = rtrim(config('services.komerce_rajaongkir.url', ''), '/');
        $apiKey  = config('services.komerce_rajaongkir.key', '');

        if (empty($baseUrl) || empty($apiKey)) {
            throw new \RuntimeException('RAJAONGKIR_BASE_URL atau RAJAONGKIR_API_KEY belum diset di .env');
        }

        $url = $baseUrl . '/' . ltrim($endpoint, '/');

        $headers = [
            'Accept'       => 'application/json',
            'Content-Type' => 'application/json',
            // Header API Komerce: gunakan header "key" sesuai dokumentasi
            'key'          => $apiKey,
        ];

        $response = Http::withHeaders($headers)->{$method}($url,
            $method === 'get'
                ? ($options['query'] ?? [])
                : ($options['json'] ?? [])
        );

        if (!$response->successful()) {
            Log::error('Komerce RajaOngkir API error', [
                'url'      => $url,
                'method'   => $method,
                'status'   => $response->status(),
                'body'     => $response->body(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghubungi API Komerce (RajaOngkir)',
                'status'  => $response->status(),
            ], 500);
        }

        return $response->json();
    }

    /**
     * Get all provinces
     * GET /api/ongkir/provinsi
     */
    public function getProvinces(Request $request)
    {
        try {
            $search = $request->query('search');

            if (!$search) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter search wajib diisi',
                ], 400);
            }

            // Komerce: gunakan endpoint destination/domestic-destination
            $result = $this->callKomerce('get', '/destination/domestic-destination', [
                'query' => [
                    'search' => $search,
                ],
            ]);
            if ($result instanceof \Illuminate\Http\JsonResponse) {
                return $result;
            }

            return response()->json([
                'success' => true,
                'data'    => $result['data'] ?? $result,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching provinces', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data provinsi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cities by province
     * GET /api/ongkir/kota?provinsi_id=10
     */
    public function getCities(Request $request)
    {
        try {
            // The 'provinsi_id' is not used by the Komerce destination API.
            // It uses a general 'search' parameter.
            // We will use 'search' to find cities.
            $search = $request->query('search');

            if (!$search) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter search wajib diisi',
                ], 400);
            }

            // Komerce: gunakan endpoint destination/domestic-destination
            $result = $this->callKomerce('get', '/destination/domestic-destination', [
                'query' => ['search' => $search],
            ]);

            if ($result instanceof \Illuminate\Http\JsonResponse) {
                return $result;
            }

            return response()->json([
                'success' => true,
                'data'    => $result['data'] ?? $result,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching cities', [
                'message' => $e->getMessage(),
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kota: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get subdistricts by city
     * GET /api/ongkir/kecamatan?kota_id=439
     */
    public function getSubdistricts(Request $request)
    {
        try {
            $cityId = $request->query('kota_id');

            if (!$cityId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter kota_id diperlukan'
                ], 400);
            }

            $result = $this->callKomerce('get', '/subdistrict', [
                'query' => [
                    // Mapping nama parameter lokal -> parameter API Komerce
                    'city_id' => $cityId,
                ],
            ]);
            if ($result instanceof \Illuminate\Http\JsonResponse) {
                return $result;
            }

            return response()->json([
                'success' => true,
                'data'    => $result['data'] ?? $result,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching subdistricts', [
                'message' => $e->getMessage(),
                'city_id' => $request->query('kota_id'),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kecamatan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculate shipping cost
     * POST /api/ongkir/hitung
     * Body: {
     *   "origin": "128",
     *   "destination": "501",
     *   "weight": 1200,
     *   "courier": "jne"
     * }
     */
    public function calculateCost(Request $request)
    {
        try {
            $request->validate([
                'origin' => 'required|string',
                'destination' => 'required|string',
                'weight' => 'required|integer|min:1',
                'courier' => 'required|string',
            ]);

            $payload = [
                'origin'      => $request->origin,
                'destination' => $request->destination,
                'weight'      => $request->weight,
                'courier'     => $request->courier,
            ];

            // Komerce: gunakan endpoint calculate/domestic-cost
            $result = $this->callKomerce('post', '/calculate/domestic-cost', ['json' => $payload]);
            if ($result instanceof \Illuminate\Http\JsonResponse) {
                return $result;
            }

            return response()->json([
                'success' => true,
                'data'    => $result['data'] ?? $result,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error calculating shipping cost', [
                'message' => $e->getMessage(),
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung ongkir: ' . $e->getMessage()
            ], 500);
        }
    }
}
