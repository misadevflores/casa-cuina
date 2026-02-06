<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brunch;
use Illuminate\Http\Request;

class BrunchController extends Controller
{
    public function index()
    {
        $brunches = Brunch::all();
        return response()->json($brunches);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:10',
            'amount' => 'nullable|integer',
            'type' => 'nullable|string|max:255',
            'date_branch' => 'nullable|date',
            'time_branch' => 'nullable|date_format:H:i',
            'price' => 'nullable|numeric',
        ]);

        $brunch = Brunch::create($validated);

        return response()->json([
            'message' => 'Brunch creado con éxito',
            'data' => $brunch
        ], 201);
    }

    public function show($id)
    {
        $brunch = Brunch::findOrFail($id);
        return response()->json($brunch);
    }

    public function update(Request $request, $id)
    {
        $brunch = Brunch::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:10',
            'amount' => 'nullable|integer',
            'type' => 'nullable|string|max:255',
            'date_branch' => 'nullable|date',
            'time_branch' => 'nullable|date_format:H:i',
            'price' => 'nullable|numeric',
        ]);

        $brunch->update($validated);

        return response()->json([
            'message' => 'Brunch actualizado con éxito',
            'data' => $brunch
        ]);
    }

    public function destroy($id)
    {
        $brunch = Brunch::findOrFail($id);
        $brunch->delete();

        return response()->json([
            'message' => 'Brunch eliminado con éxito'
        ]);
    }
}
