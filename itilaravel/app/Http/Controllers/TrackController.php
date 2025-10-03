<?php

namespace App\Http\Controllers;

use App\Http\Requests\Track\StoreTrackRequest;
use App\Http\Requests\Track\UpdateTrackRequest;
use App\Models\Track;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::all();

        return view('tracks.index', compact('tracks'));
    }

    public function create()
    {
        return view('tracks.create');
    }

    public function store(StoreTrackRequest $request)
    {
        Track::create($request->validated());

        return redirect()->route('tracks.index')->with('success', 'Track created successfully');
    }

    public function show(Track $track)
    {
        return view('tracks.show', compact('track'));
    }

    public function edit(Track $track)
    {
        return view('tracks.edit', compact('track'));
    }

    public function update(UpdateTrackRequest $request, Track $track)
    {

        $track->update($request->validated());

        return redirect()->route('tracks.index')->with('success', 'Track updated successfully');
    }

    public function destroy(Track $track)
    {
        $track->delete();

        return redirect()->route('tracks.index')->with('success', 'Track deleted successfully');
    }
}
