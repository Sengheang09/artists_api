<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function index()
    {
        return response()->json(Song::with(['artist', 'album', 'genre'])->get());
    }

    public function store(Request $request)
    {
        $song = Song::create($request->all());

        return response()->json([
            'message' => 'Song created successfully',
            'data' => $song
        ], 201);
    }

    public function show(string $id)
    {
        $song = Song::with(['artist', 'album', 'genre'])->find($id);

        if (!$song) {
            return response()->json(['message' => 'Song not found'], 404);
        }

        return response()->json($song);
    }

    public function update(Request $request, string $id)
    {
        $song = Song::find($id);

        if (!$song) {
            return response()->json(['message' => 'Song not found'], 404);
        }

        $song->update($request->all());

        return response()->json([
            'message' => 'Song updated successfully',
            'data' => $song
        ]);
    }

    public function destroy(string $id)
    {
        $song = Song::find($id);

        if (!$song) {
            return response()->json(['message' => 'Song not found'], 404);
        }

        $song->delete();

        return response()->json(['message' => 'Song deleted successfully']);
    }
}