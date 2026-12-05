<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Every division, used to populate the first dropdown.
     */
    public function divisions(): JsonResponse
    {
        return response()->json([
            'divisions' => Division::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * The districts within a division.
     */
    public function districts(Request $request): JsonResponse
    {
        $divisionId = $request->integer('division_id');

        if (! $divisionId) {
            return response()->json(['districts' => []]);
        }

        return response()->json([
            'districts' => District::where('division_id', $divisionId)
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    /**
     * The upazilas within a district.
     */
    public function upazilas(Request $request): JsonResponse
    {
        $districtId = $request->integer('district_id');

        if (! $districtId) {
            return response()->json(['upazilas' => []]);
        }

        return response()->json([
            'upazilas' => Upazila::where('district_id', $districtId)
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }
}
