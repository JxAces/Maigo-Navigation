<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'name'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
