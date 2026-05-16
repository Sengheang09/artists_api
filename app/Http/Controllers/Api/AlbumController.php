<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        return response()->json(Album::with(['artist', 'songs'])->get());
    }

    public function store(Request $request)
    {
        $album = Album::create($request->all());

        return response()->json([
            'message' => 'Album created successfully',
            'data' => $album
        ], 201);
    }

    public function show(string $id)
    {
        $album = Album::with(['artist', 'songs'])->find($id);

        if (!$album) {
            return response()->json(['message' => 'Album not found'], 404);
        }

        return response()->json($album);
    }

    public function update(Request $request, string $id)
    {
        $album = Album::find($id);

        if (!$album) {
            return response()->json(['message' => 'Album not found'], 404);
        }

        $album->update($request->all());

        return response()->json([
            'message' => 'Album updated successfully',
            'data' => $album
        ]);
    }

    public function destroy(string $id)
    {
        $album = Album::find($id);

        if (!$album) {
            return response()->json(['message' => 'Album not found'], 404);
        }

        $album->delete();

        return response()->json(['message' => 'Album deleted successfully']);
    }
}