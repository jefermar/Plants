<?php

namespace App\Models;

use App\Models\Location;
use App\Models\Operation;
use App\Models\Plant;
use App\Models\Seat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantTracking extends Model
{
    use HasFactory;

    protected $table = 'plant_trackings';

    protected $fillable = [
        'plant_id',
        'seat_id',
        'location_id'
    ];

    /**
     * Relación belongsTo con Plant
     * Foreign key: plant_id
     */
    public function plant()
    {
        return $this->belongsTo(Plant::class, 'plant_id');
    }


    /**
     * Relación belongsTo con Seat
     * Foreign key: seat_id
     */
    public function seat()
    {
        return $this->belongsTo(Seat::class, 'seat_id');
    }


    /**
     * Relación belongsTo con Location
     * Foreign key: location_id
     */
    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }


    /**
     * Relación hasMany con Operation
     * Foreign key: plant_tracking_id
     */
    public function operations()
    {
        return $this->hasMany(Operation::class, 'plant_tracking_id');
    }
}
