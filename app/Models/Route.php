<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Destination;

class Route extends Model
{
    protected $fillable=[
        'title',
        'description',
        'category',
        'start-date',
        'end_date'
    ];

    public function destination(){

    return $this->hasMany(Destination::class);
    }
}
