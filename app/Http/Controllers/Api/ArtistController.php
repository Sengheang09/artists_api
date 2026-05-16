<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        return response()->json(Artist::with(['albums', 'songs', 'awards', 'concerts'])->get());
    }

    public function store(Request $request)
    {
        $artist = Artist::create($request->all());

        return response()->json([
            'message' => 'Artist created successfully',
            'data' => $artist
        ], 201);
    }

    public function show(string $id)
    {
        $artist = Artist::with(['albums', 'songs', 'awards', 'concerts'])->find($id);

        if (!$artist) {
            return response()->json(['message' => 'Artist not found'], 404);
        }

        return response()->json($artist);
    }

    public function update(Request $request, string $id)
    {
        $artist = Artist::find($id);

        if (!$artist) {
            return response()->json(['message' => 'Artist not found'], 404);
        }

        $artist->update($request->all());

        return response()->json([
            'message' => 'Artist updated successfully',
            'data' => $artist
        ]);
    }

    public function destroy(string $id)
    {
        $artist = Artist::find($id);

        if (!$artist) {
            return response()->json(['message' => 'Artist not found'], 404);
        }

        $artist->delete();

        return response()->json(['message' => 'Artist deleted successfully']);
    }
}