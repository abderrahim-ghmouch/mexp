<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Destination;

class Itinerary extends Model
{
    protected $fillable=[
        'title',
        'description',
        'category_id',
        'start_date',
        'end_date'
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function destinations()
    {
        return $this->hasMany(Destination::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
