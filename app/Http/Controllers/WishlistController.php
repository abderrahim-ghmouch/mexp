<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display a listing of the user's wishlist.
     */
    public function index()
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->with('itinerary.category')
            ->get();

        return response()->json([
            'message' => 'Wishlist retrieved successfully',
            'data' => $wishlist
        ], 200);
    }

    /**
     * Add an itinerary to the user's wishlist.
     */
    public function store(Request $request)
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
            'data' => $wishlist->load('itinerary')
        ], 201);
    }

    /**
     * Remove an itinerary from the user's wishlist.
     */
    public function destroy($itinerary_id)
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
