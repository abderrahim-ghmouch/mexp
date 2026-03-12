<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function store(Request $request){


    $validated=$request->validate([
    'name'
    ])
    }
}
