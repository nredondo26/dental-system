<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceApiController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::where('clinic_id', auth()->user()->clinic_id)
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return response()->json($services);
    }

    public function doctors(): JsonResponse
    {
        $doctors = \App\Models\User::where('clinic_id', auth()->user()->clinic_id)
            ->role('doctor')
            ->where('active', true)
            ->select('id', 'name', 'email')
            ->get()
            ->map(fn($d) => [
                'id' => $d->id,
                'name' => $d->name,
                'email' => $d->email,
            ]);

        return response()->json($doctors);
    }
}
