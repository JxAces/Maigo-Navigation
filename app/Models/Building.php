<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'image', 'coordinates_id'];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function coordinate()
    {
        return $this->belongsTo(Coordinate::class, 'coordinates_id');
    }

    public function floors()
    {
        return $this->hasMany(Floor::class);
    }

}
