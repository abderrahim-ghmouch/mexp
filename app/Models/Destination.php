<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Route;


class Destination extends Model
{
    protected $fillable = [
    'name',
    'rental_adress'
    ];
    public function route(){

    return $this->belongsTo(Route::class);

    }
}

