<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Award;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    public function index()
    {
        return response()->json(Award::with('artist')->get());
    }

    public function store(Request $request)
    {
        $award = Award::create($request->all());

        return response()->json([
            'message' => 'Award created successfully',
            'data' => $award
        ], 201);
    }

    public function show(string $id)
    {
        $award = Award::with('artist')->find($id);

        if (!$award) {
            return response()->json(['message' => 'Award not found'], 404);
        }

        return response()->json($award);
    }

    public function update(Request $request, string $id)
    {
        $award = Award::find($id);

        if (!$award) {
            return response()->json(['message' => 'Award not found'], 404);
        }

        $award->update($request->all());

        return response()->json([
            'message' => 'Award updated successfully',
            'data' => $award
        ]);
    }

    public function destroy(string $id)
    {
        $award = Award::find($id);

        if (!$award) {
            return response()->json(['message' => 'Award not found'], 404);
        }

        $award->delete();

        return response()->json(['message' => 'Award deleted successfully']);
    }
}