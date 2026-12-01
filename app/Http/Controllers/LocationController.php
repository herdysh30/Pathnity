<?php

namespace App\Http\Controllers;

use App\Services\LocationService;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function __construct(protected LocationService $locationService)
    {
    }

    public function getProvinces()
    {
        return response()->json($this->locationService->getProvinces());
    }

    public function getCities(Request $request)
    {
        $provinceId = (string) $request->query('province_id', '');
        return response()->json($this->locationService->getCitiesByProvince($provinceId));
    }

    public function getDistricts(Request $request)
    {
        $cityId = (string) $request->query('city_id', '');
        return response()->json($this->locationService->getDistrictsByCity($cityId));
    }

    public function getLocationName(Request $request)
    {
        $type = (string) $request->query('type', '');
        $id = (string) $request->query('id', '');
        return response()->json($this->locationService->getLocationById($type, $id));
    }

    public function search(Request $request)
    {
        $q = (string) $request->query('q', '');
        return response()->json($this->locationService->searchLocations($q));
    }
}
