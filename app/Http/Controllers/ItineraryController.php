<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Itinerary;

class ItineraryController extends Controller
{
public function index(request $request){


}

    public function create(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $itinerary = Itinerary::create($validated);

        return response()->json([
            'message' => 'Itinerary created successfully',
            'data' => $itinerary
        ], 201);
    }


    public function update(Request $request, $id)
    {
        $itinerary = Itinerary::find($id);
        if (!$itinerary) {
            return response()->json([
                'message' => 'Itinerary not found'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string',
            'description' => 'required|string',
            'category_id' => 'sometimes|required|exists:categories,id',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date'
        ]);

        $itinerary->update($validated);

        return response()->json([
            'message' => 'Itinerary updated successfully',
            'data' => $itinerary
        ], 200);
    }

    public function delete($id)
    {
        $itinerary = Itinerary::find($id);

        if (!$itinerary) {
            return response()->json([
                'message' => 'Itinerary not found'
            ], 404);
        }

        $itinerary->delete();

        return response()->json([
            'message' => 'Itinerary deleted successfully'
        ], 200);
    }
}
