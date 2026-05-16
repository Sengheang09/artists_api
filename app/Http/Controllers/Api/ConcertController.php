<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use Illuminate\Http\Request;

class ConcertController extends Controller
{
    public function index()
    {
        return response()->json(Concert::with('artist')->get());
    }

    public function store(Request $request)
    {
        $concert = Concert::create($request->all());

        return response()->json([
            'message' => 'Concert created successfully',
            'data' => $concert
        ], 201);
    }

    public function show(string $id)
    {
        $concert = Concert::with('artist')->find($id);

        if (!$concert) {
            return response()->json(['message' => 'Concert not found'], 404);
        }

        return response()->json($concert);
    }

    public function update(Request $request, string $id)
    {
        $concert = Concert::find($id);

        if (!$concert) {
            return response()->json(['message' => 'Concert not found'], 404);
        }

        $concert->update($request->all());

        return response()->json([
            'message' => 'Concert updated successfully',
            'data' => $concert
        ]);
    }

    public function destroy(string $id)
    {
        $concert = Concert::find($id);

        if (!$concert) {
            return response()->json(['message' => 'Concert not found'], 404);
        }

        $concert->delete();

        return response()->json(['message' => 'Concert deleted successfully']);
    }
}