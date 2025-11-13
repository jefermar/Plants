<?php

namespace App\Models;

use App\Models\PlantTracking;
use App\Models\PlantVar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    use HasFactory;

    protected $table = 'plants';

    protected $fillable = [
        'plant_name',
        'husk_removal'
    ];

    /**
     * Relación hasMany con PlantVar
     * Foreign key: plant_id
     */
    public function plantVars()
    {
        return $this->hasMany(PlantVar::class, 'plant_id');
    }


    /**
     * Relación hasMany con PlantTracking
     * Foreign key: plant_id
     */
    public function plantTrackings()
    {
        return $this->hasMany(PlantTracking::class, 'plant_id');
    }
}
