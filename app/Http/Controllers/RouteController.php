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
    return res

 }
}

