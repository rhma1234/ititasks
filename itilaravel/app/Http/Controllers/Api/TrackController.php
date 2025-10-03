<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Track\StoreTrackRequest;
use App\Http\Requests\Track\UpdateTrackRequest;
use App\Models\Track;
use Illuminate\Http\JsonResponse;

class TrackController extends Controller
{ 
    public function index(): JsonResponse
    {
        $tracks = Track::with(['students', 'courses'])->get();

        return response()->json([
            'success' => true,
            'data' => $tracks,
        ]);
    }


    public function store(StoreTrackRequest $request): JsonResponse
    {
        $track = Track::create($request->validated());


        if ($request->hasFile('image')) {
            $track->addMediaFromRequest('image')->toMediaCollection('track_images');
        }

        $track->load(['students', 'courses']);

        return response()->json([
            'success' => true,
            'message' => 'Track created successfully',
            'data' => $track,
        ], 201);
    }

    public function show(Track $track): JsonResponse
    {
        $track->load(['students', 'courses']);

        return response()->json([
            'success' => true,
            'data' => $track,
        ]);
    }


    public function update(UpdateTrackRequest $request, Track $track): JsonResponse
    {
        $track->update($request->validated());


        if ($request->hasFile('image')) {
            $track->clearMediaCollection('track_images');
            $track->addMediaFromRequest('image')->toMediaCollection('track_images');
        }

        $track->load(['students', 'courses']);

        return response()->json([
            'success' => true,
            'message' => 'Track updated successfully',
            'data' => $track,
        ]);
    }


    public function destroy(Track $track): JsonResponse
    {
        $track->clearMediaCollection('track_images');
        $track->delete();

        return response()->json([
            'success' => true,
            'message' => 'Track deleted successfully',
        ]);
    }
}
