<?php

namespace App\Models;

use App\Models\Finish;
use App\Models\Grow;
use App\Models\Mist;
use App\Models\PlantTracking;
use App\Models\Press;
use App\Models\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    use HasFactory;

    protected $table = 'operations';

    protected $fillable = [
        'storage_id',
        'mist_id',
        'press_id',
        'grow_id',
        'finish_id',
        'plant_tracking_id'
    ];

    /**
     * Relación belongsTo con Storage
     * Foreign key: storage_id
     */
    public function storage()
    {
        return $this->belongsTo(Storage::class, 'storage_id');
    }


    /**
     * Relación belongsTo con Mist
     * Foreign key: mist_id
     */
    public function mist()
    {
        return $this->belongsTo(Mist::class, 'mist_id');
    }


    /**
     * Relación belongsTo con Press
     * Foreign key: press_id
     */
    public function press()
    {
        return $this->belongsTo(Press::class, 'press_id');
    }


    /**
     * Relación belongsTo con Grow
     * Foreign key: grow_id
     */
    public function grow()
    {
        return $this->belongsTo(Grow::class, 'grow_id');
    }


    /**
     * Relación belongsTo con Finish
     * Foreign key: finish_id
     */
    public function finish()
    {
        return $this->belongsTo(Finish::class, 'finish_id');
    }


    /**
     * Relación belongsTo con PlantTracking
     * Foreign key: plant_tracking_id
     */
    public function plantTracking()
    {
        return $this->belongsTo(PlantTracking::class, 'plant_tracking_id');
    }
}
