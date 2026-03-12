<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
class RouteController extends Controller
{
    public function store(request $request){

    $validated=$request->validate([
        'title',
        'description',
        'category',
        'start_date',
        'end_date'
    ]);
    Route::create($validated);
return response()->json([
    'message'=>'Route created successfully',
    'data'=>$validated
],201);
    }


    public function update(request $request,$id){
        $route=Route::find($id);
 if(!$route){
    return response()->json([
        'message'=>'Route not found'
    ],404);}

    else{
        $validateed=$request->validate([
            'title',
            'description',
            'category',
            'start_date',
         ' end_date'

        ]);
        $route->update($validateed);
        return response()->json([
            'message'=>'Route updated successfully',
            'data'=>$validateed
        ],200);

    }

    puplic function delete($id){
        $route=Route::find($id);
        if(!Route){
            return
        }
    }

 }
}

