<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    /**
     * Get all countries.
     *
     * @return JsonResponse
     */
    public function getCountries(): JsonResponse
    {
        $countries = Country::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $countries
        ]);
    }

    /**
     * Get states for a specific country.
     *
     * @param int $countryId
     * @return JsonResponse
     */
    public function getStates(int $countryId): JsonResponse
    {
        $country = Country::find($countryId);

        if (!$country) {
            return response()->json([
                'success' => false,
                'message' => 'Country not found'
            ], 404);
        }

        $states = State::where('country_id', $countryId)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $states
        ]);
    }

    /**
     * Get cities for a specific state.
     *
     * @param int $stateId
     * @return JsonResponse
     */
    public function getCities(int $stateId): JsonResponse
    {
        $state = State::find($stateId);

        if (!$state) {
            return response()->json([
                'success' => false,
                'message' => 'State not found'
            ], 404);
        }

        $cities = City::where('state_id', $stateId)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cities
        ]);
    }

    /**
     * Lookup city, state, and country by zip code (for Germany).
     *
     * @param string $zipCode
     * @return JsonResponse
     */
    public function lookupByZipCode(string $zipCode): JsonResponse
    {
        $city = City::where('zip_code', $zipCode)
            ->with(['state.country'])
            ->first();

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'No location found for this zip code'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'city' => [
                    'id' => $city->id,
                    'name' => $city->name,
                    'zip_code' => $city->zip_code,
                ],
                'state' => [
                    'id' => $city->state->id,
                    'name' => $city->state->name,
                    'code' => $city->state->code,
                ],
                'country' => [
                    'id' => $city->state->country->id,
                    'name' => $city->state->country->name,
                    'code' => $city->state->country->code,
                    'code_3' => $city->state->country->code_3,
                    'is_eu' => $city->state->country->is_eu,
                ]
            ]
        ]);
    }
}
