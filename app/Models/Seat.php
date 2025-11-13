<?php

namespace App\Models;

use App\Models\PlantTracking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $table = 'seats';

    protected $fillable = [
        'seat_rev'
    ];

    /**
     * Relación hasMany con PlantTracking
     * Foreign key: seat_id
     */
    public function plantTrackings()
    {
        return $this->hasMany(PlantTracking::class, 'seat_id');
    }
}
