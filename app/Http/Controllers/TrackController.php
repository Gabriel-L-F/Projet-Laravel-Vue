<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::where('display', true)->orderBy('created_at', 'DESC')->get();

        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
        ]);
    }

    public function create()
    {
        return Inertia::render('Tracks/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'min:2', 'max:255'],
            'music' => ['required', 'file', 'mimes:mp3,wav', 'max:1000'],
            'image' => ['required', 'file', 'image', 'max:1000'],
        ]);

        $uuid = 'trk-' . Str::uuid();

        $musicExtension = $request->music->extension();
        $imageExtension = $request->image->extension();
        $musicPath = $request->file('music')->storeAs('tracks/musics', $uuid . '.' . $musicExtension);
        $imagePath = $request->file('image')->storeAs('tracks/images', $uuid . '.' . $imageExtension);

        Track::create([
            'uuid' => $uuid,
            'title' => $request->title,
            'artist' => $request->artist,
            'music' => $musicPath,
            'image' => $imagePath,
        ]);

        return redirect()->route('tracks.index');
    }

    public function edit(Track $track)
    {
        return Inertia::render('Tracks/Edit', [
            'track' => $track,
        ]);
    }

    public function update(Request $request, Track $track)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'min:2', 'max:255'],
        ]);

        $track->title = $request->title;
        $track->artist = $request->artist;
        $track->save();

        return redirect()->route('tracks.index');
    }

    public function destroy(Track $track)
    {
        $track->delete();

        return redirect()->back();
    }
}
