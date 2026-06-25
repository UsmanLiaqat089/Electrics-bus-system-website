<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $table = 'routes';

    protected $fillable = [
        'route_name',
        'start_point',
        'end_point',
        'distance',
        'departure_time',
        'arrival_time',
        'status',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}