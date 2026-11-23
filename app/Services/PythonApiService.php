<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonApiService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.python_api.url', env('PYTHON_API_URL', 'http://localhost:5000'));
    }

    /**
     * Ambil ringkasan dashboard dari Python API
     */
    public function getDashboardSummary(): array
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/api/dashboard-summary");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Python API error: ' . $response->status());
            return ['status' => 'error', 'message' => 'Gagal mengambil data'];

        } catch (\Exception $e) {
            Log::error('Python API tidak bisa dihubungi: ' . $e->getMessage());
            return ['status' => 'error', 'message' => 'Python API tidak bisa dihubungi'];
        }
    }

    /**
     * Ambil statistik log (ground, warrant, time)
     */
    public function getLogStats(): array
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/api/log-stats");

            if ($response->successful()) {
                return $response->json();
            }

            return ['status' => 'error', 'data' => []];

        } catch (\Exception $e) {
            Log::error('Python API error (log-stats): ' . $e->getMessage());
            return ['status' => 'error', 'data' => []];
        }
    }

    /**
     * Ambil statistik nilai ujian
     */
    public function getNilaiStats(): array
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/api/nilai-stats");

            if ($response->successful()) {
                return $response->json();
            }

            return ['status' => 'error', 'data' => []];

        } catch (\Exception $e) {
            Log::error('Python API error (nilai-stats): ' . $e->getMessage());
            return ['status' => 'error', 'data' => []];
        }
    }
}