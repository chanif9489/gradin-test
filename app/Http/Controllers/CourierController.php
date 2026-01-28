<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Models\Courier;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return response()->json(
            Courier::query()
                ->search($request->search)
                ->when(
                    $request->filled('level'),
                    fn($q) => $q->levelIn(explode(',', $request->level))
                )
                ->sortBy($request->get('sort'))
                ->paginate($request->get('per_page', 10))
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourierRequest $request)
    {
        $courier = Courier::create($request->validated());

        return response()->json([
            'message' => 'Courier created successfully',
            'data' => $courier,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Courier $courier)
    {
        return response()->json($courier);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier)
    {
        $courier->update($request->validated());

        return response()->json([
            'message' => 'Courier updated successfully',
            'data' => $courier,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Courier $courier)
    {
        $courier->delete();

        return response()->json([
            'message' => 'Courier deleted successfully'
        ]);
    }
}
