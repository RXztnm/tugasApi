<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index(Request $request)
    {
        $city = trim((string) $request->query('city', 'Bandung'));
        $city = $city !== '' ? $city : 'Bandung';

        $weather = null;
        $error = null;

        try {
            $geoResponse = Http::timeout(10)->get('https://geocoding-api.open-meteo.com/v1/search', [
                'name' => $city,
                'count' => 1,
                'language' => 'id',
                'format' => 'json',
            ]);

            if (! $geoResponse->successful()) {
                throw new \RuntimeException('Gagal mengambil data geocoding.');
            }

            $results = $geoResponse->json('results');

            if (empty($results) || ! isset($results[0]['latitude'], $results[0]['longitude'])) {
                return view('weather', [
                    'city' => $city,
                    'weather' => null,
                    'error' => "Kota '{$city}' tidak ditemukan.",
                ]);
            }

            $location = $results[0];

            $forecastResponse = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $location['latitude'],
                'longitude' => $location['longitude'],
                'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                'timezone' => 'Asia/Jakarta',
            ]);

            if (! $forecastResponse->successful()) {
                throw new \RuntimeException('Gagal mengambil data cuaca.');
            }

            $current = $forecastResponse->json('current');

            if (! is_array($current)) {
                throw new \RuntimeException('Format data cuaca tidak valid.');
            }

            $weather = [
                'city' => $location['name'] ?? $city,
                'country' => $location['country'] ?? '-',
                'temperature' => $current['temperature_2m'] ?? '-',
                'humidity' => $current['relative_humidity_2m'] ?? '-',
                'wind_speed' => $current['wind_speed_10m'] ?? '-',
                'weather_code' => $current['weather_code'] ?? null,
                'description' => $this->weatherCodeToText($current['weather_code'] ?? null),
                'time' => $current['time'] ?? null,
            ];
        } catch (\Throwable $e) {
            $error = 'Terjadi kesalahan saat mengambil data cuaca. Coba lagi.';
        }

        return view('weather', [
            'city' => $city,
            'weather' => $weather,
            'error' => $error,
        ]);
    }

    private function weatherCodeToText($code): string
    {
        return match ((int) $code) {
            0 => 'Cerah',
            1, 2, 3 => 'Berawan',
            45, 48 => 'Berkabut',
            51, 53, 55 => 'Gerimis',
            56, 57 => 'Gerimis beku',
            61, 63, 65 => 'Hujan',
            66, 67 => 'Hujan beku',
            71, 73, 75 => 'Salju',
            77 => 'Butiran salju',
            80, 81, 82 => 'Hujan deras lokal',
            85, 86 => 'Salju lokal',
            95 => 'Badai petir',
            96, 99 => 'Badai petir + hujan es',
            default => 'Tidak diketahui',
        };
    }
}
