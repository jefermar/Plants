<?php

namespace App\Models;

use App\Models\PlantTracking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $table = 'locations';

    protected $fillable = [
        'location_name'
    ];

    /**
     * Relación hasMany con PlantTracking
     * Foreign key: location_id
     */
    public function plantTrackings()
    {
        return $this->hasMany(PlantTracking::class, 'location_id');
    }
}
