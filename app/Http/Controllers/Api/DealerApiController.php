<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DealerApiController extends Controller
{
    public function index(): JsonResponse
    {
        $dealers = Dealer::approved()
            ->select(['id', 'shop_name', 'phone', 'province', 'city', 'address', 'latitude', 'longitude', 'logo'])
            ->get();

        return response()->json($dealers);
    }

    public function nearby(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:1|max:500',
        ]);

        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $radius = $request->input('radius', 50);

        $dealers = Dealer::approved()
            ->nearby($lat, $lng, $radius)
            ->select(['id', 'shop_name', 'phone', 'province', 'city', 'address', 'latitude', 'longitude', 'logo'])
            ->get();

        return response()->json($dealers);
    }

    public function show(Dealer $dealer): JsonResponse
    {
        if (!$dealer->isApproved()) {
            return response()->json(['message' => 'نمایندگی یافت نشد.'], 404);
        }

        $dealer->load('user:id,name,email');

        return response()->json($dealer);
    }
}
