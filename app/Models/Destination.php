<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Itinerary;


class Destination extends Model
{
    protected $fillable = [
        'name',
        'rental_address',
        'itinerary_id',
        'recommended_places',
        'activities'
    ];
    public function itinerary(){
    return $this->belongsTo(Itinerary::class);
    }
}

