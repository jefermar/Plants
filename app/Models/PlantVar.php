<?php

namespace App\Models;

use App\Models\Plant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantVar extends Model
{
    use HasFactory;

    protected $table = 'plant_vars';

    protected $fillable = [
        'germ_time',
        'press_time',
        'grow_time',
        'finish_time',
        'plant_id'
    ];

    /**
     * Relación belongsTo con Plant
     * Foreign key: plant_id
     */
    public function plant()
    {
        return $this->belongsTo(Plant::class, 'plant_id');
    }
}
