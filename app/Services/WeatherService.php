<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Fetch current weather for given coordinates via Open-Meteo API.
     * Handles timeouts and failures gracefully without crashing the page.
     */
    public function getCurrentWeather(?float $latitude, ?float $longitude): ?array
    {
        if ($latitude === null || $longitude === null) {
            return null;
        }

        try {
            $http = Http::timeout(5);

            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $response = $http->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current_weather' => 'true',
                'timezone' => 'auto',
            ]);

            if (! $response->successful()) {
                return null;
            }

            $current = $response->json('current_weather');

            if (! is_array($current) || ! isset($current['temperature'])) {
                return null;
            }

            $code = (int) ($current['weathercode'] ?? 0);

            return [
                'temperature' => round((float) $current['temperature'], 1),
                'windspeed' => round((float) ($current['windspeed'] ?? 0), 1),
                'weathercode' => $code,
                'condition' => $this->describeWeatherCode($code),
                'time' => $current['time'] ?? null,
            ];
        } catch (\Throwable $e) {
            Log::warning('WeatherService failed: ' . $e->getMessage());

            return null;
        }
    }

    private function describeWeatherCode(int $code): string
    {
        return match (true) {
            $code === 0 => 'Clear Sky',
            in_array($code, [1, 2, 3], true) => 'Partly Cloudy',
            in_array($code, [45, 48], true) => 'Foggy',
            in_array($code, [51, 53, 55, 61, 63, 65, 80, 81, 82], true) => 'Rainy',
            in_array($code, [71, 73, 75, 77, 85, 86], true) => 'Snowy',
            in_array($code, [95, 96, 99], true) => 'Thunderstorm',
            default => 'Variable Conditions',
        };
    }
}
