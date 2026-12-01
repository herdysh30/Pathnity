<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class LocationService
{
    private const CACHE_TTL = 86400; // 24 hours

    private function baseUrl(): string
    {
        return rtrim((string) config('services.api_wilayah.url', 'https://emsifa.github.io/api-wilayah-indonesia/api'), '/');
    }

    private function fetchJson(string $cacheKey, string $path): array
    {
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($path) {
            try {
                $response = Http::timeout(5)->get($this->baseUrl() . $path);
                if ($response->successful() && is_array($response->json())) {
                    return $response->json();
                }
            } catch (Throwable) {
                // Fallback safely when external API is unreachable
            }

            return [];
        });
    }

    public function getProvinces(): array
    {
        return $this->fetchJson('locations.provinces', '/provinces.json');
    }

    public function getCitiesByProvince(string $provinceId): array
    {
        if ($provinceId === '') {
            return [];
        }

        return $this->fetchJson("locations.cities.{$provinceId}", "/regencies/{$provinceId}.json");
    }

    public function getDistrictsByCity(string $cityId): array
    {
        if ($cityId === '') {
            return [];
        }

        return $this->fetchJson("locations.districts.{$cityId}", "/districts/{$cityId}.json");
    }

    public function getLocationById(string $type, string $id): array
    {
        if (!in_array($type, ['province', 'regency', 'district', 'provinces', 'regencies', 'districts'], true) || $id === '') {
            return [];
        }

        return $this->fetchJson("locations.{$type}.{$id}", "/{$type}/{$id}.json");
    }

    /**
     * Autocomplete search across cached Indonesian provinces and cities.
     */
    public function searchLocations(string $query, int $limit = 10): array
    {
        $needle = Str::lower(trim($query));
        if (mb_strlen($needle) < 2) {
            return [];
        }

        $results = [];
        $provinces = $this->getProvinces();

        foreach ($provinces as $province) {
            $provName = $province['name'] ?? '';
            if (Str::contains(Str::lower($provName), $needle)) {
                $results[] = [
                    'id' => $province['id'] ?? '',
                    'label' => Str::title(Str::lower($provName)),
                    'type' => 'Province',
                ];
            }
            if (count($results) >= $limit) {
                return array_slice($results, 0, $limit);
            }
        }

        // Also search cities from cached provinces (or fetch top provinces lazily, cached for 24h)
        $allCities = Cache::remember('locations.all_cities_index', self::CACHE_TTL, function () use ($provinces) {
            $cities = [];
            foreach ($provinces as $province) {
                $provId = $province['id'] ?? '';
                $provTitle = Str::title(Str::lower($province['name'] ?? ''));
                foreach ($this->getCitiesByProvince((string) $provId) as $city) {
                    $cityTitle = Str::title(Str::lower($city['name'] ?? ''));
                    $cities[] = [
                        'id' => $city['id'] ?? '',
                        'label' => "{$cityTitle}, {$provTitle}",
                        'search' => Str::lower($cityTitle . ' ' . $provTitle),
                        'type' => 'City/Regency',
                    ];
                }
            }
            return $cities;
        });

        foreach ($allCities as $city) {
            if (Str::contains($city['search'], $needle)) {
                $results[] = [
                    'id' => $city['id'],
                    'label' => $city['label'],
                    'type' => $city['type'],
                ];
                if (count($results) >= $limit) {
                    break;
                }
            }
        }

        return array_slice($results, 0, $limit);
    }
}
