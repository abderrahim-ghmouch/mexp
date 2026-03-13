<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItineraryController extends Controller
{
    public function index(Request $request)
    {
        $itineraries = Itinerary::with(['category', 'destinations'])->get();

        return response()->json([
            'message' => 'Itineraries retrieved successfully',
            'data' => $itineraries
        ], 200);
    }

public function create(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'destinations' => 'required|array|min:2',
            'destinations.*.name' => 'required|string',
            'destinations.*.rental_address' => 'required|string',
            'destinations.*.recommended_places' => 'nullable|string',
            'destinations.*.activities' => 'nullable|string',
        ]);

        $itinerary = Itinerary::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);

        foreach ($validated['destinations'] as $dest) {
            $itinerary->destinations()->create($dest);
        }

        return response()->json([
            'message' => 'Itinerary created successfully with at least two destinations',
            'data' => $itinerary->load('destinations')
        ], 201);
    }

    /**
     * Update an itinerary.
     */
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
            'description' => 'sometimes|required|string',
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

    /**
     * Delete an itinerary.
     */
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

    /**
     * Wishlist Functions
     */

    public function wishlistIndex()
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->with('itinerary.category', 'itinerary.destinations')
            ->get();

        return response()->json([
            'message' => 'Wishlist retrieved successfully',
            'data' => $wishlist
        ], 200);
    }

    public function addToWishlist(Request $request)
    {
        $request->validate([
            'itinerary_id' => 'required|exists:itineraries,id'
        ]);

        $exists = Wishlist::where('user_id', Auth::id())
            ->where('itinerary_id', $request->itinerary_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Itinerary is already in your wishlist'
            ], 409);
        }

        $wishlist = Wishlist::create([
            'user_id' => Auth::id(),
            'itinerary_id' => $request->itinerary_id
        ]);

        return response()->json([
            'message' => 'Itinerary added to wishlist',
            'data' => $wishlist->load('itinerary.destinations')
        ], 201);
    }

    public function removeFromWishlist($itinerary_id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('itinerary_id', $itinerary_id)
            ->first();

        if (!$wishlist) {
            return response()->json([
                'message' => 'Itinerary not found in your wishlist'
            ], 404);
        }

        $wishlist->delete();

        return response()->json([
            'message' => 'Itinerary removed from wishlist'
        ], 200);
    }
}
